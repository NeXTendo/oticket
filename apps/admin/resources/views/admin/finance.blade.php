@extends('layouts.admin', ['title' => 'Financial intelligence'])

@section('content')
    <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <label class="text-xs font-bold">From
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <label class="text-xs font-bold">To
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-bold text-white">Apply period</button>
        </form>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-3">
        @foreach ([
            ['Customer collections', $finance['totals']['customer_collections_zmw']],
            ['Ticket sales', $finance['totals']['ticket_sales_zmw']],
            ['Platform commissions', $finance['totals']['platform_commission_zmw']],
            ['Processing fees', $finance['totals']['processing_fees_zmw']],
            ['Organizer value before payouts', $finance['totals']['organizer_amount_before_payout_zmw']],
            ['Paid orders', $finance['totals']['paid_orders']],
        ] as [$label, $value])
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-slate-500">{{ $label }}</p>
                <p class="mt-4 text-2xl font-black tracking-tight">{{ $label === 'Paid orders' ? number_format($value) : 'K'.number_format((float) $value, 2) }}</p>
            </article>
        @endforeach
    </div>

    <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-extrabold">Daily paid-order trend</h2>
            <p class="mt-1 text-xs text-slate-500">Amounts are ZMW; based on paid order records.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-xs">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    <tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Paid orders</th><th class="px-5 py-3">Collections</th><th class="px-5 py-3">Commission</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($finance['daily'] as $day)
                        <tr><td class="px-5 py-4 font-bold">{{ $day['date'] }}</td><td class="px-5 py-4">{{ $day['paid_orders'] }}</td><td class="px-5 py-4">K{{ number_format((float) $day['customer_collections_zmw'], 2) }}</td><td class="px-5 py-4">K{{ number_format((float) $day['platform_commission_zmw'], 2) }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">No paid orders in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="border-t border-amber-100 bg-amber-50 px-5 py-3 text-xs leading-5 text-amber-900">{{ $finance['accounting_note'] }}</p>
    </section>
@endsection
