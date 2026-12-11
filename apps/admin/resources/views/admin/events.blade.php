@extends('layouts.admin', ['title' => 'Event management'])

@section('content')
    <div class="grid items-start gap-5 2xl:grid-cols-[minmax(0,1.4fr)_minmax(20rem,0.8fr)]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-extrabold">All events</h2>
                <p class="mt-1 text-xs text-slate-500">Manage publishing status across the platform.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($events as $event)
                    <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1fr_auto] lg:items-center">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ $event['name'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $event['organizer']['name'] ?? 'No organizer' }} · {{ \Illuminate\Support\Carbon::parse($event['starts_at'])->format('d M Y, H:i') }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $event['orders_count'] }} orders · {{ $event['tickets_count'] }} tickets issued</p>
                        </div>
                        <form method="POST" action="{{ route('events.update', $event['slug']) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold">
                                @foreach (['draft', 'published', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected($event['status'] === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white hover:bg-slate-700">Save</button>
                        </form>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">No events found.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-extrabold">Create an event</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">Create a platform event and assign it to an organizer.</p>
            <form method="POST" action="{{ route('events.store') }}" class="mt-5 space-y-4">
                @csrf
                <label class="block text-xs font-bold">Organizer
                    <select name="organizer_id" required class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="">Select an organizer</option>
                        @foreach ($organizers as $organizer)
                            <option value="{{ $organizer['id'] }}" @selected(old('organizer_id') == $organizer['id'])>{{ $organizer['name'] }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-xs font-bold">Event name
                    <input name="name" value="{{ old('name') }}" required maxlength="200" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-xs font-bold">Description
                    <textarea name="description" rows="3" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">{{ old('description') }}</textarea>
                </label>
                <label class="block text-xs font-bold">Category
                    <input name="category" value="{{ old('category', 'music') }}" required maxlength="50" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-xs font-bold">Venue
                    <input name="venue_name" value="{{ old('venue_name') }}" required maxlength="200" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-xs font-bold">Venue address
                    <input name="venue_address" value="{{ old('venue_address') }}" maxlength="300" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-xs font-bold">Start time
                    <input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" required class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-xs font-bold">End time (optional)
                    <input name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <div class="border-t border-slate-100 pt-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">First ticket type</h3>
                    <label class="mt-3 block text-xs font-bold">Ticket name
                        <input name="ticket_name" value="{{ old('ticket_name', 'General admission') }}" required maxlength="100" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="mt-3 block text-xs font-bold">Ticket description
                        <input name="ticket_description" value="{{ old('ticket_description') }}" maxlength="255" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <label class="block text-xs font-bold">Price (ZMW)
                            <input name="ticket_price" type="number" step="0.01" min="0" value="{{ old('ticket_price') }}" required class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                        </label>
                        <label class="block text-xs font-bold">Quantity
                            <input name="ticket_quantity" type="number" min="1" value="{{ old('ticket_quantity') }}" required class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                        </label>
                    </div>
                    <label class="mt-3 block text-xs font-bold">Max tickets per order
                        <input name="ticket_max_per_order" type="number" min="1" max="100" value="{{ old('ticket_max_per_order', 10) }}" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                </div>
                <label class="block text-xs font-bold">Initial status
                    <select name="status" required class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="draft">Draft</option>
                        <option value="published" @selected(old('status') === 'published')>Published</option>
                    </select>
                </label>
                <button class="w-full rounded-lg bg-amber-400 px-4 py-3 text-sm font-extrabold text-slate-950 hover:bg-amber-300">Create event</button>
            </form>
        </section>
    </div>
@endsection
