@extends('layouts.organizer', ['title' => 'Check-in station'])

@section('content')
    <div class="mb-6">
        <a href="{{ route('events.show', $event['slug']) }}" class="text-xs font-bold text-[#6F6D68] underline decoration-[#C7A574] underline-offset-4">Back to event</a>
        <p class="ot-eyebrow mt-4">Admission control</p>
        <h2 class="mt-2 text-2xl font-extrabold tracking-tight">{{ $event['name'] }}</h2>
        <p class="mt-2 text-sm text-[#6F6D68]">Scan a ticket code with a handheld QR scanner or enter the code manually. Each valid ticket can be admitted once.</p>
    </div>

    @if (session('scan_result'))
        @php($scanResult = session('scan_result'))
        <section class="mb-5 rounded-2xl border p-5 {{ $scanResult['ok'] ? 'border-[#3F6B4A]/30 bg-[#F0F5F1] text-[#3F6B4A]' : 'border-[#A64A43]/30 bg-[#FAF0EF] text-[#A64A43]' }}" role="status">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em]">{{ str_replace('_', ' ', $scanResult['status']) }}</p>
            <p class="mt-2 text-base font-extrabold">{{ $scanResult['message'] }}</p>
            @if (!empty($scanResult['ticket_code']))
                <p class="mt-2 font-mono text-xs">{{ $scanResult['ticket_code'] }} · {{ $scanResult['ticket_type'] }}</p>
            @endif
        </section>
    @endif

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(20rem,0.8fr)_minmax(0,1.2fr)]">
        <section class="ot-card p-5 sm:p-6">
            <p class="ot-eyebrow">Validate admission</p>
            <h3 class="mt-1 text-base font-extrabold">Scan or enter ticket</h3>
            <form method="POST" action="{{ route('events.scan', $event['slug']) }}" class="mt-5 space-y-4">
                @csrf
                <label class="ot-label">Ticket code
                    <input name="ticket_code" value="{{ old('ticket_code') }}" required maxlength="200" autocomplete="off" autofocus class="ot-input mt-2 font-mono uppercase" placeholder="TKT-XXXXXXXX">
                </label>
                <label class="ot-label">Gate <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="gate" value="{{ old('gate', 'Main Entrance') }}" maxlength="100" class="ot-input mt-2" placeholder="Main Entrance">
                </label>
                <button class="ot-button-primary w-full">Validate and admit</button>
            </form>
            <p class="mt-4 text-[10px] leading-5 text-[#6F6D68]">Successful scans immediately mark the ticket as used. Duplicate and invalid attempts are recorded in the check-in ledger.</p>
        </section>

        <section class="ot-card overflow-hidden">
            <div class="border-b border-[#D9D3C9] px-5 py-4 sm:px-6">
                <p class="ot-eyebrow">Audit trail</p>
                <h3 class="mt-1 text-base font-extrabold">Recent scan attempts</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-xs">
                    <thead class="bg-[#FAF9F5] text-[9px] font-extrabold uppercase tracking-wider text-[#6F6D68]">
                        <tr><th class="px-5 py-3">Ticket / attendee</th><th class="px-5 py-3">Gate</th><th class="px-5 py-3">Operator</th><th class="px-5 py-3">Result</th><th class="px-5 py-3">Time</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @forelse ($checkIns as $checkIn)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <p class="font-mono text-[10px] font-bold">{{ $checkIn['ticket_code'] }}</p>
                                    <p class="mt-1 text-[10px] text-[#6F6D68]">{{ $checkIn['attendee_name'] ?: 'Unmatched scan' }}{{ $checkIn['ticket_type'] ? ' · '.$checkIn['ticket_type'] : '' }}</p>
                                </td>
                                <td class="px-5 py-3.5">{{ $checkIn['gate'] }}</td>
                                <td class="px-5 py-3.5">{{ $checkIn['scanned_by'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2 py-1 text-[9px] font-extrabold uppercase {{ $checkIn['result'] === 'success' ? 'bg-[#F0F5F1] text-[#3F6B4A]' : ($checkIn['result'] === 'reversed' ? 'bg-[#FAF4E8] text-[#9A7235]' : 'bg-[#FAF0EF] text-[#A64A43]') }}">{{ $checkIn['result'] }}</span>
                                    @if ($checkIn['reason'])
                                        <p class="mt-1 text-[9px] text-[#6F6D68]">{{ $checkIn['reason'] }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[10px] text-[#6F6D68]">{{ \Illuminate\Support\Carbon::parse($checkIn['scanned_at'])->format('d M · H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-[#6F6D68]">No ticket scans have been recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-[#D9D3C9] p-4">
                @if (($pagination['current_page'] ?? 1) > 1)
                    <a href="{{ route('events.check-in', [$event['slug'], 'page' => $pagination['current_page'] - 1]) }}" class="ot-button-secondary">Previous</a>
                @else
                    <span></span>
                @endif
                <span class="text-[10px] font-bold text-[#6F6D68]">Page {{ $pagination['current_page'] ?? 1 }} of {{ $pagination['last_page'] ?? 1 }}</span>
                @if (($pagination['current_page'] ?? 1) < ($pagination['last_page'] ?? 1))
                    <a href="{{ route('events.check-in', [$event['slug'], 'page' => $pagination['current_page'] + 1]) }}" class="ot-button-secondary">Next</a>
                @else
                    <span></span>
                @endif
            </div>
        </section>
    </div>
@endsection
