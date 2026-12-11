@extends('layouts.organizer', ['title' => 'Orders and sales'])

@section('content')
    <div class="mb-6">
        <p class="ot-eyebrow">Transaction register</p>
        <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Orders and attendees</h2>
        <p class="mt-2 text-sm text-[#6F6D68]">Review paid and pending orders across your events.</p>
    </div>

    <section class="ot-card overflow-hidden">
        <form method="GET" class="grid gap-3 border-b border-[#D9D3C9] bg-[#FAF9F5] p-4 sm:grid-cols-2 lg:grid-cols-[minmax(12rem,1.3fr)_minmax(9rem,0.8fr)_minmax(9rem,0.7fr)_minmax(9rem,0.7fr)_auto_auto] sm:p-5">
            <label class="ot-label">Event
                <select name="event_id" class="ot-input mt-2">
                    <option value="">All your events</option>
                    @foreach ($events as $event)
                        <option value="{{ $event['id'] }}" @selected(($filters['event_id'] ?? '') == $event['id'])>{{ $event['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="ot-label">Status
                <select name="status" class="ot-input mt-2">
                    <option value="">All statuses</option>
                    @foreach (['paid', 'pending_payment', 'cancelled', 'expired'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="ot-label">From date
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="ot-input mt-2">
            </label>
            <label class="ot-label">To date
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="ot-input mt-2">
            </label>
            <button class="ot-button-primary self-end">Apply filters</button>
            <a href="{{ route('orders.index') }}" class="ot-button-secondary self-end">Clear</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-xs">
                <thead class="bg-white text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#6F6D68]">
                    <tr>
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5">Buyer</th>
                        <th class="px-5 py-3.5">Event</th>
                        <th class="px-5 py-3.5">Tickets</th>
                        <th class="px-5 py-3.5">Gross total</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9D3C9]">
                    @forelse ($orders as $order)
                        <tr class="transition hover:bg-[#FAF9F5]">
                            <td class="px-5 py-4 font-mono text-[10px] font-bold">{{ $order['order_number'] }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $order['buyer_name'] ?? 'Guest buyer' }}</p>
                                <p class="mt-1 text-[10px] text-[#6F6D68]">{{ $order['buyer_email'] ?? '' }}</p>
                            </td>
                            <td class="px-5 py-4 font-semibold">{{ $order['event'] ?? 'Event removed' }}</td>
                            <td class="px-5 py-4">{{ number_format($order['tickets']) }}</td>
                            <td class="px-5 py-4 font-extrabold">K{{ number_format($order['total_zmw'], 2) }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full border border-[#D9D3C9] px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide {{ $order['status'] === 'paid' ? 'bg-[#F0F5F1] text-[#3F6B4A]' : 'bg-[#FAF9F5] text-[#6F6D68]' }}">
                                    {{ str_replace('_', ' ', $order['status']) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('orders.show', $order['id']) }}" class="font-bold text-[#1F1F1D] underline decoration-[#C7A574] underline-offset-4">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center text-sm text-[#6F6D68]">No orders match your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between border-t border-[#D9D3C9] p-4">
            @if (($orders['current_page'] ?? 1) > 1)
                <a href="{{ route('orders.index', array_merge($filters, ['page' => $orders['current_page'] - 1])) }}" class="ot-button-secondary">Previous</a>
            @else
                <span></span>
            @endif
            <span class="text-[10px] font-bold text-[#6F6D68]">Page {{ $orders['current_page'] ?? 1 }} of {{ $orders['last_page'] ?? 1 }}</span>
            @if (($orders['current_page'] ?? 1) < ($orders['last_page'] ?? 1))
                <a href="{{ route('orders.index', array_merge($filters, ['page' => $orders['current_page'] + 1])) }}" class="ot-button-secondary">Next</a>
            @else
                <span></span>
            @endif
        </div>
    </section>
@endsection
