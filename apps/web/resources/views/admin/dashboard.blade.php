<x-layouts.app title="Admin Dashboard">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#A08D7A]">OTicket administration</span>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#38251B] sm:text-4xl">Platform overview</h1>
                <p class="mt-2 text-sm text-[#75675B]">A live view of ticket sales, events, attendance, and seller onboarding.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.seller-applications.index') }}" class="btn-primary rounded-full px-5 py-3 text-xs font-bold">
                    Review seller applications
                </a>
                <a href="{{ route('home') }}" class="btn-secondary rounded-full px-5 py-3 text-xs font-bold">
                    View public site
                </a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($metrics as $metric)
                <article class="rounded-2xl border border-[#E8DDCA] bg-[#FFFCF6] p-5 shadow-[0_12px_35px_-28px_rgba(54,34,21,0.5)] sm:p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#8A7865]">{{ $metric['label'] }}</p>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#38251B]">{{ $metric['value'] }}</p>
                    <p class="mt-1 text-xs text-[#8A7865]">{{ $metric['detail'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-8 grid gap-5 xl:grid-cols-[1.4fr_0.9fr]">
            <section class="overflow-hidden rounded-2xl border border-[#E8DDCA] bg-[#FFFCF6]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EFE6D9] px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#38251B]">Recent orders</h2>
                        <p class="mt-1 text-xs text-[#8A7865]">Latest purchases across the platform.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left">
                        <thead class="bg-[#F7F1E8] text-[10px] font-bold uppercase tracking-wider text-[#8A7865]">
                            <tr>
                                <th class="px-5 py-3 sm:px-6">Order / buyer</th>
                                <th class="px-5 py-3">Event</th>
                                <th class="px-5 py-3">Passes</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3 sm:px-6">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFE6D9]">
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="font-mono text-xs font-bold text-[#493126]">{{ $order->order_number }}</p>
                                        <p class="mt-1 text-xs text-[#8A7865]">{{ $order->buyer_name ?? $order->user?->name ?? 'Guest buyer' }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs font-semibold text-[#493126]">{{ $order->event->name }}</td>
                                    <td class="px-5 py-4 text-xs text-[#75675B]">{{ $order->tickets_count }}</td>
                                    <td class="px-5 py-4 text-xs font-bold text-[#493126]">K{{ number_format((float) $order->total, 2) }}</td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $order->status === 'paid' ? 'bg-[#EFF6F0] text-[#3F6B4A]' : 'bg-[#F6F0E7] text-[#8A6B4E]' }}">
                                            {{ str_replace('_', ' ', $order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-[#8A7865]">Orders will appear here after the first purchase.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-[#E8DDCA] bg-[#FFFCF6]">
                <div class="flex items-center justify-between gap-3 border-b border-[#EFE6D9] px-5 py-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#38251B]">Seller applications</h2>
                        <p class="mt-1 text-xs text-[#8A7865]">Applicants awaiting a decision.</p>
                    </div>
                    <a href="{{ route('admin.seller-applications.index') }}" class="text-xs font-bold text-[#493126] hover:underline">View all</a>
                </div>
                <div class="divide-y divide-[#EFE6D9]">
                    @forelse ($pendingApplications as $application)
                        <div class="px-5 py-4">
                            <p class="font-bold text-sm text-[#493126]">{{ $application->organization_name }}</p>
                            <p class="mt-1 text-xs text-[#75675B]">{{ $application->applicant_name }} · {{ $application->email }}</p>
                            <p class="mt-2 text-[10px] font-semibold uppercase tracking-wider text-[#A08D7A]">
                                Received {{ $application->created_at->format('d M Y') }}
                            </p>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-bold text-[#493126]">You’re all caught up</p>
                            <p class="mt-1 text-xs text-[#8A7865]">There are no seller applications waiting for review.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="mt-5 rounded-2xl border border-[#E8DDCA] bg-[#FFFCF6]">
            <div class="border-b border-[#EFE6D9] px-5 py-4 sm:px-6">
                <h2 class="text-lg font-extrabold text-[#38251B]">Upcoming events</h2>
                <p class="mt-1 text-xs text-[#8A7865]">Published events and current ticket issuance.</p>
            </div>
            <div class="grid gap-px bg-[#EFE6D9] sm:grid-cols-2 xl:grid-cols-5">
                @forelse ($upcomingEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="bg-[#FFFCF6] p-5 transition-colors hover:bg-[#FAF5EC]">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#A08D7A]">
                            {{ $event->starts_at->format('d M Y · H:i') }} CAT
                        </p>
                        <h3 class="mt-2 line-clamp-2 text-sm font-extrabold text-[#493126]">{{ $event->name }}</h3>
                        <p class="mt-1 truncate text-xs text-[#8A7865]">{{ $event->organizer->name }}</p>
                        <p class="mt-4 text-xs font-semibold text-[#75675B]">{{ number_format($event->tickets_count) }} tickets issued</p>
                    </a>
                @empty
                    <div class="bg-[#FFFCF6] px-6 py-10 text-center text-sm text-[#8A7865] sm:col-span-2 xl:col-span-5">
                        No published upcoming events.
                    </div>
                @endforelse
            </div>
        </section>
    </section>
</x-layouts.app>
