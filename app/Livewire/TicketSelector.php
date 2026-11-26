<?php

namespace App\Livewire;

use App\Models\Event;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Livewire\Component;

class TicketSelector extends Component
{
    public Event $event;

    /** @var array<int,int> ticket_type_id => quantity */
    public array $quantities = [];

    public ?string $errorMessage = null;

    public function mount(Event $event): void
    {
        $this->event = $event->load(['ticketTypes' => fn ($q) => $q->where('is_active', true)]);

        foreach ($this->event->ticketTypes as $ticketType) {
            $this->quantities[$ticketType->id] = 0;
        }
    }

    public function increment(int $ticketTypeId): void
    {
        $max = $this->event->ticketTypes->find($ticketTypeId)?->max_per_order ?? 10;
        $this->quantities[$ticketTypeId] = min($max, ($this->quantities[$ticketTypeId] ?? 0) + 1);
    }

    public function decrement(int $ticketTypeId): void
    {
        $this->quantities[$ticketTypeId] = max(0, ($this->quantities[$ticketTypeId] ?? 0) - 1);
    }

    public function getTotalProperty(): float
    {
        $total = 0;
        foreach ($this->event->ticketTypes as $ticketType) {
            $total += $ticketType->price * ($this->quantities[$ticketType->id] ?? 0);
        }

        return $total;
    }

    /**
     * @return array<int, int> [ticket_type_id => available_quantity]
     */
    public function getAvailableQuantitiesProperty(): array
    {
        $keys = $this->event->ticketTypes->map(fn ($tt) => "ticket_type:{$tt->id}:held")->all();
        try {
            $heldValues = ! empty($keys) ? Redis::mget($keys) : [];
        } catch (\Throwable $e) {
            $heldValues = [];
        }

        $result = [];
        foreach ($this->event->ticketTypes->values() as $index => $ticketType) {
            $held = (int) ($heldValues[$index] ?? 0);
            $result[$ticketType->id] = max(0, $ticketType->quantity_total - $ticketType->quantity_sold - $held);
        }

        return $result;
    }

    public function proceedToCheckout($quantitiesOrService = [], $quantities = null)
    {
        if ($quantitiesOrService instanceof BookingService) {
            $bookingService = $quantitiesOrService;
            $selectedQuantities = is_array($quantities) ? $quantities : [];
        } else {
            $bookingService = app(BookingService::class);
            $selectedQuantities = is_array($quantitiesOrService) ? $quantitiesOrService : [];
        }

        $this->errorMessage = null;

        if (! empty($selectedQuantities)) {
            $this->quantities = array_map('intval', $selectedQuantities);
        }

        $selected = array_filter($this->quantities, fn ($qty) => $qty > 0);

        if (empty($selected)) {
            $this->errorMessage = 'Select at least one ticket.';

            return;
        }

        if (! auth()->check()) {
            $this->redirect(route('login', ['redirect' => route('events.show', $this->event->slug)]));

            return;
        }

        try {
            $order = $bookingService->createPendingOrder(auth()->user(), $selected);

            $this->redirect(route('checkout', $order->order_number));

            return;
        } catch (\Throwable $e) {
            Log::error('Ticket checkout error: '.$e->getMessage(), [
                'user_id' => auth()->id(),
                'event_id' => $this->event->id,
                'quantities' => $selected,
                'exception' => $e,
            ]);
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.ticket-selector');
    }
}
