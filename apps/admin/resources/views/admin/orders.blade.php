@extends('layouts.admin', ['title' => 'Order management'])

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <form method="GET" class="flex flex-wrap items-end gap-3 border-b border-slate-100 p-5">
            <label class="text-xs font-bold">Status
                <select name="status" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <option value="">All statuses</option>
                    @foreach (['paid', 'pending_payment', 'cancelled', 'expired'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-bold">From
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <label class="text-xs font-bold">To
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-bold text-white">Filter</button>
            <a href="{{ route('orders.index') }}" class="px-2 py-2.5 text-xs font-bold text-slate-500">Clear</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-xs">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    <tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Buyer</th><th class="px-5 py-3">Event</th><th class="px-5 py-3">Passes</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Created</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-5 py-4 font-mono font-bold">{{ $order['order_number'] }}</td>
                            <td class="px-5 py-4"><p class="font-bold">{{ $order['buyer_name'] ?? $order['user']['name'] ?? 'Guest buyer' }}</p><p class="mt-1 text-slate-500">{{ $order['buyer_email'] ?? $order['user']['email'] ?? '' }}</p></td>
                            <td class="px-5 py-4">{{ $order['event']['name'] ?? 'Event removed' }}</td>
                            <td class="px-5 py-4">{{ $order['tickets_count'] }}</td>
                            <td class="px-5 py-4 font-bold">K{{ number_format((float) $order['total'], 2) }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase">{{ str_replace('_', ' ', $order['status']) }}</span></td>
                            <td class="px-5 py-4 text-slate-500">{{ \Illuminate\Support\Carbon::parse($order['created_at'])->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">No orders match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
