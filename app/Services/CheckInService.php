<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\Event;
use App\Models\EventStaff;
use App\Models\StaffDevice;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckInService
{
    /**
     * Atomically process a ticket scan attempt.
     *
     * Result shape:
     *  [
     *    'ok' => bool,
     *    'status' => 'success' | 'already_checked_in' | 'not_found' | 'wrong_event' | 'wrong_zone' | 'void',
     *    'message' => string,
     *    'ticket' => ?Ticket,
     *    'check_in' => ?CheckIn,
     *    'previous_checkin' => ?CheckIn,
     *  ]
     */
    public function scan(
        string $ticketCode,
        ?Event $event = null,
        ?EventStaff $staff = null,
        ?StaffDevice $device = null,
        ?User $scannedBy = null,
        ?string $gate = null,
        ?string $ipAddress = null
    ): array {
        $cleanCode = trim(strtoupper($ticketCode));
        // Remove optional "OTK:" prefix if scanned from QR code
        if (str_starts_with($cleanCode, 'OTK:')) {
            $cleanCode = substr($cleanCode, 4);
        }

        // If a full URL or string containing TKT- or OTK- was scanned, extract it
        if (preg_match('/(TKT-[A-Z0-9]+)/', $cleanCode, $matches)) {
            $cleanCode = $matches[1];
        } elseif (preg_match('/(OTK-[A-Z0-9]+)/', $cleanCode, $matches)) {
            $cleanCode = $matches[1];
        }

        $effectiveGate = $gate ?? $staff?->zone ?? 'Main Entrance';
        $operatorName = $staff?->name ?? $scannedBy?->name ?? 'Scanner Operator';
        $eventId = $event?->id ?? $staff?->event_id;
        $organizerId = $event?->organizer_id ?? $staff?->organizer_id;

        return DB::transaction(function () use (
            $cleanCode,
            $staff,
            $device,
            $scannedBy,
            $effectiveGate,
            $operatorName,
            $eventId,
            $organizerId,
            $ipAddress
        ) {
            /** @var Ticket|null $ticket */
            $ticket = Ticket::where('ticket_code', $cleanCode)
                ->with(['user', 'event', 'ticketType'])
                ->lockForUpdate()
                ->first();

            // 1. Ticket not found
            if (! $ticket) {
                $log = CheckIn::create([
                    'ticket_id' => null,
                    'event_id' => $eventId,
                    'organizer_id' => $organizerId,
                    'scanned_by' => $scannedBy?->id,
                    'event_staff_id' => $staff?->id,
                    'staff_device_id' => $device?->id,
                    'ticket_code_scanned' => $cleanCode,
                    'result' => 'rejected',
                    'result_reason' => 'not_found',
                    'gate' => $effectiveGate,
                    'scanned_by_name' => $operatorName,
                    'ip_address' => $ipAddress,
                    'scanned_at' => now(),
                ]);

                return [
                    'ok' => false,
                    'status' => 'not_found',
                    'message' => "Ticket code \"{$cleanCode}\" was not found in the system.",
                    'ticket' => null,
                    'check_in' => $log,
                ];
            }

            // Bind resolved event/organizer if not previously set
            $resolvedEventId = $eventId ?? $ticket->event_id;
            $resolvedOrganizerId = $organizerId ?? $ticket->event?->organizer_id;

            // 2. Ticket belongs to a different event
            if ($eventId && $ticket->event_id !== $eventId) {
                $log = CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'event_id' => $resolvedEventId,
                    'organizer_id' => $resolvedOrganizerId,
                    'scanned_by' => $scannedBy?->id,
                    'event_staff_id' => $staff?->id,
                    'staff_device_id' => $device?->id,
                    'ticket_code_scanned' => $cleanCode,
                    'result' => 'rejected',
                    'result_reason' => 'wrong_event',
                    'gate' => $effectiveGate,
                    'scanned_by_name' => $operatorName,
                    'ip_address' => $ipAddress,
                    'scanned_at' => now(),
                ]);

                return [
                    'ok' => false,
                    'status' => 'wrong_event',
                    'message' => "This ticket belongs to a different event ({$ticket->event->name}).",
                    'ticket' => $ticket,
                    'check_in' => $log,
                ];
            }

            // 3. Ticket is already used (double-scan protection)
            if ($ticket->status === 'used') {
                $previousCheckin = CheckIn::where('ticket_id', $ticket->id)
                    ->where('result', 'success')
                    ->latest('scanned_at')
                    ->first();

                $log = CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'event_id' => $resolvedEventId,
                    'organizer_id' => $resolvedOrganizerId,
                    'scanned_by' => $scannedBy?->id,
                    'event_staff_id' => $staff?->id,
                    'staff_device_id' => $device?->id,
                    'ticket_code_scanned' => $cleanCode,
                    'result' => 'rejected',
                    'result_reason' => 'already_checked_in',
                    'gate' => $effectiveGate,
                    'scanned_by_name' => $operatorName,
                    'ip_address' => $ipAddress,
                    'scanned_at' => now(),
                ]);

                $timeStr = $previousCheckin?->scanned_at?->format('H:i:s') ?? ($ticket->checked_in_at?->format('H:i:s') ?? 'earlier');
                $gateStr = $previousCheckin?->gate ?? 'Main Gate';
                $staffStr = $previousCheckin?->scanned_by_name ?? ($ticket->checked_in_by ?? 'Staff');

                return [
                    'ok' => false,
                    'status' => 'already_checked_in',
                    'message' => "Ticket #{$ticket->ticket_code} was ALREADY CHECKED IN at {$timeStr} at {$gateStr} by {$staffStr}.",
                    'ticket' => $ticket,
                    'check_in' => $log,
                    'previous_checkin' => $previousCheckin,
                ];
            }

            // 4. Ticket is cancelled or void
            if ($ticket->status !== 'valid') {
                $log = CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'event_id' => $resolvedEventId,
                    'organizer_id' => $resolvedOrganizerId,
                    'scanned_by' => $scannedBy?->id,
                    'event_staff_id' => $staff?->id,
                    'staff_device_id' => $device?->id,
                    'ticket_code_scanned' => $cleanCode,
                    'result' => 'rejected',
                    'result_reason' => 'void',
                    'gate' => $effectiveGate,
                    'scanned_by_name' => $operatorName,
                    'ip_address' => $ipAddress,
                    'scanned_at' => now(),
                ]);

                return [
                    'ok' => false,
                    'status' => 'void',
                    'message' => "Ticket status is \"{$ticket->status}\" — access denied.",
                    'ticket' => $ticket,
                    'check_in' => $log,
                ];
            }

            // 5. Zone compatibility check
            if ($staff && ! $staff->canAccessZone('All')) {
                // If staff has a specific zone, check if ticket allows it
                // By default, VIP passes can access VIP zone; GA cannot enter VIP zone
                if ($staff->zone === 'VIP Entrance' && ! str_contains(strtolower($ticket->ticketType->name ?? ''), 'vip')) {
                    $log = CheckIn::create([
                        'ticket_id' => $ticket->id,
                        'event_id' => $resolvedEventId,
                        'organizer_id' => $resolvedOrganizerId,
                        'scanned_by' => $scannedBy?->id,
                        'event_staff_id' => $staff?->id,
                        'staff_device_id' => $device?->id,
                        'ticket_code_scanned' => $cleanCode,
                        'result' => 'rejected',
                        'result_reason' => 'wrong_zone',
                        'gate' => $effectiveGate,
                        'scanned_by_name' => $operatorName,
                        'ip_address' => $ipAddress,
                        'scanned_at' => now(),
                    ]);

                    return [
                        'ok' => false,
                        'status' => 'wrong_zone',
                        'message' => "Ticket tier \"{$ticket->ticketType->name}\" is not valid for {$staff->zone}.",
                        'ticket' => $ticket,
                        'check_in' => $log,
                    ];
                }
            }

            // 6. ATOMIC SUCCESSFUL CHECK-IN
            $now = now();
            $ticket->update([
                'status' => 'used',
                'checked_in_at' => $now,
                'checked_in_by' => $operatorName,
            ]);

            $log = CheckIn::create([
                'ticket_id' => $ticket->id,
                'event_id' => $resolvedEventId,
                'organizer_id' => $resolvedOrganizerId,
                'scanned_by' => $scannedBy?->id,
                'event_staff_id' => $staff?->id,
                'staff_device_id' => $device?->id,
                'ticket_code_scanned' => $cleanCode,
                'result' => 'success',
                'result_reason' => null,
                'gate' => $effectiveGate,
                'scanned_by_name' => $operatorName,
                'ip_address' => $ipAddress,
                'scanned_at' => $now,
            ]);

            // Update staff and device metrics
            if ($staff) {
                $staff->increment('scans_count');
                $staff->update(['last_active_at' => $now]);
            }
            if ($device) {
                $device->update(['last_active_at' => $now]);
            }

            $attendeeName = $ticket->holder_name ?: ($ticket->user->name ?? 'Attendee');
            $tierName = $ticket->ticketType->name ?? 'Standard';

            return [
                'ok' => true,
                'status' => 'success',
                'message' => "Entry Granted: {$attendeeName} ({$tierName})",
                'ticket' => $ticket,
                'check_in' => $log,
            ];
        }, 3);
    }

    /**
     * Supervisor or Organizer reverses a mistakenly scanned ticket.
     */
    public function reverseCheckIn(
        Ticket $ticket,
        string $reason,
        $reversedBy = null,
        ?string $ipAddress = null
    ): array {
        return DB::transaction(function () use ($ticket, $reason, $reversedBy, $ipAddress) {
            $lockedTicket = Ticket::where('id', $ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTicket->status !== 'used') {
                return [
                    'ok' => false,
                    'message' => 'Ticket is not currently marked as checked in.',
                ];
            }

            $operatorName = ($reversedBy instanceof EventStaff) ? $reversedBy->name : ($reversedBy?->name ?? 'Supervisor');

            $lockedTicket->update([
                'status' => 'valid',
                'checked_in_at' => null,
                'checked_in_by' => null,
            ]);

            $log = CheckIn::create([
                'ticket_id' => $lockedTicket->id,
                'event_id' => $lockedTicket->event_id,
                'organizer_id' => $lockedTicket->event?->organizer_id,
                'scanned_by' => ($reversedBy instanceof User) ? $reversedBy->id : null,
                'event_staff_id' => ($reversedBy instanceof EventStaff) ? $reversedBy->id : null,
                'ticket_code_scanned' => $lockedTicket->ticket_code,
                'result' => 'reversed',
                'result_reason' => $reason,
                'gate' => 'Supervisor Override',
                'scanned_by_name' => $operatorName,
                'ip_address' => $ipAddress,
                'scanned_at' => now(),
            ]);

            return [
                'ok' => true,
                'message' => "Check-in reversed for ticket #{$lockedTicket->ticket_code}. Reason: {$reason}",
                'ticket' => $lockedTicket,
                'check_in' => $log,
            ];
        });
    }
}
