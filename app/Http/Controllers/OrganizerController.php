<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Event;
use App\Models\EventStaff;
use App\Models\Order;
use App\Models\Organizer;
use App\Models\StaffDevice;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Services\CheckInService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrganizerController extends Controller
{
    protected function getOrganizerOrRedirect(): ?Organizer
    {
        return auth()->user()->organizer;
    }

    protected function resolveOwnEvent(Event $event): void
    {
        $organizer = $this->getOrganizerOrRedirect();
        abort_unless($organizer && $event->organizer_id === $organizer->id, 403);
    }

    // ── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer')
                ->with('info', 'Please complete your organizer profile to access the dashboard.');
        }

        $events = Event::where('organizer_id', $organizer->id)
            ->with(['ticketTypes', 'orders'])
            ->orderByDesc('created_at')
            ->get();

        $totalTicketsSold = $events->flatMap->ticketTypes->sum('quantity_sold');
        $totalRevenue = 0;
        foreach ($events as $event) {
            foreach ($event->ticketTypes as $tt) {
                $totalRevenue += ($tt->price * $tt->quantity_sold);
            }
        }

        return view('organizer.dashboard', compact('organizer', 'events', 'totalTicketsSold', 'totalRevenue'));
    }

    // ── Events list ──────────────────────────────────────────────────────────

    public function eventsIndex()
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer');
        }

        $events = Event::where('organizer_id', $organizer->id)
            ->with('ticketTypes')
            ->orderByDesc('starts_at')
            ->get();

        return view('organizer.events.index', compact('organizer', 'events'));
    }

    // ── Event CRUD ───────────────────────────────────────────────────────────

    public function createEvent(Request $request)
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer')
                ->with('info', 'Please set up your organizer profile before creating an event.');
        }

        $isOnboarding = $request->boolean('onboarding');

        return view('organizer.events.create', compact('organizer', 'isOnboarding'));
    }

    public function storeEvent(Request $request)
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'cover_image_path' => ['nullable', 'string', 'max:500'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'venue_lat' => ['nullable', 'numeric'],
            'venue_lng' => ['nullable', 'numeric'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['required', 'string', 'in:published,draft'],
            'tickets' => ['required', 'array', 'min:1'],
            'tickets.*.name' => ['required', 'string', 'max:100'],
            'tickets.*.description' => ['nullable', 'string', 'max:255'],
            'tickets.*.price' => ['required', 'numeric', 'min:0'],
            'tickets.*.quantity_total' => ['required', 'integer', 'min:1'],
            'tickets.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $coverImagePath = $data['cover_image_path'] ?? null;
        if ($request->hasFile('cover_image_file')) {
            $request->validate(['cover_image_file' => ['image', 'max:5120']]);
            $stored = $request->file('cover_image_file')->store('events', 'public');
            $coverImagePath = asset('storage/'.$stored);
        }

        $slug = Str::slug($data['name']);
        if (Event::where('slug', $slug)->exists()) {
            $slug .= '-'.strtolower(Str::random(4));
        }

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'category' => $data['category'],
            'cover_image_path' => $coverImagePath,
            'venue_name' => $data['venue_name'],
            'venue_address' => $data['venue_address'],
            'venue_lat' => $data['venue_lat'] ?? null,
            'venue_lng' => $data['venue_lng'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'status' => $data['status'],
        ]);

        foreach ($data['tickets'] as $ticketData) {
            TicketType::create([
                'event_id' => $event->id,
                'name' => $ticketData['name'],
                'description' => $ticketData['description'] ?? null,
                'price' => $ticketData['price'],
                'quantity_total' => $ticketData['quantity_total'],
                'quantity_sold' => 0,
                'quantity_reserved' => 0,
                'max_per_order' => $ticketData['max_per_order'] ?? 10,
                'is_active' => true,
            ]);
        }

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Event created successfully!');
    }

    public function showEvent(Event $event)
    {
        $this->resolveOwnEvent($event);
        $event->load(['organizer', 'ticketTypes' => fn ($q) => $q->orderBy('price'), 'orders']);

        $totalSold = $event->ticketTypes->sum('quantity_sold');
        $totalCap = $event->ticketTypes->sum('quantity_total');
        $totalRevenue = $event->ticketTypes->sum(fn ($tt) => $tt->price * $tt->quantity_sold);
        $fillPct = $totalCap > 0 ? round(($totalSold / $totalCap) * 100) : 0;
        $daysAway = (int) now()->startOfDay()->diffInDays($event->starts_at->copy()->startOfDay(), false);

        return view('organizer.events.show', compact('event', 'totalSold', 'totalCap', 'totalRevenue', 'fillPct', 'daysAway'));
    }

    public function editEvent(Event $event)
    {
        $this->resolveOwnEvent($event);
        $event->load('ticketTypes');

        $organizer = $event->organizer;

        return view('organizer.events.edit', compact('organizer', 'event'));
    }

    public function updateEvent(Request $request, Event $event)
    {
        $this->resolveOwnEvent($event);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'cover_image_path' => ['nullable', 'string', 'max:500'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['required', 'string', 'in:published,draft'],
        ]);

        if ($request->hasFile('cover_image_file')) {
            $request->validate(['cover_image_file' => ['image', 'max:5120']]);
            $stored = $request->file('cover_image_file')->store('events', 'public');
            $data['cover_image_path'] = asset('storage/'.$stored);
        }

        $event->update($data);

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    // ── Event-scoped pages ───────────────────────────────────────────────────

    public function eventOrders(Event $event)
    {
        $this->resolveOwnEvent($event);

        $orders = Order::where('event_id', $event->id)
            ->with(['user', 'items.ticketType'])
            ->orderByDesc('created_at')
            ->get();

        return view('organizer.events.orders', compact('event', 'orders'));
    }

    public function eventAttendees(Event $event)
    {
        $this->resolveOwnEvent($event);

        $tickets = Ticket::where('event_id', $event->id)
            ->with(['user', 'ticketType', 'checkIns'])
            ->orderByDesc('created_at')
            ->get();

        return view('organizer.events.attendees', compact('event', 'tickets'));
    }

    public function eventCheckin(Event $event)
    {
        $this->resolveOwnEvent($event);

        $totalTickets = Ticket::where('event_id', $event->id)->count();
        $checkedInCount = Ticket::where('event_id', $event->id)->where('status', 'used')->count();
        $tickets = Ticket::where('event_id', $event->id)
            ->with(['user', 'ticketType', 'checkIns'])
            ->orderByDesc('updated_at')
            ->get();

        return view('organizer.events.checkin', compact('event', 'totalTickets', 'checkedInCount', 'tickets'));
    }

    public function processCheckin(Request $request, Event $event)
    {
        $this->resolveOwnEvent($event);

        $request->validate([
            'ticket_code' => ['required', 'string'],
        ]);

        $ticketCode = trim(strtoupper($request->input('ticket_code')));

        $ticket = Ticket::where('ticket_code', $ticketCode)->first();
        if (! $ticket || $ticket->event_id !== $event->id) {
            return back()->with('scan_error', "Ticket code \"{$ticketCode}\" not found for this event.");
        }

        $checkInService = app(CheckInService::class);
        $result = $checkInService->scan(
            ticketCode: $ticketCode,
            event: $event,
            scannedBy: auth()->user()
        );

        if ($result['ok']) {
            $name = $ticket->user->name ?? 'Attendee';
            $type = $ticket->ticketType->name ?? 'Standard';

            return back()->with('scan_success', "Successfully checked in {$name} ({$type}) — Ticket #{$ticketCode}");
        }

        if ($result['status'] === 'already_checked_in') {
            return back()->with('scan_error', "Ticket #{$ticketCode} has already been checked in.");
        }

        return back()->with('scan_error', "Ticket #{$ticketCode} is invalid or has been cancelled.");
    }

    // ── Global sales ─────────────────────────────────────────────────────────

    public function orders()
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer');
        }

        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');

        $orders = Order::whereIn('event_id', $eventIds)
            ->with(['user', 'event', 'items.ticketType'])
            ->orderByDesc('created_at')
            ->get();

        return view('organizer.orders', compact('organizer', 'orders'));
    }

    public function attendees()
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer');
        }

        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');

        $tickets = Ticket::whereIn('event_id', $eventIds)
            ->with(['user', 'event', 'ticketType', 'checkIns'])
            ->orderByDesc('created_at')
            ->get();

        return view('organizer.attendees', compact('organizer', 'tickets'));
    }

    public function checkin()
    {
        $organizer = $this->getOrganizerOrRedirect();

        if (! $organizer) {
            return redirect()->route('onboarding.organizer');
        }

        $events = Event::where('organizer_id', $organizer->id)
            ->published()
            ->upcoming()
            ->orderBy('starts_at')
            ->get();

        return view('organizer.checkin', compact('organizer', 'events'));
    }

    // ── Staff & Scanner Access ───────────────────────────────────────────────

    public function eventStaff(Event $event)
    {
        $this->resolveOwnEvent($event);

        $staffMembers = EventStaff::where('event_id', $event->id)
            ->with(['activeDevices', 'devices'])
            ->latest()
            ->get();

        $activeStaffCount = $staffMembers->where('status', 'active')->count();

        // Immutable check-in audit ledger
        $auditLogs = CheckIn::where('event_id', $event->id)
            ->with(['ticket.ticketType', 'staff', 'device'])
            ->latest('scanned_at')
            ->take(50)
            ->get();

        return view('organizer.events.staff', compact('event', 'staffMembers', 'activeStaffCount', 'auditLogs'));
    }

    public function storeStaff(Request $request, Event $event)
    {
        $this->resolveOwnEvent($event);

        $activeStaffCount = EventStaff::where('event_id', $event->id)->where('status', 'active')->count();
        $limit = $event->scanner_limit ?: 8;

        if ($activeStaffCount >= $limit) {
            return back()->with('error', "Scanner staff limit reached ({$limit}). Please increase your event scanner limit to add more staff.");
        }

        $request->merge([
            'name' => $request->input('name') ?? $request->input('staff_name'),
            'access_pin' => $request->input('access_pin') ?? $request->input('pin'),
            'zone' => $request->input('zone') ?? $request->input('assigned_zone') ?? 'All',
            'role' => $request->input('role') ?? 'scanner',
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'role' => ['required', 'string', 'in:scanner,supervisor,event_manager'],
            'zone' => ['required', 'string', 'max:50'],
            'access_pin' => ['required', 'string', 'min:4', 'max:10'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date'],
        ]);

        $code = 'SCN-'.strtoupper(Str::random(6));
        while (EventStaff::where('staff_code', $code)->exists()) {
            $code = 'SCN-'.strtoupper(Str::random(6));
        }

        // Default valid_from to 2 hours before event start, valid_until to 4 hours after end (or +8 hrs if no end)
        $validFrom = ! empty($data['valid_from']) ? Carbon::parse($data['valid_from']) : $event->starts_at->copy()->subHours(2);
        $validUntil = ! empty($data['valid_until']) ? Carbon::parse($data['valid_until']) : ($event->ends_at ? $event->ends_at->copy()->addHours(4) : $event->starts_at->copy()->addHours(12));

        $staff = EventStaff::create([
            'event_id' => $event->id,
            'organizer_id' => $event->organizer_id,
            'staff_code' => $code,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'access_pin' => Hash::make($data['access_pin']),
            'role' => $data['role'],
            'zone' => $data['zone'],
            'status' => 'active',
            'max_active_devices' => 1,
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
        ]);

        return back()->with('staff_created', [
            'name' => $staff->name,
            'staff_code' => $code,
            'pin' => $data['access_pin'],
            'role' => ucfirst(str_replace('_', ' ', $staff->role)),
            'zone' => $staff->zone,
        ]);
    }

    public function toggleStaffStatus(Event $event, EventStaff $staff)
    {
        $this->resolveOwnEvent($event);
        abort_unless($staff->event_id === $event->id, 404);

        $newStatus = $staff->status === 'active' ? 'revoked' : 'active';
        $staff->update(['status' => $newStatus]);

        if ($newStatus === 'revoked') {
            $staff->activeDevices()->update(['status' => 'revoked']);
        }

        $msg = $newStatus === 'active' ? "Access restored for {$staff->name}." : "Access revoked for {$staff->name}. Active devices disconnected.";

        return back()->with('info', $msg);
    }

    public function revokeStaffDevice(Event $event, EventStaff $staff, StaffDevice $device)
    {
        $this->resolveOwnEvent($event);
        abort_unless($staff->event_id === $event->id && $device->event_staff_id === $staff->id, 404);

        $device->update(['status' => 'revoked']);

        return back()->with('info', "Device {$device->device_name} has been disconnected and revoked.");
    }

    public function updateScannerLimit(Request $request, Event $event)
    {
        $this->resolveOwnEvent($event);

        $data = $request->validate([
            'scanner_limit' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $event->update(['scanner_limit' => $data['scanner_limit']]);

        return back()->with('success', "Scanner staff limit updated to {$data['scanner_limit']}.");
    }

    public function reverseCheckIn(Request $request, Event $event, Ticket $ticket, CheckInService $checkInService)
    {
        $this->resolveOwnEvent($event);
        abort_unless($ticket->event_id === $event->id, 404);

        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $result = $checkInService->reverseCheckIn(
            ticket: $ticket,
            reason: $request->input('reason'),
            reversedBy: auth()->user(),
            ipAddress: $request->ip()
        );

        if ($result['ok']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }
}
