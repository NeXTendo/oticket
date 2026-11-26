<div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden shadow-xs"
     x-data="{
         quantities: @js($quantities),
         prices: @js($event->ticketTypes->pluck('price', 'id')),
         maxes: @js($event->ticketTypes->pluck('max_per_order', 'id')),
         availables: @js($this->availableQuantities),
         total: 0,
         recalculateTotal() {
             let sum = 0;
             for (const [id, qty] of Object.entries(this.quantities)) {
                 sum += (Number(qty) || 0) * (Number(this.prices[id]) || 0);
             }
             this.total = sum;
         },
         formatMoney(amount) {
             return Number(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
         },
         increment(id) {
             const max = Math.min(Number(this.maxes[id]) || 10, Number(this.availables[id]) || 0);
             const current = Number(this.quantities[id]) || 0;
             if (current < max) {
                 this.quantities = { ...this.quantities, [id]: current + 1 };
                 this.recalculateTotal();
             }
         },
         decrement(id) {
             const current = Number(this.quantities[id]) || 0;
             if (current > 0) {
                 this.quantities = { ...this.quantities, [id]: current - 1 };
                 this.recalculateTotal();
             }
         },
         checkout() {
             if (this.total <= 0) return;
             $wire.proceedToCheckout(this.quantities);
         }
     }"
     x-init="recalculateTotal()">

    {{-- Ticket Header (Beige paper stub) --}}
    <div class="bg-[#F1EBE1] border-b border-[#D9D3C9] p-5">
        <div class="flex items-center justify-between text-xs text-[#6F6D68] font-mono mb-1">
            <span class="font-bold uppercase tracking-wider">Pass Selection</span>
            <span>Step 1 of 4</span>
        </div>
        <h2 class="text-xl font-extrabold text-[#1F1F1D] tracking-tight">Select Tickets</h2>
        <p class="text-xs text-[#6F6D68] mt-0.5">{{ $event->starts_at->format('D, d M Y · H:i') }} CAT</p>
    </div>

    <div class="p-5 space-y-4">

        {{-- Error alert --}}
        @if ($errorMessage)
        <div class="flex items-start gap-2.5 bg-[#FAF0EF] border border-[#A64A43]/30 rounded-lg p-3.5 text-[#A64A43] text-xs font-semibold">
            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>{{ $errorMessage }}</div>
        </div>
        @endif

        {{-- Ticket type list --}}
        <div class="space-y-3">
            @forelse ($event->ticketTypes as $ticketType)
                @php $available = $this->availableQuantities[$ticketType->id] ?? 0; @endphp
                <div class="p-3.5 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] {{ $available <= 0 ? 'opacity-55' : '' }} transition-all">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <h3 class="font-bold text-sm text-[#1F1F1D]">{{ $ticketType->name }}</h3>

                                @if($available <= 15 && $available > 0)
                                    <span class="inline-flex items-center text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#FAF4E8] text-[#9A7235] border border-[#9A7235]/30">
                                        Only {{ $available }} left
                                    </span>
                                @elseif($available <= 0)
                                    <span class="inline-flex items-center text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#FAF0EF] text-[#A64A43] border border-[#A64A43]/30">
                                        Sold out
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#EFF6F0] text-[#3F6B4A] border border-[#3F6B4A]/30">
                                        Available
                                    </span>
                                @endif
                            </div>

                            @if($ticketType->description)
                                <p class="text-xs text-[#6F6D68] leading-normal mb-2">{{ $ticketType->description }}</p>
                            @endif

                            <div class="text-base font-extrabold text-[#1F1F1D]">
                                K{{ number_format($ticketType->price, 2) }}
                            </div>
                        </div>

                        {{-- Quantity Stepper --}}
                        <div class="flex items-center gap-2 shrink-0 bg-[#FFFFFF] border border-[#D9D3C9] rounded-md p-1">
                            <button type="button"
                                    @click="decrement({{ $ticketType->id }})"
                                    :disabled="(quantities[{{ $ticketType->id }}] || 0) <= 0"
                                    class="w-7 h-7 rounded flex items-center justify-center text-[#1F1F1D] hover:bg-[#F1EBE1] disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                    aria-label="Decrease quantity">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                            </button>

                            <span class="w-6 text-center font-bold text-sm text-[#1F1F1D] font-mono"
                                  x-text="quantities[{{ $ticketType->id }}] || 0">
                                {{ $quantities[$ticketType->id] ?? 0 }}
                            </span>

                            <button type="button"
                                    @click="increment({{ $ticketType->id }})"
                                    :disabled="(availables[{{ $ticketType->id }}] || 0) <= 0 || (quantities[{{ $ticketType->id }}] || 0) >= (maxes[{{ $ticketType->id }}] || 10)"
                                    class="w-7 h-7 rounded flex items-center justify-center text-[#1F1F1D] hover:bg-[#F1EBE1] disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                    aria-label="Increase quantity">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-xs text-[#6F6D68]">No ticket types currently available.</div>
            @endforelse
        </div>

        {{-- Order summary breakdown --}}
        <div x-show="total > 0" x-cloak class="pt-4 border-t border-dashed border-[#D9D3C9] space-y-2">
            <div class="flex items-center justify-between text-xs text-[#6F6D68]">
                <span>Tickets Subtotal</span>
                <span class="font-mono text-[#1F1F1D]">K<span x-text="formatMoney(total)"></span></span>
            </div>
            <div class="flex items-center justify-between text-xs text-[#6F6D68]">
                <span>Booking & Mobile Money Fee</span>
                <span class="font-mono text-[#3F6B4A]">K0.00 (Included)</span>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-[#D9D3C9]">
                <span class="text-sm font-bold text-[#1F1F1D]">Total Amount</span>
                <span class="text-xl font-extrabold text-[#1F1F1D] font-mono">
                    K<span x-text="formatMoney(total)"></span>
                </span>
            </div>
        </div>

        {{-- Checkout Button --}}
        <button type="button"
                @click="checkout()"
                wire:loading.attr="disabled"
                wire:target="proceedToCheckout"
                :disabled="total <= 0"
                class="btn-primary w-full py-3.5 text-sm font-bold justify-center cursor-pointer disabled:cursor-not-allowed disabled:opacity-40"
                id="proceed-checkout-btn">
            <span wire:loading.remove wire:target="proceedToCheckout" class="flex items-center justify-center gap-1.5 pointer-events-none">
                <span x-show="total > 0">Continue to Details &rarr;</span>
                <span x-show="total <= 0">Select tickets to proceed</span>
            </span>
            <span wire:loading wire:target="proceedToCheckout" class="inline-flex items-center gap-2">
                <svg class="animate-spin w-4 h-4 text-[#FAF9F5]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                Reserving allocation...
            </span>
        </button>

        <div class="text-[11px] text-[#6F6D68] text-center flex items-center justify-center gap-1.5 pt-1">
            <svg class="w-3.5 h-3.5 text-[#3F6B4A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
            <span>Instant confirmation &middot; No hidden charges</span>
        </div>

    </div>
</div>
