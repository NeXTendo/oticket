<div class="overflow-hidden rounded-[30px] border border-[#E8DDCA] bg-[#FFFCF6] shadow-[0_24px_70px_-35px_rgba(54,34,21,0.5)]"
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
    <div class="relative border-b border-dashed border-[#D2BFA7] bg-gradient-to-br from-[#F5EBDD] via-[#F1E4D1] to-[#E8D6BF] p-5 sm:p-6">
        <div class="mb-3 flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.16em] text-[#8A6B4E]">
            <span>Your paper pass</span>
            <span class="rounded-full border border-[#CDB99F] bg-[#FFFCF6]/60 px-2.5 py-1 font-mono">01 / 04</span>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-[#38251B]">Choose your pass</h2>
        <p class="mt-1 text-xs font-medium text-[#80664D]">{{ $event->starts_at->format('D, d M Y · H:i') }} CAT</p>
    </div>

    <div class="space-y-4 p-4 sm:p-5">

        {{-- Error alert --}}
        @if ($errorMessage)
        <div class="flex items-start gap-2.5 rounded-2xl border border-[#A64A43]/30 bg-[#FAF0EF] p-3.5 text-xs font-semibold text-[#A64A43]">
            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>{{ $errorMessage }}</div>
        </div>
        @endif

        {{-- Ticket type list --}}
        <div class="space-y-3">
            @forelse ($event->ticketTypes as $ticketType)
                @php $available = $this->availableQuantities[$ticketType->id] ?? 0; @endphp
                <div class="rounded-[22px] border border-[#E8DDCA] bg-[#FBF7EF] p-4 transition-all hover:border-[#CDB99F] hover:shadow-[0_10px_24px_-20px_rgba(54,34,21,0.52)] {{ $available <= 0 || ! $ticketType->isOnSale() ? 'opacity-55' : '' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <h3 class="font-bold text-sm text-[#1F1F1D]">{{ $ticketType->name }}</h3>

                                @if($ticketType->isEarlyBirdOver())
                                    <span class="inline-flex items-center rounded-full border border-[#A64A43]/30 bg-[#FAF0EF] px-2 py-1 text-[10px] font-bold text-[#A64A43]">
                                        Early bird over
                                    </span>
                                @elseif($ticketType->isSaleEnded())
                                    <span class="inline-flex items-center rounded-full border border-[#D9D3C9] bg-[#FAF9F5] px-2 py-1 text-[10px] font-bold text-[#6F6D68]">
                                        Sales closed
                                    </span>
                                @elseif($ticketType->sales_start_at?->isFuture())
                                    <span class="inline-flex items-center rounded-full border border-[#9A7235]/30 bg-[#FAF4E8] px-2 py-1 text-[10px] font-bold text-[#9A7235]">
                                        On sale {{ $ticketType->sales_start_at->format('d M, H:i') }}
                                    </span>
                                @elseif($available <= 15 && $available > 0)
                                    <span class="inline-flex items-center rounded-full border border-[#9A7235]/30 bg-[#FAF4E8] px-2 py-1 text-[10px] font-bold text-[#9A7235]">
                                        Only {{ $available }} left
                                    </span>
                                @elseif($available <= 0)
                                    <span class="inline-flex items-center rounded-full border border-[#A64A43]/30 bg-[#FAF0EF] px-2 py-1 text-[10px] font-bold text-[#A64A43]">
                                        Sold out
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-[#3F6B4A]/30 bg-[#EFF6F0] px-2 py-1 text-[10px] font-bold text-[#3F6B4A]">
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
                        @if($ticketType->isOnSale())
                        <div class="flex shrink-0 items-center gap-2 rounded-full border border-[#E8DDCA] bg-[#FFFCF6] p-1 shadow-[0_2px_0_#E8DDCA]">
                            <button type="button"
                                    @click="decrement({{ $ticketType->id }})"
                                    :disabled="(quantities[{{ $ticketType->id }}] || 0) <= 0"
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#493126] transition hover:bg-[#F1E6D7] disabled:cursor-not-allowed disabled:opacity-30"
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
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#493126] transition hover:bg-[#F1E6D7] disabled:cursor-not-allowed disabled:opacity-30"
                                    aria-label="Increase quantity">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                        @else
                            <span class="shrink-0 rounded-full border border-[#D9D3C9] bg-[#FAF9F5] px-3 py-2 text-[10px] font-bold text-[#6F6D68]">
                                {{ $ticketType->isSaleEnded() ? 'Closed' : 'Coming soon' }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-xs text-[#6F6D68]">No ticket types currently available.</div>
            @endforelse
        </div>

        {{-- Order summary breakdown --}}
        <div x-show="total > 0" x-cloak class="space-y-2 border-t border-dashed border-[#D2BFA7] pt-4">
            <div class="flex items-center justify-between text-xs text-[#6F6D68]">
                <span>Tickets Subtotal</span>
                <span class="font-mono text-[#38251B]">K<span x-text="formatMoney(total)"></span></span>
            </div>
            <div class="flex items-center justify-between text-xs text-[#6F6D68]">
                <span>Booking & Mobile Money Fee</span>
                <span class="font-mono text-[#3F6B4A]">K0.00 (Included)</span>
            </div>
            <div class="flex items-center justify-between border-t border-[#E8DDCA] pt-2">
                <span class="text-sm font-bold text-[#38251B]">Total</span>
                <span class="font-mono text-xl font-extrabold text-[#38251B]">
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
                class="btn-primary w-full cursor-pointer justify-center py-4 text-sm font-bold disabled:cursor-not-allowed disabled:opacity-40"
                id="proceed-checkout-btn">
            <span wire:loading.remove wire:target="proceedToCheckout" class="flex items-center justify-center gap-1.5 pointer-events-none">
                <span x-show="total > 0">Continue to checkout <span aria-hidden="true">&rarr;</span></span>
                <span x-show="total <= 0">Choose a pass to continue</span>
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
