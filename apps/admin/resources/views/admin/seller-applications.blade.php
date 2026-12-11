@extends('layouts.admin', ['title' => 'Seller applications'])

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-extrabold">Incoming seller applications</h2>
            <p class="mt-1 text-xs text-slate-500">Review host requests and issue private account setup links.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($applications as $application)
                <div class="grid gap-4 px-5 py-5 lg:grid-cols-[1fr_auto] lg:items-center">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate font-bold text-slate-900">{{ $application['organization_name'] }}</p>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ match ($application['status']) {
                                'approved' => 'bg-emerald-100 text-emerald-800',
                                'rejected' => 'bg-rose-100 text-rose-800',
                                default => 'bg-amber-100 text-amber-800',
                            } }}">{{ $application['status'] }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600">
                            {{ $application['applicant_name'] }} · {{ $application['email'] }} · {{ $application['phone'] }} · {{ $application['social_handle'] }}
                        </p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $application['event_description'] }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($application['status'] === 'pending')
                            <form method="POST" action="{{ route('seller-applications.approve', $application['id']) }}">
                                @csrf
                                <button class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-700">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('seller-applications.reject', $application['id']) }}">
                                @csrf
                                <button class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100">Reject</button>
                            </form>
                        @elseif ($application['has_pending_setup'])
                            <form method="POST" action="{{ route('seller-applications.resend-setup', $application['id']) }}">
                                @csrf
                                <button class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Resend setup link</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="px-5 py-12 text-center text-sm text-slate-500">No seller applications yet.</p>
            @endforelse
        </div>
    </section>
@endsection
