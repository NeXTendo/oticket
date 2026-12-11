<x-layouts.organizer title="All Orders">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Sales &amp; Orders</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                Complete transaction record across all events organized by {{ $organizer->name }}.
            </p>
        </div>
    </div>

    {{-- Stats Row --}}
    @php
        $paidOrders = $orders->where('status', 'paid');
        $paidTotal  = $paidOrders->sum('total');
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Total Sales Collected</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">K{{ number_format($paidTotal, 2) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Gross Mobile Money volume</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Completed Orders</div>
            <div class="text-3xl font-extrabold text-[#3F6B4A] tracking-tight">{{ number_format($paidOrders->count()) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Successful transactions</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">All Orders Initiated</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($orders->count()) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Includes pending / expired holds</div>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden" x-data="{ query: '' }">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs font-bold text-[#1F1F1D]">All Transactions ({{ $orders->count() }})</div>
            <input type="text"
                   x-model="query"
                   placeholder="Search by order #, event, name, email..."
                   class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg px-3 py-1.5 text-xs text-[#1F1F1D] placeholder-[#6F6D68] outline-none focus:border-[#1F1F1D] w-full sm:w-80">
        </div>

        @if($orders->isEmpty())
            <div class="px-6 py-16 text-center text-xs text-[#6F6D68]">
                No orders have been recorded yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-4 py-3.5">Event</th>
                            <th class="px-4 py-3.5">Customer</th>
                            <th class="px-4 py-3.5">Total</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors"
                                x-show="!query || '{{ strtolower($order->order_number . ' ' . ($order->event->name ?? '') . ' ' . ($order->user->name ?? '') . ' ' . ($order->user->email ?? '')) }}'.includes(query.toLowerCase())">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-4 py-4">
                                    @if($order->event)
                                        <a href="{{ route('organizer.events.show', $order->event) }}" class="text-xs font-bold text-[#1F1F1D] hover:underline block truncate max-w-xs">
                                            {{ $order->event->name }}
                                        </a>
                                    @else
                                        <span class="text-xs text-[#6F6D68]">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-xs font-semibold text-[#1F1F1D]">{{ $order->user->name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-[#6F6D68]">{{ $order->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    K{{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-4 py-4">
                                    @if($order->status === 'paid')
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F0F5F1] text-[#3F6B4A]">Paid</span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF9F5] text-[#9A7235] border border-[#D9D3C9]">Pending</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF0EF] text-[#A64A43]">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-xs text-[#6F6D68]">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
</x-layouts.organizer>
