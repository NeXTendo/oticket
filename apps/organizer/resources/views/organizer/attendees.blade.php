@extends('layouts.organizer', ['title' => 'Event attendees'])

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('events.show', $event['slug']) }}" class="text-xs font-bold text-[#6F6D68] underline decoration-[#C7A574] underline-offset-4">Back to event</a>
            <p class="ot-eyebrow mt-4">Attendee register</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">{{ $event['name'] }}</h2>
        </div>
        <a href="{{ route('events.check-in', $event['slug']) }}" class="ot-button-primary">Open check-in station</a>
    </div>

    <section class="ot-card overflow-hidden">
        <form method="GET" class="grid gap-3 border-b border-[#D9D3C9] bg-[#FAF9F5] p-4 sm:grid-cols-[minmax(12rem,1fr)_12rem_auto_auto] sm:p-5">
            <label class="ot-label">Find an attendee or ticket
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="ot-input mt-2" placeholder="Name, email, or ticket code">
            </label>
            <label class="ot-label">Ticket status
                <select name="status" class="ot-input mt-2">
                    <option value="">All statuses</option>
                    @foreach (['valid', 'used', 'cancelled', 'void'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="ot-button-primary self-end">Search</button>
            <a href="{{ route('events.attendees', $event['slug']) }}" class="ot-button-secondary self-end">Clear</a>
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#D9D3C9] px-5 py-3 text-xs">
            <span class="font-bold">{{ number_format($pagination['total'] ?? count($attendees)) }} ticket record(s)</span>
            <span class="text-[#6F6D68]">Showing {{ $pagination['from'] ?? 0 }}–{{ $pagination['to'] ?? 0 }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-xs">
                <thead class="bg-white text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#6F6D68]">
                    <tr><th class="px-5 py-3.5">Attendee / buyer</th><th class="px-5 py-3.5">Ticket</th><th class="px-5 py-3.5">Tier</th><th class="px-5 py-3.5">Order</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5">Admission</th></tr>
                </thead>
                <tbody class="divide-y divide-[#D9D3C9]">
                    @forelse ($attendees as $attendee)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $attendee['attendee_name'] ?: 'Name not assigned' }}</p>
                                <p class="mt-1 text-[10px] text-[#6F6D68]">{{ $attendee['buyer_email'] }}</p>
                            </td>
                            <td class="px-5 py-4 font-mono text-[10px] font-bold {{ $attendee['status'] === 'used' ? 'text-[#6F6D68] line-through' : '' }}">{{ $attendee['ticket_code'] }}</td>
                            <td class="px-5 py-4">{{ $attendee['ticket_type'] }}</td>
                            <td class="px-5 py-4 font-mono text-[10px]">{{ $attendee['order_number'] }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full border border-[#D9D3C9] px-2.5 py-1 text-[9px] font-extrabold uppercase {{ $attendee['status'] === 'used' ? 'bg-[#F0F5F1] text-[#3F6B4A]' : 'bg-[#FAF9F5] text-[#6F6D68]' }}">{{ $attendee['status'] }}</span>
                                @if ($attendee['status'] === 'used')
                                    <form method="POST" action="{{ route('events.tickets.reverse-check-in', [$event['slug'], $attendee['id']]) }}" class="mt-2 flex min-w-48 gap-1">
                                        @csrf
                                        <input name="reason" required maxlength="500" class="ot-input !w-32 !px-2 !py-1 text-[10px]" placeholder="Reason to reverse">
                                        <button class="rounded-lg border border-[#A64A43]/30 px-2 text-[10px] font-bold text-[#A64A43]">Undo</button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-[10px] text-[#6F6D68]">{{ $attendee['checked_in_at'] ? \Illuminate\Support\Carbon::parse($attendee['checked_in_at'])->format('d M Y · H:i') : 'Not checked in' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-sm text-[#6F6D68]">No tickets match your search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-[#D9D3C9] p-4">
            @if (($pagination['current_page'] ?? 1) > 1)
                <a href="{{ route('events.attendees', array_merge([$event['slug']], $filters, ['page' => $pagination['current_page'] - 1])) }}" class="ot-button-secondary">Previous</a>
            @else
                <span></span>
            @endif
            <span class="text-[10px] font-bold text-[#6F6D68]">Page {{ $pagination['current_page'] ?? 1 }} of {{ $pagination['last_page'] ?? 1 }}</span>
            @if (($pagination['current_page'] ?? 1) < ($pagination['last_page'] ?? 1))
                <a href="{{ route('events.attendees', array_merge([$event['slug']], $filters, ['page' => $pagination['current_page'] + 1])) }}" class="ot-button-secondary">Next</a>
            @else
                <span></span>
            @endif
        </div>
    </section>
@endsection
