<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\LipilaClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Checkout extends Component
{
    #[Locked]
    public Order $order;

    public string $buyerName = '';

    public string $buyerEmail = '';

    public string $phoneNumber = '';

    public array $attendeeNames = [];

    public bool $paymentInitiated = false;

    public ?string $errorMessage = null;

    public function mount(Order $order): void
    {
        $this->order = $order->load('items.ticketType', 'event', 'user');
        $this->authorizeOrderAccess();

        if ($order->isExpired()) {
            $order->update(['status' => 'expired']);
        }

        $this->buyerName = $order->buyer_name ?? $order->user?->name ?? '';
        $this->buyerEmail = $order->buyer_email ?? $order->user?->email ?? '';
        $this->phoneNumber = $order->buyer_phone ?? '';

        foreach ($this->order->items as $item) {
            $savedNames = $item->attendee_names ?? [];

            for ($index = 0; $index < $item->quantity; $index++) {
                $this->attendeeNames[$item->id][$index] = $savedNames[$index] ?? '';
            }
        }
    }

    public function initiatePayment(LipilaClient $lipila): void
    {
        $this->authorizeOrderAccess();
        $this->errorMessage = null;

        if ($this->order->status !== 'pending_payment') {
            $this->errorMessage = 'This order is no longer awaiting payment.';

            return;
        }

        $validated = $this->validateCheckoutDetails();

        $this->saveBuyerDetails($validated);

        try {
            $lipila->createMobileCollection(
                referenceId: $this->order->order_number,
                amount: (float) $this->order->total,
                accountNumber: $this->phoneNumber,
                narration: "Tickets for {$this->order->event->name}",
            );

            $this->paymentInitiated = true;
        } catch (\RuntimeException $e) {
            Log::error('Lipila collection failed', ['order' => $this->order->order_number, 'error' => $e->getMessage()]);
            $this->errorMessage = 'Could not start payment. Please try again in a moment.';
        }
    }

    public function checkStatus(): void
    {
        $this->authorizeOrderAccess();
        $this->order->refresh();

        if ($this->order->status === 'paid') {
            $this->redirect($this->confirmationUrl());

            return;
        }

        if ($this->order->isExpired()) {
            $this->errorMessage = 'Your reservation expired before payment completed. Please start again.';
            $this->paymentInitiated = false;
        }
    }

    /**
     * Dev-mode only: instantly confirm the order as paid, bypassing Lipila.
     */
    public function simulatePaymentSuccess(BookingService $bookingService): void
    {
        if (! app()->environment('local', 'testing')) {
            abort(403);
        }

        $this->authorizeOrderAccess();
        $validated = $this->validateCheckoutDetails();
        $this->saveBuyerDetails($validated);

        Payment::updateOrCreate(
            ['order_id' => $this->order->id, 'provider' => 'lipila'],
            [
                'provider_reference' => 'DEV-SIM',
                'method' => 'mobile_money',
                'amount' => $this->order->total,
                'currency' => 'ZMW',
                'status' => 'completed',
                'gateway_payload' => ['simulated' => true],
                'paid_at' => now(),
            ]
        );

        $bookingService->confirmPaidOrder($this->order->fresh(['items.ticketType']));

        $this->redirect($this->confirmationUrl());
    }

    private function authorizeOrderAccess(): void
    {
        $isOwner = auth()->check() && (int) auth()->id() === (int) $this->order->user_id;
        $sessionOrderIds = session()->get('checkout_order_ids', []);
        $hasGuestSessionAccess = is_array($sessionOrderIds)
            && in_array($this->order->id, array_map('intval', $sessionOrderIds), true);

        abort_unless($isOwner || $hasGuestSessionAccess, 403);
    }

    /**
     * @return array{buyerName: string, buyerEmail: string, phoneNumber: string, attendeeNames: array<int, array<int, string|null>>}
     */
    private function validateCheckoutDetails(): array
    {
        $rules = [
            'buyerName' => ['required', 'string', 'max:120'],
            'buyerEmail' => ['required', 'email', 'max:255'],
            'phoneNumber' => ['required', 'regex:/^260\d{9}$/'],
            'attendeeNames' => ['required', 'array'],
        ];

        foreach ($this->order->items as $item) {
            $rules["attendeeNames.{$item->id}"] = ['required', 'array', 'size:'.$item->quantity];
            $rules["attendeeNames.{$item->id}.*"] = ['nullable', 'string', 'max:120'];
        }

        return $this->validate($rules, [
            'phoneNumber.regex' => 'Enter a valid Zambian mobile number, e.g. 260977123456.',
        ]);
    }

    /**
     * @param  array{buyerName: string, buyerEmail: string, phoneNumber: string, attendeeNames: array<int, array<int, string|null>>}  $validated
     */
    private function saveBuyerDetails(array $validated): void
    {
        $this->order->update([
            'buyer_name' => $validated['buyerName'],
            'buyer_email' => $validated['buyerEmail'],
            'buyer_phone' => $validated['phoneNumber'],
        ]);

        foreach ($this->order->items as $item) {
            $names = [];

            for ($index = 0; $index < $item->quantity; $index++) {
                $name = trim((string) ($validated['attendeeNames'][$item->id][$index] ?? ''));
                $names[] = $name !== '' ? $name : null;
            }

            $item->update(['attendee_names' => $names]);
        }
    }

    private function confirmationUrl(): string
    {
        return URL::temporarySignedRoute(
            'orders.confirmation',
            now()->addYear(),
            ['order' => $this->order->order_number],
        );
    }

    public function render()
    {
        return view('livewire.checkout')
            ->layout('components.layouts.app', [
                'title' => 'Checkout — '.$this->order->event->name,
            ]);
    }
}
