@extends('layouts.admin', ['title' => 'Audit trail'])

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <form method="GET" class="flex flex-wrap items-end gap-3 border-b border-slate-100 p-5">
            <label class="text-xs font-bold">Action
                <input name="action" value="{{ $filters['action'] ?? '' }}" placeholder="event.updated" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <label class="text-xs font-bold">From
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <label class="text-xs font-bold">To
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1.5 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-bold text-white">Filter log</button>
        </form>
        <div class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                <article class="grid gap-3 px-5 py-4 lg:grid-cols-[10rem_1fr_1.2fr]">
                    <div>
                        <p class="font-mono text-xs font-bold text-slate-900">{{ $log['action'] }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ \Illuminate\Support\Carbon::parse($log['created_at'])->format('d M Y H:i:s') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold">{{ $log['actor']['name'] ?? 'Deleted user' }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $log['actor']['email'] ?? 'Account removed' }} · {{ $log['ip_address'] ?? 'No IP recorded' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-600">{{ class_basename($log['subject_type'] ?? 'Record') }} #{{ $log['subject_id'] ?? '—' }}</p>
                        <pre class="mt-2 overflow-x-auto whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 text-[10px] text-slate-600">{{ json_encode($log['metadata'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </div>
                </article>
            @empty
                <p class="px-5 py-12 text-center text-sm text-slate-500">No administrative changes have been recorded yet.</p>
            @endforelse
        </div>
    </section>
@endsection
