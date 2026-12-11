@extends('layouts.organizer', ['title' => $series['title']])

@section('content')
    @php
        $events = $series['events'] ?? [];
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('series.index') }}" class="text-xs font-bold text-[#6F6D68] underline decoration-[#C7A574] underline-offset-4">All series &amp; tours</a>
            <p class="ot-eyebrow mt-4">{{ ucfirst($series['category']) }} · {{ $series['status'] }} · {{ count($events) }} {{ \Illuminate\Support\Str::plural('date', count($events)) }}</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">{{ $series['title'] }}</h2>
            @if (!empty($series['subtitle']))
                <p class="mt-1 text-sm text-[#6F6D68]">{{ $series['subtitle'] }}</p>
            @endif
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.25fr)_minmax(20rem,0.75fr)]">
        <section class="ot-card overflow-hidden">
            <div class="border-b border-[#D9D3C9] px-5 py-4 sm:px-6">
                <p class="ot-eyebrow">Scheduled dates &amp; stops</p>
                <h3 class="mt-1 text-base font-extrabold">All events in this series</h3>
            </div>
            <div class="divide-y divide-[#D9D3C9]">
                @forelse ($events as $dateEvent)
                    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-[#6F6D68]">
                                {{ \Illuminate\Support\Carbon::parse($dateEvent['starts_at'])->format('D, d M Y · H:i') }}
                                <span class="ml-2 rounded-full bg-[#F5F3EF] px-2 py-0.5 text-[10px] uppercase">{{ $dateEvent['status'] }}</span>
                            </p>
                            <p class="mt-1 truncate text-sm font-extrabold">{{ $dateEvent['name'] }}</p>
                            <p class="mt-0.5 text-xs text-[#6F6D68]">{{ $dateEvent['venue_name'] }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('events.show', $dateEvent['slug']) }}" class="ot-button-secondary">Overview</a>
                            <a href="{{ route('events.edit', $dateEvent['slug']) }}" class="ot-button-secondary">Edit</a>
                            <a href="{{ route('events.check-in', $dateEvent['slug']) }}" class="ot-button-secondary">Check-in</a>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-[#6F6D68]">No dates added yet.</p>
                @endforelse
            </div>
        </section>

        <aside class="space-y-6">
            <section class="ot-card overflow-hidden">
                <div class="border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                    <p class="ot-eyebrow">Add another date / stop</p>
                    <p class="mt-1 text-[11px] text-[#6F6D68]">Clones your existing ticket tiers automatically.</p>
                </div>
                <form method="POST" action="{{ route('series.dates.store', $series['slug']) }}" class="space-y-4 p-5 sm:p-6">
                    @csrf
                    <label class="ot-label">Stop or day label <span class="font-medium text-[#6F6D68]">(optional)</span>
                        <input name="label" maxlength="120" value="{{ old('label') }}" class="ot-input mt-2" placeholder="e.g. Kitwe Stop or Day 4">
                    </label>
                    <label class="ot-label">Venue
                        <input name="venue_name" required maxlength="200" value="{{ old('venue_name') }}" class="ot-input mt-2" placeholder="Venue name">
                    </label>
                    <label class="ot-label">Venue address <span class="font-medium text-[#6F6D68]">(optional)</span>
                        <input name="venue_address" maxlength="300" value="{{ old('venue_address') }}" class="ot-input mt-2" placeholder="City or street address">
                    </label>
                    <label class="ot-label">Starts
                        <input name="starts_at" type="datetime-local" required value="{{ old('starts_at') }}" class="ot-input mt-2">
                    </label>
                    <label class="ot-label">Ends <span class="font-medium text-[#6F6D68]">(optional)</span>
                        <input name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" class="ot-input mt-2">
                    </label>
                    <button type="submit" class="ot-button-primary w-full">+ Add date to series</button>
                </form>
            </section>

            <section class="ot-card overflow-hidden">
                <div class="border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                    <p class="ot-eyebrow">Series details</p>
                </div>
                <form method="POST" action="{{ route('series.update', $series['slug']) }}" class="space-y-4 p-5 sm:p-6">
                    @csrf
                    @method('PATCH')
                    <label class="ot-label">Series title
                        <input name="title" required maxlength="200" value="{{ old('title', $series['title']) }}" class="ot-input mt-2">
                    </label>
                    <label class="ot-label">Subtitle <span class="font-medium text-[#6F6D68]">(optional)</span>
                        <input name="subtitle" maxlength="120" value="{{ old('subtitle', $series['subtitle'] ?? '') }}" class="ot-input mt-2">
                    </label>
                    <label class="ot-label">Category
                        <input name="category" required maxlength="50" value="{{ old('category', $series['category']) }}" class="ot-input mt-2">
                    </label>
                    <label class="ot-label">Description
                        <textarea name="description" rows="3" required class="ot-input mt-2 resize-y">{{ old('description', $series['description']) }}</textarea>
                    </label>
                    <label class="ot-label">Visibility
                        <select name="status" required class="ot-input mt-2">
                            <option value="draft" @selected(old('status', $series['status']) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $series['status']) === 'published')>Published</option>
                        </select>
                    </label>
                    <button type="submit" class="ot-button-secondary w-full">Save series details</button>
                </form>
            </section>
        </aside>
    </div>
@endsection
