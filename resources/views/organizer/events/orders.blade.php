<x-layouts.organizer :title="'Orders — ' . $event->name" :event="$event">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#6F6D68] mb-1">
                <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-[#1F1F1D]">{{ $event->name }}</a>
                <span>/</span>
                <span class="text-[#1F1F1D]">Orders</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Orders &amp; Transactions</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('organizer.events.show', $event) }}"
               class="px-3.5 py-2 rounded-lg border border-[#D9D3C9] bg-[#FFFFFF] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                ← Event Overview
            </a>
        </div>
    </div>

    {{-- Event Navigation Tabs --}}
    <div class="flex items-center gap-2 border-b border-[#D9D3C9] mb-8 overflow-x-auto text-xs font-semibold pb-px">
        <a href="{{ route('organizer.events.show', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Overview
        </a>
        <a href="{{ route('organizer.events.orders', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-[#1F1F1D] text-[#1F1F1D] font-bold">
            Orders ({{ $orders->count() }})
        </a>
        <a href="{{ route('organizer.events.attendees', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Attendees
        </a>
        <a href="{{ route('organizer.events.checkin', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Check-in Station
        </a>
        <a href="{{ route('organizer.events.staff', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Staff &amp; Scanners
        </a>
    </div>

    {{-- Stats Row --}}
    @php
        $paidOrders = $orders->where('status', 'paid');
        $paidTotal  = $paidOrders->sum('total');
        $paidCount  = $paidOrders->count();
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Total Orders</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ $orders->count() }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">{{ $paidCount }} successfully completed</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Total Sales Collected</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">K{{ number_format($paidTotal, 2) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Paid orders gross value</div>
        </div>
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Avg Order Value</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">
                K{{ $paidCount > 0 ? number_format($paidTotal / $paidCount, 2) : '0.00' }}
            </div>
            <div class="text-xs text-[#6F6D68] mt-1">Per completed booking</div>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden" x-data="{ search: '' }">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs font-bold text-[#1F1F1D]">Event Orders</div>
            <input type="text"
                   x-model="search"
                   placeholder="Search by order #, name or email..."
                   class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-lg px-3 py-1.5 text-xs text-[#1F1F1D] placeholder-[#6F6D68] outline-none focus:border-[#1F1F1D] w-full sm:w-64">
        </div>

        @if($orders->isEmpty())
            <div class="px-6 py-16 text-center text-xs text-[#6F6D68]">
                No orders placed for this event yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Order Ref</th>
                            <th class="px-4 py-3.5">Customer</th>
                            <th class="px-4 py-3.5">Tickets</th>
                            <th class="px-4 py-3.5">Total Amount</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Date &amp; Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors"
                                x-show="!search || '{{ strtolower($order->order_number . ' ' . ($order->user->name ?? '') . ' ' . ($order->user->email ?? '')) }}'.includes(search.toLowerCase())">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-bold text-[#1F1F1D] text-xs">{{ $order->user->name ?? 'Guest User' }}</div>
                                    <div class="text-[11px] text-[#6F6D68]">{{ $order->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    @foreach($order->items as $item)
                                        <div class="text-[#1F1F1D]">
                                            <span class="font-bold">{{ $item->quantity }}x</span> {{ $item->ticketType->name ?? 'Ticket' }}
                                        </div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    K{{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-4 py-4">
                                    @if($order->status === 'paid')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                                            Paid
                                        </span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FAF9F5] text-[#9A7235] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FAF0EF] text-[#A64A43] text-[10px] font-bold uppercase tracking-wide border border-[#A64A43]/20">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-xs text-[#6F6D68]">
                                    <div>{{ $order->created_at->format('d M Y') }}</div>
                                    <div class="text-[11px]">{{ $order->created_at->format('H:i') }} CAT</div>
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
