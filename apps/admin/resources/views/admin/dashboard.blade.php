@extends('layouts.admin', ['title' => 'Platform overview'])

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-3">
        @foreach ([
            ['Collected sales', 'K'.number_format($metrics['paid_sales_volume_zmw'], 2), 'Paid order value'],
            ['Paid orders', number_format($metrics['paid_orders']), 'Completed purchases'],
            ['Tickets issued', number_format($metrics['tickets_issued']), 'Individual passes'],
            ['Checked in', number_format($metrics['tickets_checked_in']), 'Scanned at event gates'],
            ['Upcoming events', number_format($metrics['upcoming_events']), 'Published and scheduled'],
            ['Seller applications', number_format($metrics['pending_seller_applications']), 'Awaiting review'],
        ] as [$label, $value, $detail])
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-slate-500">{{ $label }}</p>
                <p class="mt-4 text-3xl font-black tracking-tight text-slate-900">{{ $value }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $detail }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-7 grid gap-5 2xl:grid-cols-[1.35fr_0.9fr]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-extrabold">Recent orders</h2>
                    <p class="mt-1 text-xs text-slate-500">Platform-wide transaction activity</p>
                </div>
                <a href="{{ route('orders.index') }}" class="text-xs font-bold text-amber-700 hover:underline">All orders</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Buyer</th><th class="px-5 py-3">Event</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recent_orders as $order)
                            <tr>
                                <td class="px-5 py-4 font-mono font-bold">{{ $order['order_number'] }}</td>
                                <td class="px-5 py-4">{{ $order['buyer_name'] ?? 'Guest' }}</td>
                                <td class="px-5 py-4">{{ $order['event'] ?? 'Event removed' }}</td>
                                <td class="px-5 py-4 font-bold">K{{ number_format($order['total_zmw'], 2) }}</td>
                                <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase">{{ str_replace('_', ' ', $order['status']) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-extrabold">Upcoming events</h2>
                <p class="mt-1 text-xs text-slate-500">Published across all organizers</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($upcoming_events as $event)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ $event['name'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $event['organizer'] ?? 'No organizer' }} · {{ \Illuminate\Support\Carbon::parse($event['starts_at'])->format('d M Y') }}</p>
                        </div>
                        <span class="shrink-0 rounded-lg bg-amber-50 px-2.5 py-1.5 text-[10px] font-bold text-amber-800">{{ number_format($event['tickets_issued']) }} tickets</span>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">No upcoming published events.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
