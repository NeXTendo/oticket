<x-layouts.organizer :title="'Staff & Scanners — ' . $event->name" :event="$event">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12"
     x-data="{ addModal: false, limitModal: false }">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#6F6D68] mb-1">
                <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-[#1F1F1D]">{{ $event->name }}</a>
                <span>/</span>
                <span class="text-[#1F1F1D]">Staff &amp; Scanners</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1F1D] tracking-tight">Staff &amp; Scanner Access</h1>
            <p class="text-xs text-[#6F6D68] mt-1">
                Configure scoped scanner staff credentials, enforce gate zones, and monitor the live audit ledger.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('scanner.login') }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[#D9D3C9] bg-[#FFFFFF] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                <span>Open Scanner Portal</span>
            </a>
            <button @click="addModal = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1F1F1D] text-[#FAF9F5] text-xs font-bold hover:bg-[#3A3A38] transition-colors"
                    id="add-staff-btn">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span>Add Scanner Staff</span>
            </button>
        </div>
    </div>

    {{-- Event Navigation Tabs --}}
    <div class="flex items-center gap-2 border-b border-[#D9D3C9] mb-8 overflow-x-auto text-xs font-semibold pb-px">
        <a href="{{ route('organizer.events.show', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Overview
        </a>
        <a href="{{ route('organizer.events.orders', $event) }}"
           class="px-3.5 py-2.5 border-b-2 border-transparent text-[#6F6D68] hover:text-[#1F1F1D] hover:border-[#D9D3C9] transition-colors">
            Orders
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
           class="px-3.5 py-2.5 border-b-2 border-[#1F1F1D] text-[#1F1F1D] font-bold">
            Staff &amp; Scanners ({{ $staffMembers->count() }})
        </a>
    </div>

    {{-- Flash Credential Banner (Shown right after creating staff) --}}
    @if(session('staff_created'))
        @php
            $c = session('staff_created');
            $scannerUrl = route('scanner.login');
            $shareText = "OTicket Scanner Access\n\nEvent: {$event->name}\nStaff: {$c['name']}\nRole: {$c['role']}\nZone: {$c['zone']}\n\nSign-in link: {$scannerUrl}\nStaff Code: {$c['staff_code']}\nPIN: {$c['pin']}\n\nThis credential is valid for this event only. Do not share with unauthorised persons.";
            $whatsappText = urlencode($shareText);
        @endphp
        <div class="mb-8 rounded-2xl bg-[#1F1F1D] text-[#FAF9F5] border border-white/10 shadow-xl overflow-hidden"
             x-data="{ copied: false }">

            {{-- Header strip --}}
            <div class="flex items-center gap-2 px-5 py-3 border-b border-white/10 bg-white/[0.03]">
                <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#3F6B4A]/30 text-[#6CE084] text-[10px] font-bold uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Credential Ready
                </span>
                <span class="text-xs text-white/40">Share this with <strong class="text-white/70">{{ $c['name'] }}</strong></span>
            </div>

            {{-- Credential card body --}}
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">

                    {{-- Left: credential details --}}
                    <div class="bg-white/5 border border-white/10 rounded-xl p-4 font-mono space-y-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-[10px] uppercase font-bold text-white/40 mb-0.5">Event</div>
                                <div class="text-xs font-bold text-white/80">{{ $event->name }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] uppercase font-bold text-white/40 mb-0.5">Role / Zone</div>
                                <div class="text-xs font-bold text-white/80">{{ $c['role'] }} · {{ $c['zone'] }}</div>
                            </div>
                        </div>
                        <div class="border-t border-white/10 pt-3 flex items-center justify-between">
                            <div>
                                <div class="text-[10px] uppercase font-bold text-white/40 mb-0.5">Staff Code</div>
                                <div class="text-xl font-black text-white tracking-widest">{{ $c['staff_code'] }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] uppercase font-bold text-white/40 mb-0.5">PIN</div>
                                <div class="text-xl font-black text-[#E5A93C] tracking-widest">{{ $c['pin'] }}</div>
                            </div>
                        </div>
                        <div class="border-t border-white/10 pt-2">
                            <div class="text-[10px] uppercase font-bold text-white/40 mb-0.5">Sign-in URL</div>
                            <div class="text-[11px] text-[#E5A93C]/80 break-all">{{ $scannerUrl }}</div>
                        </div>
                    </div>

                    {{-- Right: share actions --}}
                    <div class="flex flex-col gap-2.5 justify-center">
                        <p class="text-[11px] text-white/50 mb-1">Send these details via:</p>

                        {{-- Copy to clipboard --}}
                        <button type="button"
                                @click="navigator.clipboard.writeText({{ json_encode($shareText) }}).then(() => { copied = true; setTimeout(() => copied = false, 2500) })"
                                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 transition-colors text-sm font-bold text-white w-full"
                                id="copy-credential-btn">
                            <template x-if="!copied">
                                <svg class="w-4 h-4 text-white/60 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                            </template>
                            <template x-if="copied">
                                <svg class="w-4 h-4 text-[#6CE084] shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </template>
                            <span x-text="copied ? 'Copied to clipboard!' : 'Copy full message'"></span>
                        </button>

                        {{-- WhatsApp --}}
                        <a href="https://wa.me/?text={{ $whatsappText }}"
                           target="_blank"
                           rel="noopener"
                           class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-[#25D366]/10 border border-[#25D366]/20 hover:bg-[#25D366]/20 transition-colors text-sm font-bold text-[#25D366] w-full"
                           id="share-whatsapp-btn">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Share via WhatsApp
                        </a>

                        {{-- SMS / iMessage --}}
                        <a href="sms:?body={{ $whatsappText }}"
                           class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors text-sm font-bold text-white/80 w-full"
                           id="share-sms-btn">
                            <svg class="w-4 h-4 text-white/50 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                            Send via SMS / iMessage
                        </a>

                        {{-- Native share (mobile only) --}}
                        <button type="button"
                                onclick="if(navigator.share){navigator.share({title:'OTicket Scanner Access',text:{{ json_encode($shareText) }}})}"
                                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors text-sm font-bold text-white/80 w-full sm:hidden"
                                id="native-share-btn">
                            <svg class="w-4 h-4 text-white/50 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/></svg>
                            Share…
                        </button>
                    </div>
                </div>

                <p class="text-[10px] text-white/30 border-t border-white/10 pt-3">
                    ⚠ This is the only time the PIN is visible. It is stored hashed. Keep these credentials secure — they grant direct gate access for <strong class="text-white/50">{{ $event->name }}</strong>.
                </p>
            </div>
        </div>
    @endif

    {{-- KPI Cards --}}
    @php
        $limit = $event->scanner_limit ?: 8;
        $activeDevicesCount = $staffMembers->flatMap->activeDevices->count();
        $totalStaffScans = $staffMembers->sum('scans_count');
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">Staff Allocated</span>
                    <button @click="limitModal = true" class="text-[10px] font-bold text-[#1F1F1D] underline hover:text-[#6F6D68]">
                        Adjust Limit
                    </button>
                </div>
                <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight mt-1">
                    {{ $activeStaffCount }} <span class="text-sm font-semibold text-[#6F6D68]">/ {{ $limit }}</span>
                </div>
            </div>
            <div class="w-full bg-[#E5E0D8] rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-[#1F1F1D] h-1.5 rounded-full" style="width: {{ min(100, round(($activeStaffCount / $limit) * 100)) }}%"></div>
            </div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Active Devices Online</div>
            <div class="text-3xl font-extrabold text-[#3F6B4A] tracking-tight flex items-center gap-2">
                <span>{{ $activeDevicesCount }}</span>
                @if($activeDevicesCount > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-[#3F6B4A] animate-pulse"></span>
                @endif
            </div>
            <div class="text-xs text-[#6F6D68] mt-1">Registered hardware terminals</div>
        </div>

        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl p-5">
            <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-1">Staff Verified Admittances</div>
            <div class="text-3xl font-extrabold text-[#1F1F1D] tracking-tight">{{ number_format($totalStaffScans) }}</div>
            <div class="text-xs text-[#6F6D68] mt-1">Tickets processed by staff accounts</div>
        </div>
    </div>

    {{-- ── 1. Event Staff Members Table ────────────────────────────────────── --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden mb-12">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#1F1F1D]">Authorized Event Staff ({{ $staffMembers->count() }})</h2>
            <span class="text-xs text-[#6F6D68]">Enforced 1 device per account</span>
        </div>

        @if($staffMembers->isEmpty())
            <div class="px-6 py-12 text-center text-xs text-[#6F6D68]">
                No staff members configured for this event. Click <strong>Add Scanner Staff</strong> above to allocate credentials.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D9D3C9] bg-[#FAF9F5]/50 text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3.5">Staff &amp; Code</th>
                            <th class="px-4 py-3.5">Role</th>
                            <th class="px-4 py-3.5">Assigned Zone</th>
                            <th class="px-4 py-3.5">Active Device</th>
                            <th class="px-4 py-3.5">Scans</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($staffMembers as $staff)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#1F1F1D] text-xs">{{ $staff->name }}</div>
                                    <div class="font-mono text-[11px] text-[#6F6D68] mt-0.5">{{ $staff->staff_code }}</div>
                                </td>

                                <td class="px-4 py-4">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                        {{ $staff->role === 'supervisor' ? 'bg-[#FAF4E8] text-[#9A7235]' : ($staff->role === 'event_manager' ? 'bg-[#F0F5F1] text-[#3F6B4A]' : 'bg-[#F1EBE1] text-[#1F1F1D]') }}">
                                        {{ ucfirst(str_replace('_', ' ', $staff->role)) }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-xs font-semibold text-[#1F1F1D]">
                                    {{ $staff->zone }}
                                </td>

                                <td class="px-4 py-4 text-xs">
                                    @php $activeDev = $staff->activeDevices->first(); @endphp
                                    @if($activeDev)
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-[#3F6B4A]"></span>
                                            <span class="font-semibold text-[#1F1F1D]">{{ $activeDev->device_name }}</span>
                                            <form method="POST" action="{{ route('organizer.events.staff.device.revoke', [$event, $staff, $activeDev]) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        title="Disconnect device"
                                                        class="text-[10px] text-[#A64A43] hover:underline ml-1">
                                                    Revoke
                                                </button>
                                            </form>
                                        </div>
                                        <div class="text-[10px] text-[#6F6D68] mt-0.5">Active {{ $activeDev->last_active_at->diffForHumans() }}</div>
                                    @else
                                        <span class="text-[#6F6D68] text-xs">No active phone</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#1F1F1D]">
                                    {{ $staff->scans_count }}
                                </td>

                                <td class="px-4 py-4">
                                    @if($staff->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#FAF0EF] text-[#A64A43] text-[10px] font-bold">
                                            Revoked
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('organizer.events.staff.toggle', [$event, $staff]) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded text-xs font-semibold border transition-colors
                                                {{ $staff->status === 'active' ? 'border-[#D9D3C9] text-[#A64A43] hover:bg-[#FAF0EF]' : 'border-[#3F6B4A] text-[#3F6B4A] hover:bg-[#F0F5F1]' }}">
                                            {{ $staff->status === 'active' ? 'Revoke Access' : 'Restore Access' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ── 2. Live Check-in Audit Ledger (Immutable Stream) ───────────────── --}}
    <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xs font-bold text-[#1F1F1D]">Immutable Check-in Audit Ledger</h2>
                <p class="text-[11px] text-[#6F6D68]">Cryptographic trail of all accepted, rejected, and reversed scan events</p>
            </div>
            <span class="text-xs font-mono text-[#6F6D68]">Showing last {{ $auditLogs->count() }} events</span>
        </div>

        @if($auditLogs->isEmpty())
            <div class="px-6 py-12 text-center text-xs text-[#6F6D68]">
                No check-in transactions recorded yet.
            </div>
        @else
            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="sticky top-0 bg-[#FAF9F5] border-b border-[#D9D3C9]">
                        <tr class="text-[10px] font-bold uppercase tracking-widest text-[#6F6D68]">
                            <th class="px-6 py-3">Time</th>
                            <th class="px-4 py-3">Result</th>
                            <th class="px-4 py-3">Ticket / Attendee</th>
                            <th class="px-4 py-3">Gate / Zone</th>
                            <th class="px-4 py-3">Staff Operator</th>
                            <th class="px-6 py-3 text-right">Audit Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D9D3C9]">
                        @foreach($auditLogs as $log)
                            <tr class="hover:bg-[#FAF9F5]/70 transition-colors">
                                <td class="px-6 py-3.5 font-mono text-xs text-[#6F6D68]">
                                    <div>{{ $log->scanned_at->format('H:i:s') }}</div>
                                    <div class="text-[10px]">{{ $log->scanned_at->format('d M') }}</div>
                                </td>

                                <td class="px-4 py-3.5">
                                    @if($log->result === 'success')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold">
                                            ✓ ACCEPTED
                                        </span>
                                    @elseif($log->result === 'reversed')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#FAF4E8] text-[#9A7235] text-[10px] font-bold">
                                            ↺ REVERSED
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#FAF0EF] text-[#A64A43] text-[10px] font-bold">
                                            ✕ REJECTED
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5">
                                    <div class="font-mono text-xs font-bold text-[#1F1F1D]">#{{ $log->ticket_code_scanned ?: ($log->ticket?->ticket_code ?? 'UNKNOWN') }}</div>
                                    @if($log->ticket)
                                        <div class="text-[11px] text-[#6F6D68]">{{ $log->ticket->holder_name ?: ($log->ticket->user->name ?? 'Attendee') }} · {{ $log->ticket->ticketType->name ?? 'Tier' }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 text-xs font-semibold text-[#1F1F1D]">
                                    {{ $log->gate }}
                                </td>

                                <td class="px-4 py-3.5 text-xs">
                                    <div class="font-semibold text-[#1F1F1D]">{{ $log->scanned_by_name }}</div>
                                    @if($log->device)
                                        <div class="text-[10px] text-[#6F6D68]">{{ $log->device->device_name }}</div>
                                    @endif
                                </td>

                                <td class="px-6 py-3.5 text-right text-xs">
                                    @if($log->result_reason)
                                        <span class="text-[11px] font-semibold text-[#A64A43] uppercase tracking-wider">{{ str_replace('_', ' ', $log->result_reason) }}</span>
                                    @elseif($log->result === 'success' && $log->ticket && $log->ticket->status === 'used')
                                        <form method="POST" action="{{ route('organizer.events.checkin.reverse', [$event, $log->ticket]) }}" class="inline"
                                              onsubmit="return confirm('Reverse check-in for ticket #{{ $log->ticket->ticket_code }}?')">
                                            @csrf
                                            <input type="hidden" name="reason" value="Organizer administrative correction">
                                            <button type="submit" class="text-[11px] text-[#6F6D68] hover:text-[#A64A43] underline font-semibold">
                                                Reverse
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-white/30">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ── MODAL: Add Staff Member ─────────────────────────────────────────── --}}
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
        <div @click.away="addModal = false" class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-[#D9D3C9] mb-4">
                <h3 class="text-base font-extrabold text-[#1F1F1D]">Add Scanner Staff</h3>
                <button @click="addModal = false" class="text-[#6F6D68] hover:text-[#1F1F1D] p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('organizer.events.staff.store', $event) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-[#1F1F1D] mb-1">Staff Member Name / Post</label>
                    <input type="text"
                           name="name"
                           required
                           placeholder="e.g. Gate 1 — Scanner 01 or James Mwansa"
                           class="w-full bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl px-3.5 py-2.5 text-xs text-[#1F1F1D] outline-none focus:border-[#1F1F1D]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#1F1F1D] mb-1">Role Authority</label>
                        <select name="role" class="w-full bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl px-3 py-2 text-xs text-[#1F1F1D] outline-none focus:border-[#1F1F1D]">
                            <option value="scanner">Check-in Scanner</option>
                            <option value="supervisor">Supervisor (Can Reverse)</option>
                            <option value="event_manager">Event Manager</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1F1F1D] mb-1">Assigned Zone</label>
                        <select name="zone" class="w-full bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl px-3 py-2 text-xs text-[#1F1F1D] outline-none focus:border-[#1F1F1D]">
                            <option value="All">All Entrances</option>
                            <option value="Main Entrance">Main Entrance</option>
                            <option value="VIP Entrance">VIP Entrance</option>
                            <option value="Gate 1">Gate 1</option>
                            <option value="Gate 2">Gate 2</option>
                            <option value="Backstage">Backstage</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1F1F1D] mb-1">Access PIN (4–6 digits)</label>
                    <input type="text"
                           name="access_pin"
                           required
                           maxlength="10"
                           value="{{ rand(1000, 9999) }}"
                           placeholder="e.g. 5421"
                           class="w-full bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl px-3.5 py-2.5 font-mono text-sm font-bold text-[#1F1F1D] outline-none focus:border-[#1F1F1D]">
                    <span class="text-[10px] text-[#6F6D68]">Auto-generated PIN (you can change it).</span>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#D9D3C9]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 text-xs font-semibold text-[#6F6D68]">Cancel</button>
                    <button type="submit" class="btn-primary text-xs px-4 py-2">Create Staff Credential</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── MODAL: Adjust Scanner Limit ───────────────────────────────────── --}}
    <div x-show="limitModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
        <div @click.away="limitModal = false" class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl max-w-sm w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-[#D9D3C9] mb-4">
                <h3 class="text-base font-extrabold text-[#1F1F1D]">Adjust Scanner Limit</h3>
                <button @click="limitModal = false" class="text-[#6F6D68] hover:text-[#1F1F1D] p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('organizer.events.scanner-limit', $event) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-[#1F1F1D] mb-1">Maximum Allowed Scanner Staff</label>
                    <input type="number"
                           name="scanner_limit"
                           min="1"
                           max="50"
                           value="{{ $limit }}"
                           required
                           class="w-full bg-[#FAF9F5] border border-[#D9D3C9] rounded-xl px-3.5 py-2.5 font-mono text-sm font-bold text-[#1F1F1D] outline-none focus:border-[#1F1F1D]">
                    <span class="text-[10px] text-[#6F6D68]">Adjust based on gates and security requirements for {{ $event->name }}.</span>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#D9D3C9]">
                    <button type="button" @click="limitModal = false" class="px-4 py-2 text-xs font-semibold text-[#6F6D68]">Cancel</button>
                    <button type="submit" class="btn-primary text-xs px-4 py-2">Update Limit</button>
                </div>
            </form>
        </div>
    </div>

</div>
</x-layouts.organizer>
