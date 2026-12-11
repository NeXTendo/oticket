@extends('layouts.organizer', ['title' => 'Order details'])

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('orders.index') }}" class="text-xs font-bold text-[#6F6D68] underline decoration-[#C7A574] underline-offset-4">Back to orders</a>

        <section class="ot-card mt-5 overflow-hidden">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#D9D3C9] bg-[#FAF9F5] p-5 sm:p-7">
                <div>
                    <p class="ot-eyebrow">Order reference</p>
                    <h2 class="mt-2 font-mono text-lg font-extrabold">{{ $order['order_number'] }}</h2>
                    <p class="mt-2 text-sm text-[#6F6D68]">{{ $order['event']['name'] ?? 'Event removed' }}</p>
                </div>
                <span class="rounded-full border border-[#D9D3C9] bg-white px-3 py-1.5 text-[10px] font-extrabold uppercase {{ $order['status'] === 'paid' ? 'text-[#3F6B4A]' : 'text-[#6F6D68]' }}">{{ str_replace('_', ' ', $order['status']) }}</span>
            </div>

            <div class="grid gap-6 p-5 sm:grid-cols-2 sm:p-7">
                <div>
                    <p class="ot-eyebrow">Buyer</p>
                    <p class="mt-2 text-sm font-bold">{{ $order['buyer_name'] ?? $order['user']['name'] ?? 'Guest buyer' }}</p>
                    <p class="mt-1 text-xs text-[#6F6D68]">{{ $order['buyer_email'] ?? $order['user']['email'] ?? '' }}</p>
                    <p class="mt-3 text-[10px] text-[#6F6D68]">Placed {{ \Illuminate\Support\Carbon::parse($order['created_at'])->format('d M Y · H:i') }}</p>
                </div>
                <div class="rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] p-4">
                    <div class="flex justify-between gap-3 text-xs"><span class="text-[#6F6D68]">Ticket subtotal</span><strong>K{{ number_format($order['subtotal'], 2) }}</strong></div>
                    <div class="mt-2 flex justify-between gap-3 text-xs"><span class="text-[#6F6D68]">Platform commission</span><strong>K{{ number_format($order['platform_commission'], 2) }}</strong></div>
                    <div class="mt-3 flex justify-between gap-3 border-t border-[#D9D3C9] pt-3 text-sm"><span class="font-bold">Order total</span><strong>K{{ number_format($order['total'], 2) }}</strong></div>
                </div>
            </div>
        </section>

        <section class="ot-card mt-5 overflow-hidden">
            <div class="border-b border-[#D9D3C9] px-5 py-4 sm:px-7">
                <p class="ot-eyebrow">Admission passes</p>
                <h3 class="mt-1 text-base font-extrabold">{{ count($order['tickets'] ?? []) }} ticket(s) in this order</h3>
            </div>
            <div class="divide-y divide-[#D9D3C9]">
                @forelse ($order['tickets'] ?? [] as $ticket)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-7">
                        <div>
                            <p class="font-mono text-xs font-bold">{{ $ticket['ticket_code'] }}</p>
                            <p class="mt-1 text-xs text-[#6F6D68]">{{ $ticket['ticket_type']['name'] ?? 'Ticket' }} · {{ $ticket['holder_name'] ?: 'Name not assigned' }}</p>
                        </div>
                        <span class="rounded-full border border-[#D9D3C9] bg-[#FAF9F5] px-2.5 py-1 text-[9px] font-extrabold uppercase text-[#6F6D68]">{{ $ticket['status'] }}</span>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-[#6F6D68]">No tickets are attached to this order.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
