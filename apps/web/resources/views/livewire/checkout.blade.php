<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10"
     @if ($paymentInitiated) wire:poll.5s="checkStatus" @endif>

    {{-- Breadcrumb & Back navigation --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <a href="{{ route('events.show', $order->event->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to experience</span>
        </a>

        {{-- Booking Flow Progression Indicator --}}
        <div class="flex items-center gap-2 text-xs font-mono font-medium text-[#6F6D68]">
            <span class="text-[#3F6B4A] font-bold">&check; 1. Select</span>
            <span>&rarr;</span>
            <span class="text-[#1F1F1D] font-bold">2. Your details</span>
            <span>&rarr;</span>
            <span class="text-[#1F1F1D] font-bold">3. Payment</span>
            <span>&rarr;</span>
            <span>4. Ticket</span>
        </div>
    </div>

    {{-- Page Header --}}
    <div class="mb-8">
        <div class="text-[11px] font-bold uppercase tracking-wider text-[#6F6D68] mb-1">
            Order Reference: <span class="font-mono text-[#1F1F1D]">{{ $order->order_number }}</span>
        </div>
        <h1 class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Checkout · your details &amp; payment</h1>
    </div>

    <div class="space-y-6">

        {{-- Reservation countdown notice --}}
        @if($order->reserved_until && $order->status === 'pending_payment')
        <div class="bg-[#FAF4E8] border border-[#9A7235]/30 rounded-lg p-4 flex items-center justify-between text-xs">
            <div class="flex items-center gap-2 text-[#9A7235] font-semibold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Tickets temporarily reserved</span>
            </div>
            <span class="font-mono font-bold text-[#1F1F1D]">Until {{ $order->reserved_until->format('H:i:s') }} CAT</span>
        </div>
        @endif

        {{-- Order Summary Ticket Slip --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden shadow-xs">
            <div class="bg-[#F1EBE1] border-b border-[#D9D3C9] p-5">
                <span class="text-[10px] uppercase tracking-wider font-bold text-[#6F6D68] block mb-1">Your selection</span>
                <h2 class="text-lg font-bold text-[#1F1F1D]">{{ $order->event->name }}</h2>
                <p class="text-xs text-[#6F6D68] mt-0.5">
                    {{ $order->event->starts_at->format('D, d M Y · H:i') }} CAT &middot; {{ $order->event->venue_name }}
                </p>
            </div>

            {{-- Line Items --}}
            <div class="p-5 space-y-3">
                <div class="text-xs uppercase tracking-wider font-bold text-[#6F6D68] pb-1 border-b border-[#D9D3C9]">
                    Selected Passes
                </div>
                @foreach ($order->items as $item)
                <div class="flex items-center justify-between text-sm py-1">
                    <div>
                        <span class="font-semibold text-[#1F1F1D]">{{ $item->ticketType->name }}</span>
                        <span class="text-[#6F6D68] font-mono text-xs"> &times; {{ $item->quantity }}</span>
                    </div>
                    <span class="font-mono font-bold text-[#1F1F1D]">K{{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                </div>
                @endforeach
            </div>

            {{-- Financial Breakdown --}}
            <div class="bg-[#FAF9F5] border-t border-[#D9D3C9] p-5 space-y-2 text-xs">
                <div class="flex justify-between text-[#6F6D68]">
                    <span>Subtotal</span>
                    <span class="font-mono text-[#1F1F1D]">K{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-[#6F6D68]">
                    <span>Mobile Money & Processing Fee</span>
                    <span class="font-mono text-[#3F6B4A]">K{{ number_format($order->processing_fee, 2) }}</span>
                </div>
                <div class="flex justify-between items-center font-bold text-[#1F1F1D] text-base pt-3 border-t border-[#D9D3C9]">
                    <span>Total Due</span>
                    <span class="font-mono text-xl font-extrabold text-[#1F1F1D]">K{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Error Alert --}}
        @if ($errorMessage)
        <div class="bg-[#FAF0EF] border border-[#A64A43]/30 rounded-lg p-4 text-[#A64A43] text-xs font-semibold flex items-start gap-2.5">
            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>{{ $errorMessage }}</div>
        </div>
        @endif

        {{-- Payment Module --}}
        @if (! $paymentInitiated)
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-6 shadow-xs">
            <div class="mb-5">
                <h3 class="text-base font-bold text-[#1F1F1D]">Your details</h3>
                <p class="text-xs text-[#6F6D68] mt-1">We’ll email your tickets. No account needed.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="buyer-name">
                        Full name
                    </label>
                    <input type="text"
                           wire:model="buyerName"
                           id="buyer-name"
                           autocomplete="name"
                           class="input-editorial py-3"
                           placeholder="Your full name">
                    @error('buyerName') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="buyer-email">
                        Email
                    </label>
                    <input type="email"
                           wire:model="buyerEmail"
                           id="buyer-email"
                           autocomplete="email"
                           class="input-editorial py-3"
                           placeholder="you@example.com">
                    <p class="mt-1.5 text-[11px] text-[#6F6D68]">Your tickets will be sent here.</p>
                    @error('buyerEmail') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="phone-number">
                        Mobile Money number
                    </label>
                    <input type="tel"
                           wire:model="phoneNumber"
                           id="phone-number"
                           autocomplete="tel"
                           placeholder="260977123456"
                           class="input-editorial font-mono text-base py-3">
                    <p class="text-[11px] text-[#6F6D68] mt-1.5">A payment prompt will be sent to this number.</p>
                    @error('phoneNumber') <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-[#D9D3C9] pt-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#1F1F1D]">
                        Names on each ticket <span class="font-medium normal-case tracking-normal text-[#6F6D68]">(optional)</span>
                    </h4>
                    <p class="mt-1 text-[11px] text-[#6F6D68]">Leave a name blank to use the purchaser’s name.</p>

                    <div class="mt-3 space-y-3">
                        @foreach ($order->items as $item)
                            @for ($attendeeIndex = 0; $attendeeIndex < $item->quantity; $attendeeIndex++)
                                <div wire:key="attendee-name-{{ $item->id }}-{{ $attendeeIndex }}">
                                    <label class="block text-xs font-semibold text-[#1F1F1D] mb-1.5"
                                           for="attendee-name-{{ $item->id }}-{{ $attendeeIndex }}">
                                        {{ $item->ticketType->name }} · Pass {{ $attendeeIndex + 1 }}
                                    </label>
                                    <input type="text"
                                           wire:model="attendeeNames.{{ $item->id }}.{{ $attendeeIndex }}"
                                           id="attendee-name-{{ $item->id }}-{{ $attendeeIndex }}"
                                           maxlength="120"
                                           autocomplete="off"
                                           class="input-editorial py-3"
                                           placeholder="Leave blank to use purchaser name">
                                    @error("attendeeNames.{$item->id}.{$attendeeIndex}")
                                        <p class="mt-1.5 text-xs font-semibold text-[#A64A43]">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endfor
                        @endforeach
                    </div>
                </div>

                <button type="button"
                        wire:click="initiatePayment"
                        wire:loading.attr="disabled"
                        class="btn-primary w-full py-3.5 text-base justify-center font-bold"
                        id="initiate-payment-btn">
                    <span wire:loading.remove wire:target="initiatePayment">
                        Send payment prompt &middot; K{{ number_format($order->total, 2) }}
                    </span>
                    <span wire:loading wire:target="initiatePayment" class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4 text-[#FAF9F5]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        Sending prompt...
                    </span>
                </button>
            </div>

            {{-- Local Dev Simulation --}}
            @if(app()->environment('local'))
            <div class="mt-6 pt-5 border-t border-dashed border-[#D9D3C9] text-center">
                <span class="text-[11px] font-mono text-[#6F6D68] block mb-2">⚡ Developer Testing Mode</span>
                <button type="button"
                        wire:click="simulatePaymentSuccess"
                        class="btn-secondary w-full py-2.5 text-xs text-[#3F6B4A] hover:text-[#1F1F1D]"
                        id="dev-simulate-payment">
                    Simulate Successful Mobile Money Approval
                </button>
            </div>
            @endif
        </div>

        @else
        {{-- Waiting for Approval State --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-8 text-center space-y-4 shadow-xs">
            <div class="w-14 h-14 rounded-full bg-[#F1EBE1] border border-[#D9D3C9] flex items-center justify-center mx-auto text-[#1F1F1D]">
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>
            </div>

            <div>
                <h3 class="text-xl font-bold text-[#1F1F1D]">Check your handset</h3>
                <p class="text-sm text-[#6F6D68] mt-1">A prompt was dispatched to <strong class="font-mono text-[#1F1F1D]">{{ $phoneNumber }}</strong>.</p>
                <p class="text-xs text-[#6F6D68] mt-2 max-w-md mx-auto">
                    Please enter your Mobile Money PIN on your phone to complete the transaction. This page will update automatically once verified.
                </p>
            </div>

            <div class="pt-4 flex items-center justify-center gap-2 text-xs font-semibold text-[#6F6D68]">
                <span class="inline-block w-2 h-2 rounded-full bg-[#1F1F1D] animate-ping"></span>
                <span>Awaiting carrier confirmation...</span>
            </div>

            @if(app()->environment('local'))
            <div class="pt-4 border-t border-[#D9D3C9]">
                <button type="button"
                        wire:click="simulatePaymentSuccess"
                        class="btn-secondary text-xs py-2 px-4 text-[#3F6B4A]"
                        id="dev-simulate-payment-waiting">
                    ⚡ Force Confirm Simulated Payment
                </button>
            </div>
            @endif
        </div>
        @endif

    </div>
</div>
