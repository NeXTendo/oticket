<x-layouts.app title="Seller Applications">
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#A08D7A]">OTicket administration</span>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#38251B]">Seller applications</h1>
                <p class="mt-2 text-sm text-[#75675B]">Review applicants before granting access to the organizer workspace.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full border border-[#E8DDCA] bg-[#FFFCF6] px-4 py-2 text-xs font-semibold text-[#75675B]">
                    {{ $applications->where('status', 'pending')->count() }} awaiting review
                </span>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary rounded-full px-4 py-2 text-xs font-bold">
                    Admin dashboard
                </a>
            </div>
        </div>

        @if (session('success'))
            <div role="status" class="mb-6 rounded-2xl border border-[#3F6B4A]/20 bg-[#EFF6F0] p-4 text-sm font-semibold text-[#3F6B4A]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-[#A64A43]/20 bg-[#FAF0EF] p-4 text-sm font-semibold text-[#A64A43]">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid gap-4">
            @forelse ($applications as $application)
                <article class="rounded-[26px] border border-[#E8DDCA] bg-[#FFFCF6] p-5 sm:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider {{ $application->status === 'pending' ? 'bg-[#F6F0E7] text-[#8A6B4E]' : ($application->status === 'approved' ? 'bg-[#EFF6F0] text-[#3F6B4A]' : 'bg-[#FAF0EF] text-[#A64A43]') }}">
                                {{ $application->status }}
                            </span>
                            <h2 class="mt-3 text-xl font-extrabold text-[#38251B]">{{ $application->organization_name }}</h2>
                            <p class="mt-1 text-sm text-[#75675B]">{{ $application->applicant_name }} · {{ $application->email }} · {{ $application->phone }}</p>
                        </div>
                        <p class="text-xs font-medium text-[#A08D7A]">Received {{ $application->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    <div class="mt-5 grid gap-4 border-t border-[#EFE6D9] pt-5 sm:grid-cols-2">
                        <div>
                            <h3 class="text-[10px] font-bold uppercase tracking-wider text-[#A08D7A]">Public profile</h3>
                            <p class="mt-1 break-words text-sm text-[#493126]">{{ $application->social_handle }}</p>
                        </div>
                        <div>
                            <h3 class="text-[10px] font-bold uppercase tracking-wider text-[#A08D7A]">Events and audience</h3>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-[#493126]">{{ $application->event_description }}</p>
                        </div>
                    </div>

                    @if ($application->status === 'pending')
                        <div class="mt-5 flex flex-wrap gap-3 border-t border-[#EFE6D9] pt-5">
                            <form method="POST" action="{{ route('admin.seller-applications.approve', $application) }}">
                                @csrf
                                <button type="submit" class="btn-primary rounded-full px-5 py-2.5 text-xs font-bold">Approve &amp; send access</button>
                            </form>
                            <form method="POST" action="{{ route('admin.seller-applications.reject', $application) }}">
                                @csrf
                                <button type="submit" class="btn-secondary rounded-full px-5 py-2.5 text-xs font-bold">Reject application</button>
                            </form>
                        </div>
                    @endif

                    @if ($application->status === 'approved' && $application->account_setup_token_hash !== null)
                        <form class="mt-5 border-t border-[#EFE6D9] pt-5" method="POST" action="{{ route('admin.seller-applications.resend-setup', $application) }}">
                            @csrf
                            <button type="submit" class="btn-secondary rounded-full px-5 py-2.5 text-xs font-bold">Resend account setup email</button>
                        </form>
                    @endif

                    @if ($application->reviewer)
                        <p class="mt-5 border-t border-[#EFE6D9] pt-4 text-xs text-[#8A7865]">
                            Reviewed by {{ $application->reviewer->name }} on {{ $application->reviewed_at?->format('d M Y') }}.
                        </p>
                    @endif
                </article>
            @empty
                <div class="rounded-[26px] border border-dashed border-[#D9C9B5] bg-[#FFFCF6] px-5 py-14 text-center">
                    <p class="text-lg font-bold text-[#493126]">No applications yet</p>
                    <p class="mt-2 text-sm text-[#8A7865]">New seller applications will appear here.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.app>
