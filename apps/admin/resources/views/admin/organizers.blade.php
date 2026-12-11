@extends('layouts.admin', ['title' => 'Organizer management'])

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-extrabold">Platform organizers</h2>
            <p class="mt-1 text-xs text-slate-500">Manage account status and platform commission terms.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($organizers as $organizer)
                <form method="POST" action="{{ route('organizers.update', $organizer['id']) }}" class="grid gap-4 px-5 py-5 lg:grid-cols-[1fr_12rem_12rem_auto] lg:items-center">
                    @csrf
                    @method('PATCH')
                    <div class="min-w-0">
                        <p class="truncate font-bold">{{ $organizer['name'] }}</p>
                        <p class="mt-1 truncate text-xs text-slate-500">{{ $organizer['account']['name'] ?? 'No account' }} · {{ $organizer['account']['email'] ?? $organizer['contact_email'] }}</p>
                        <p class="mt-1 text-[11px] text-slate-400">{{ $organizer['events_count'] }} events · {{ $organizer['tier'] }}</p>
                    </div>
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Account status
                        <select name="status" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold normal-case tracking-normal text-slate-900">
                            <option value="active" @selected($organizer['status'] === 'active')>Active</option>
                            <option value="suspended" @selected($organizer['status'] === 'suspended')>Suspended</option>
                        </select>
                    </label>
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Commission %
                        <input type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ $organizer['commission_rate'] }}" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold normal-case tracking-normal text-slate-900">
                    </label>
                    <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-bold text-white hover:bg-slate-700">Save</button>
                </form>
            @empty
                <p class="px-5 py-12 text-center text-sm text-slate-500">No organizers registered.</p>
            @endforelse
        </div>
    </section>
@endsection
