<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Event;
use App\Models\EventStaff;
use App\Models\StaffDevice;
use App\Models\Ticket;
use App\Services\CheckInService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ScannerController extends Controller
{
    protected function getActiveStaffSession(Request $request): ?array
    {
        $staffId = $request->session()->get('scanner_staff_id');
        $deviceId = $request->session()->get('scanner_device_id');

        if (! $staffId || ! $deviceId) {
            return null;
        }

        $staff = EventStaff::with('event')->find($staffId);
        $device = StaffDevice::find($deviceId);

        if (! $staff || ! $device) {
            return null;
        }

        if ($staff->status !== 'active') {
            return null;
        }

        if ($device->status !== 'active') {
            return null;
        }

        if (! $staff->isValidNow()) {
            return null;
        }

        return ['staff' => $staff, 'device' => $device];
    }

    public function loginForm(Request $request)
    {
        if ($this->getActiveStaffSession($request)) {
            return redirect()->route('scanner.terminal');
        }

        $events = Event::published()->upcoming()->orderBy('starts_at')->get();

        return view('scanner.login', compact('events'));
    }

    public function login(Request $request)
    {
        $request->merge([
            'access_pin' => $request->input('access_pin') ?? $request->input('pin'),
        ]);

        $data = $request->validate([
            'staff_code' => ['required', 'string'],
            'access_pin' => ['required', 'string'],
        ]);

        $code = trim(strtoupper($data['staff_code']));

        /** @var EventStaff|null $staff */
        $staff = EventStaff::where('staff_code', $code)
            ->with(['event', 'organizer'])
            ->first();

        if (! $staff) {
            return back()->withErrors([
                'staff_code' => 'Invalid staff code. Please check with the event organizer.',
            ])->withInput();
        }

        if ($staff->status === 'revoked') {
            return back()->withErrors([
                'staff_code' => 'This staff account has been revoked by the event organizer.',
            ]);
        }

        if (! Hash::check($data['access_pin'], $staff->access_pin)) {
            return back()->withErrors([
                'pin' => 'Incorrect security PIN. Please try again.',
                'access_pin' => 'Incorrect security PIN. Please try again.',
            ])->withInput();
        }

        $now = now();
        if ($now->lt($staff->valid_from)) {
            $formattedStart = $staff->valid_from->format('d M Y, H:i');

            return back()->withErrors([
                'staff_code' => "Scanner access for this event has not opened yet. Starts at {$formattedStart} CAT.",
            ]);
        }

        if ($now->gt($staff->valid_until)) {
            $formattedEnd = $staff->valid_until->format('d M Y, H:i');

            return back()->withErrors([
                'staff_code' => "Scanner access for this event expired on {$formattedEnd} CAT.",
            ]);
        }

        // Parse human-readable device name from User-Agent
        $userAgent = $request->header('User-Agent', '');
        $deviceName = 'Handheld Scanner';
        if (str_contains($userAgent, 'iPhone')) {
            $deviceName = 'Apple iPhone';
        } elseif (str_contains($userAgent, 'iPad')) {
            $deviceName = 'Apple iPad';
        } elseif (str_contains($userAgent, 'Android')) {
            $deviceName = 'Android Device';
        } elseif (str_contains($userAgent, 'Windows')) {
            $deviceName = 'Windows PC';
        } elseif (str_contains($userAgent, 'Macintosh')) {
            $deviceName = 'Macintosh';
        }

        // Enforce max active devices policy (default 1)
        // If already at or above limit, automatically supersede older device sessions
        $activeDevices = $staff->activeDevices()->get();
        if ($activeDevices->count() >= $staff->max_active_devices) {
            $staff->activeDevices()->update(['status' => 'revoked']);
        }

        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => $deviceName,
            'ip_address' => $request->ip(),
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        $request->session()->put('scanner_staff_id', $staff->id);
        $request->session()->put('scanner_device_id', $device->id);

        return redirect()->route('scanner.terminal');
    }

    public function terminal(Request $request)
    {
        $session = $this->getActiveStaffSession($request);

        if (! $session) {
            $request->session()->forget(['scanner_staff_id', 'scanner_device_id']);

            return redirect()->route('scanner.login')->with('info', 'Please sign in with your staff code.');
        }

        /** @var EventStaff $staff */
        $staff = $session['staff'];
        /** @var StaffDevice $device */
        $device = $session['device'];

        $event = $staff->event;
        $totalTickets = Ticket::where('event_id', $event->id)->count();
        $checkedInCount = Ticket::where('event_id', $event->id)->where('status', 'used')->count();

        // Recent scans on this device
        $recentScans = CheckIn::where('staff_device_id', $device->id)
            ->with('ticket.ticketType')
            ->latest('scanned_at')
            ->take(10)
            ->get();

        return view('scanner.terminal', compact('staff', 'device', 'event', 'totalTickets', 'checkedInCount', 'recentScans'));
    }

    public function scan(Request $request, CheckInService $checkInService)
    {
        $session = $this->getActiveStaffSession($request);

        if (! $session) {
            return response()->json([
                'ok' => false,
                'status' => 'session_expired',
                'message' => 'Scanner session has expired or was revoked. Please log in again.',
            ], 401);
        }

        $request->validate([
            'ticket_code' => ['required', 'string'],
        ]);

        /** @var EventStaff $staff */
        $staff = $session['staff'];
        /** @var StaffDevice $device */
        $device = $session['device'];

        $result = $checkInService->scan(
            ticketCode: $request->input('ticket_code'),
            event: $staff->event,
            staff: $staff,
            device: $device,
            gate: $staff->zone,
            ipAddress: $request->ip()
        );

        if ($request->wantsJson()) {
            $status = $result['status'] ?? ($result['ok'] ? 'success' : 'rejected');
            $statusCode = match ($status) {
                'success' => 200,
                'not_found' => 404,
                'already_checked_in', 'wrong_event', 'wrong_zone', 'void' => 422,
                default => $result['ok'] ? 200 : 422,
            };

            return response()->json($result, $statusCode);
        }

        if ($result['ok']) {
            return back()->with('scan_result', $result);
        }

        return back()->with('scan_result', $result);
    }

    public function ping(Request $request)
    {
        $session = $this->getActiveStaffSession($request);

        if (! $session) {
            return response()->json(['active' => false], 401);
        }

        /** @var EventStaff $staff */
        $staff = $session['staff'];
        /** @var StaffDevice $device */
        $device = $session['device'];

        $device->update(['last_active_at' => now()]);
        $staff->update(['last_active_at' => now()]);

        return response()->json([
            'active' => true,
            'csrf_token' => csrf_token(),
            'checked_in_count' => Ticket::where('event_id', $staff->event_id)->where('status', 'used')->count(),
            'total_tickets' => Ticket::where('event_id', $staff->event_id)->count(),
            'my_scans' => $staff->scans_count,
        ]);
    }

    public function reverse(Request $request, ?Ticket $ticket = null, ?CheckInService $checkInService = null)
    {
        $checkInService = $checkInService ?? app(CheckInService::class);
        $session = $this->getActiveStaffSession($request);

        if (! $session) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Session expired.'], 401);
            }

            return back()->with('error', 'Session expired.');
        }

        /** @var EventStaff $staff */
        $staff = $session['staff'];

        if (! $staff->isSupervisor()) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Only supervisors or event managers can reverse check-ins.'], 403);
            }

            abort(403, 'Only supervisors or event managers can reverse check-ins.');
        }

        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        if (! $ticket || ! $ticket->exists) {
            $code = $request->input('ticket_code');
            if ($code) {
                $ticket = Ticket::where('ticket_code', trim(strtoupper($code)))->first();
            }
        }

        if (! $ticket) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Ticket not found.'], 404);
            }

            return back()->with('error', 'Ticket not found.');
        }

        $result = $checkInService->reverseCheckIn(
            ticket: $ticket,
            reason: $request->input('reason'),
            reversedBy: $staff,
            ipAddress: $request->ip()
        );

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        return back()->with('info', $result['message']);
    }

    public function logout(Request $request)
    {
        $deviceId = $request->session()->get('scanner_device_id');
        if ($deviceId) {
            StaffDevice::where('id', $deviceId)->update(['status' => 'revoked']);
        }

        $request->session()->forget(['scanner_staff_id', 'scanner_device_id']);

        return redirect()->route('scanner.login')->with('info', 'Scanner signed out successfully.');
    }
}
