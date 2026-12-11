<?php

namespace App\Services;

use App\Mail\TicketOrderConfirmation;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Step 1: customer picks quantities per ticket type. This creates a
     * pending order and places short-lived Redis holds so nobody else can
     * buy the same inventory while this customer is paying.
     *
     * @param  array<int,int>  $quantities  [ticket_type_id => qty]
     */
    public function createPendingOrder(?User $user, Event $event, array $quantities, int $holdMinutes = 10): Order
    {
        $selectedQuantities = [];

        foreach ($quantities as $ticketTypeId => $quantity) {
            if (! is_numeric($ticketTypeId) || ! is_numeric($quantity) || (int) $quantity < 0) {
                throw new \RuntimeException('The selected ticket quantities are invalid.');
            }

            if ((int) $quantity > 0) {
                $selectedQuantities[(int) $ticketTypeId] = (int) $quantity;
            }
        }

        if ($selectedQuantities === []) {
            throw new \RuntimeException('No tickets selected.');
        }

        if (! $event->isPublished()) {
            throw new \RuntimeException('This event is not available for purchase.');
        }

        if ($event->organizer()->whereNull('commission_rate')->exists()) {
            throw new \RuntimeException('Ticket sales are not enabled for this organizer yet.');
        }

        $order = DB::transaction(function () use ($user, $event, $selectedQuantities, $holdMinutes) {
            $ticketTypes = TicketType::query()
                ->where('event_id', $event->id)
                ->where('is_active', true)
                ->whereIn('id', array_keys($selectedQuantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($ticketTypes->count() !== count($selectedQuantities)) {
                throw new \RuntimeException('One or more selected tickets are no longer available.');
            }

            foreach ($selectedQuantities as $ticketTypeId => $quantity) {
                $ticketType = $ticketTypes->get($ticketTypeId);

                if (! $ticketType->isOnSale()) {
                    $message = match (true) {
                        $ticketType->isEarlyBirdOver() => "The early bird sale for '{$ticketType->name}' is over.",
                        $ticketType->isSaleEnded() => "Sales for '{$ticketType->name}' are closed.",
                        default => "Tickets for '{$ticketType->name}' are not on sale yet.",
                    };

                    throw new \RuntimeException($message);
                }
            }

            $holdSuffix = (string) Str::uuid();

            $order = Order::create([
                'user_id' => $user?->id,
                'event_id' => $event->id,
                'subtotal' => 0,
                'platform_commission' => 0,
                'processing_fee' => 0,
                'total' => 0,
                'status' => 'pending_payment',
                'reserved_until' => now()->addMinutes($holdMinutes),
            ]);

            foreach ($selectedQuantities as $ticketTypeId => $qty) {
                /** @var TicketType $ticketType */
                $ticketType = $ticketTypes->get($ticketTypeId);

                if ($qty > $ticketType->max_per_order) {
                    throw new \RuntimeException("Max {$ticketType->max_per_order} per order for {$ticketType->name}.");
                }

                $held = $ticketType->reserve($qty, $holdSuffix, ttlSeconds: $holdMinutes * 60);
                if (! $held) {
                    throw new \RuntimeException("Not enough '{$ticketType->name}' tickets available.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => $qty,
                    'unit_price' => $ticketType->price,
                ]);
            }

            $order->load('items', 'event.organizer');
            $order->recalculateTotals();
            $order->save();

            // Remember the hold suffix so we can release it if the order
            // expires or payment fails.
            $order->update(['hold_reference' => $holdSuffix]);

            return $order->fresh(['items.ticketType', 'event.organizer']);
        });

        $checkoutOrderIds = session()->get('checkout_order_ids', []);
        $checkoutOrderIds = is_array($checkoutOrderIds) ? $checkoutOrderIds : [];
        $checkoutOrderIds[] = $order->id;
        session()->put('checkout_order_ids', array_values(array_unique($checkoutOrderIds)));

        return $order;
    }

    /**
     * Step 3 (after Lipila confirms payment via webhook/callback): mark the
     * order paid, generate one Ticket row per unit purchased, and hand
     * back the order and send one email containing every generated ticket.
     */
    public function confirmPaidOrder(Order $order): Order
    {
        [$confirmedOrder, $wasAlreadyPaid] = DB::transaction(function () use ($order): array {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status === 'paid') {
                return [$lockedOrder->load(['tickets.ticketType', 'items.ticketType', 'event', 'user']), true];
            }

            if ($lockedOrder->isExpired()) {
                throw new \RuntimeException('Cannot confirm an expired order.');
            }

            $lockedOrder->update(['status' => 'paid']);

            foreach ($lockedOrder->items()->with('ticketType')->get() as $item) {
                $item->ticketType()->increment('quantity_sold', $item->quantity);

                for ($i = 0; $i < $item->quantity; $i++) {
                    $attendeeName = trim((string) ($item->attendee_names[$i] ?? ''));

                    Ticket::create([
                        'order_item_id' => $item->id,
                        'event_id' => $lockedOrder->event_id,
                        'ticket_type_id' => $item->ticket_type_id,
                        'user_id' => $lockedOrder->user_id,
                        'holder_name' => $attendeeName !== ''
                            ? $attendeeName
                            : ($lockedOrder->buyer_name ?? $lockedOrder->user?->name),
                        'status' => 'valid',
                    ]);
                }

                // Now that the sale is final, release the Redis hold â€” the
                // sold count above is the permanent record from here on.
                $item->ticketType->releaseHold($lockedOrder->hold_reference);
            }

            return [$lockedOrder->fresh(['tickets.ticketType', 'items.ticketType', 'event', 'user']), false];
        });

        $recipient = $confirmedOrder->buyer_email ?? $confirmedOrder->user?->email;

        if (! $wasAlreadyPaid && $recipient !== null) {
            Mail::to($recipient)->send(new TicketOrderConfirmation($confirmedOrder));
        }

        return $confirmedOrder;
    }

    /**
     * Called by a scheduled job for orders whose reserved_until has passed
     * and which never got paid: release inventory back into the pool.
     */
    public function expireOrder(Order $order): void
    {
        if ($order->status !== 'pending_payment') {
            return;
        }

        foreach ($order->items as $item) {
            $item->ticketType->releaseHold($order->hold_reference);
        }

        $order->update(['status' => 'expired']);
    }
}
