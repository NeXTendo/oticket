<?php

namespace Tests\Feature;

use App\Models\CheckIn;
use App\Models\Event;
use App\Models\EventStaff;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organizer;
use App\Models\StaffDevice;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class EventStaffScannerTest extends TestCase
{
    use RefreshDatabase;

    private function createOrganizerUser(): array
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'name' => 'Apex Events Lusaka',
            'slug' => 'apex-events-lusaka',
            'contact_email' => 'apex@example.com',
            'phone' => '+260971234567',
            'status' => 'active',
        ]);

        return [$user, $organizer];
    }

    private function createEvent(Organizer $organizer, array $overrides = []): Event
    {
        return Event::create(array_merge([
            'organizer_id' => $organizer->id,
            'name' => 'Lusaka Summer Fest',
            'slug' => 'lusaka-summer-fest-'.strtolower(Str::random(5)),
            'description' => 'Annual Lusaka festival with music and food.',
            'category' => 'music',
            'venue_name' => 'Showgrounds, Lusaka',
            'starts_at' => now()->addDays(2),
            'scanner_limit' => 5,
            'status' => 'published',
        ], $overrides));
    }

    private function createStaff(Event $event, array $overrides = []): EventStaff
    {
        return EventStaff::create(array_merge([
            'event_id' => $event->id,
            'organizer_id' => $event->organizer_id,
            'staff_code' => 'SCN-'.strtoupper(Str::random(6)),
            'name' => 'Gate Agent',
            'access_pin' => Hash::make('1234'),
            'role' => 'scanner',
            'zone' => 'All',
            'status' => 'active',
            'max_active_devices' => 1,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addDays(2),
        ], $overrides));
    }

    private function createTicket(Event $event, array $overrides = []): Ticket
    {
        $user = User::factory()->create();
        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name' => 'VIP Admission',
            'price' => 350,
            'quantity_total' => 100,
            'quantity_sold' => 1,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'subtotal' => 350,
            'total' => 350,
            'status' => 'paid',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => 350,
        ]);

        return Ticket::create(array_merge([
            'event_id' => $event->id,
            'ticket_type_id' => $ticketType->id,
            'order_item_id' => $orderItem->id,
            'user_id' => $user->id,
            'ticket_code' => 'TC-'.strtoupper(Str::random(6)),
            'status' => 'valid',
        ], $overrides));
    }

    public function test_organizer_can_view_event_staff_management_page(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $response = $this->actingAs($user)->get(route('organizer.events.staff', $event));

        $response->assertStatus(200);
        $response->assertSee('Staff &amp; Scanner Access', false);
        $response->assertSee('Add Scanner Staff');
    }

    public function test_organizer_can_create_staff_credential_within_limit(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer, ['scanner_limit' => 3]);

        $response = $this->actingAs($user)->post(route('organizer.events.staff.store', $event), [
            'name' => 'Gate 1 Scanner John',
            'role' => 'scanner',
            'access_pin' => '1234',
            'zone' => 'Main Gate',
        ]);

        $response->assertSessionHas('staff_created');
        $this->assertDatabaseHas('event_staff', [
            'event_id' => $event->id,
            'name' => 'Gate 1 Scanner John',
            'role' => 'scanner',
            'zone' => 'Main Gate',
            'status' => 'active',
        ]);
    }

    public function test_organizer_cannot_exceed_scanner_limit(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer, ['scanner_limit' => 1]);

        $this->createStaff($event, [
            'name' => 'Existing Scanner',
            'staff_code' => 'SCN-111111',
        ]);

        $response = $this->actingAs($user)->post(route('organizer.events.staff.store', $event), [
            'name' => 'Another Scanner',
            'role' => 'scanner',
            'access_pin' => '1234',
            'zone' => 'All',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(1, $event->staff()->count());
    }

    public function test_organizer_can_update_event_scanner_limit(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer, ['scanner_limit' => 5]);

        $response = $this->actingAs($user)->post(route('organizer.events.staff.limit', $event), [
            'scanner_limit' => 12,
        ]);

        $response->assertRedirect();
        $this->assertEquals(12, $event->fresh()->scanner_limit);
    }

    public function test_organizer_can_toggle_staff_status(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $staff = $this->createStaff($event, [
            'name' => 'Gate Staff',
            'staff_code' => 'SCN-TOGGLE',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post(route('organizer.events.staff.toggle', [$event, $staff]));
        $response->assertRedirect();
        $this->assertEquals('revoked', $staff->fresh()->status);

        // Toggle back to active
        $this->actingAs($user)->post(route('organizer.events.staff.toggle', [$event, $staff]));
        $this->assertEquals('active', $staff->fresh()->status);
    }

    public function test_staff_can_login_with_valid_credentials_and_bind_device(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $staff = $this->createStaff($event, [
            'name' => 'Alice Scanner',
            'staff_code' => 'SCN-ALICE1',
            'access_pin' => Hash::make('4321'),
        ]);

        $response = $this->post(route('scanner.login.submit'), [
            'staff_code' => 'scn-alice1', // Case-insensitive
            'access_pin' => '4321',
        ]);

        $response->assertRedirect(route('scanner.terminal'));
        $this->assertEquals($staff->id, session('scanner_staff_id'));

        $this->assertDatabaseHas('staff_devices', [
            'event_staff_id' => $staff->id,
            'status' => 'active',
        ]);
    }

    public function test_staff_cannot_login_with_incorrect_pin_or_deactivated_account(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $staff = $this->createStaff($event, [
            'name' => 'Alice Scanner',
            'staff_code' => 'SCN-ALICE2',
            'access_pin' => Hash::make('4321'),
            'status' => 'revoked',
        ]);

        // Revoked account
        $response = $this->post(route('scanner.login.submit'), [
            'staff_code' => 'SCN-ALICE2',
            'access_pin' => '4321',
        ]);
        $response->assertSessionHasErrors('staff_code');

        // Wrong pin on active account
        $staff->update(['status' => 'active']);
        $wrongPinResponse = $this->post(route('scanner.login.submit'), [
            'staff_code' => 'SCN-ALICE2',
            'access_pin' => '9999',
        ]);
        $wrongPinResponse->assertSessionHasErrors('pin');
    }

    public function test_staff_cannot_login_outside_validity_window(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $this->createStaff($event, [
            'name' => 'Expired Staff',
            'staff_code' => 'SCN-EXPIRED',
            'valid_from' => now()->subDays(5),
            'valid_until' => now()->subHour(),
        ]);

        $response = $this->post(route('scanner.login.submit'), [
            'staff_code' => 'SCN-EXPIRED',
            'access_pin' => '1234',
        ]);

        $response->assertSessionHasErrors('staff_code');
    }

    public function test_scanner_staff_cannot_access_organizer_dashboard(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $staff = $this->createStaff($event, [
            'name' => 'Field Scanner',
            'staff_code' => 'SCN-FIELD1',
        ]);

        // Scanner staff session without auth()->user()
        $response = $this->withSession(['scanner_staff_id' => $staff->id])
            ->get(route('organizer.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_scanner_terminal_scans_ticket_successfully_and_records_audit_ledger(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $ticket = $this->createTicket($event);

        $staff = $this->createStaff($event, [
            'name' => 'Gate Agent Bob',
            'staff_code' => 'SCN-BOB01',
            'zone' => 'Main Gate',
        ]);

        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Handheld Scanner',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        $response = $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), [
            'ticket_code' => $ticket->ticket_code,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'ok' => true,
            'status' => 'success',
        ]);

        // Ticket marked as used
        $ticket->refresh();
        $this->assertEquals('used', $ticket->status);
        $this->assertNotNull($ticket->checked_in_at);
        $this->assertEquals('Gate Agent Bob', $ticket->checked_in_by);

        // Audit ledger entry exists
        $this->assertDatabaseHas('check_ins', [
            'ticket_id' => $ticket->id,
            'event_id' => $event->id,
            'event_staff_id' => $staff->id,
            'result' => 'success',
            'scanned_by_name' => 'Gate Agent Bob',
        ]);
    }

    public function test_atomic_double_scan_rejection_and_ledger_recording(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $ticket = $this->createTicket($event);

        $staff = $this->createStaff($event, [
            'name' => 'Scanner One',
            'staff_code' => 'SCN-ONE01',
            'zone' => 'Gate A',
        ]);

        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Scanner Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        // First scan succeeds
        $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => $ticket->ticket_code])
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);
        $this->assertSame('used', $ticket->fresh()->status);
        $this->assertSame('used', $ticket->fresh()->status);

        // Second scan with same ticket code is rejected as ALREADY_CHECKED_IN
        $response2 = $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => $ticket->ticket_code]);

        $response2->assertStatus(422);
        $response2->assertJson([
            'status' => 'already_checked_in',
        ]);

        // Audit ledger must record BOTH attempts: 1 success and 1 already_checked_in
        $this->assertEquals(2, CheckIn::where('ticket_id', $ticket->id)->count());
        $this->assertEquals(1, CheckIn::where('ticket_id', $ticket->id)->where('result', 'success')->count());
        $this->assertEquals(1, CheckIn::where('ticket_id', $ticket->id)->where('result', 'success')->count());
        $this->assertDatabaseHas('check_ins', [
            'ticket_id' => $ticket->id,
            'result' => 'rejected',
            'result_reason' => 'already_checked_in',
        ]);
    }

    public function test_scan_rejection_for_nonexistent_or_wrong_event(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event1 = $this->createEvent($organizer);
        $event2 = $this->createEvent($organizer, ['name' => 'Different Event']);

        $ticketWrongEvent = $this->createTicket($event2);

        $staff = $this->createStaff($event1, [
            'name' => 'Gate 1 Scanner',
            'staff_code' => 'SCN-GATE1',
        ]);

        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Scanner Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        // Non-existent ticket
        $resNotFound = $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => 'NON-EXISTENT-CODE']);

        $resNotFound->assertStatus(404);
        $resNotFound->assertJson(['status' => 'not_found']);

        // Check audit ledger recorded the not_found attempt
        $this->assertDatabaseHas('check_ins', [
            'ticket_code_scanned' => 'NON-EXISTENT-CODE',
            'result' => 'rejected',
            'result_reason' => 'not_found',
        ]);

        // Wrong event ticket
        $resWrongEvent = $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => $ticketWrongEvent->ticket_code]);

        $resWrongEvent->assertStatus(422);
        $resWrongEvent->assertJson(['status' => 'wrong_event']);

        // Check audit ledger recorded the wrong_event attempt
        $this->assertDatabaseHas('check_ins', [
            'ticket_id' => $ticketWrongEvent->id,
            'result' => 'rejected',
            'result_reason' => 'wrong_event',
        ]);
    }

    public function test_supervisor_or_organizer_can_reverse_check_in_with_reason(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $ticket = $this->createTicket($event);

        $supervisor = $this->createStaff($event, [
            'name' => 'Supervisor Sam',
            'staff_code' => 'SCN-SUP01',
            'role' => 'supervisor',
        ]);

        $device = StaffDevice::create([
            'event_staff_id' => $supervisor->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Supervisor Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        // Perform valid check-in
        $this->withSession([
            'scanner_staff_id' => $supervisor->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => $ticket->ticket_code]);

        $ticket->refresh();
        $this->assertEquals('used', $ticket->status);

        // Supervisor reverses check-in via scanner terminal API
        $response = $this->withSession([
            'scanner_staff_id' => $supervisor->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.reverse'), [
            'ticket_code' => $ticket->ticket_code,
            'reason' => 'Guest stepped outside momentarily with supervisor approval',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);

        $ticket->refresh();
        $this->assertEquals('valid', $ticket->status);
        $this->assertNull($ticket->checked_in_at);

        // Regular scanner CANNOT reverse check-in
        $regularScanner = $this->createStaff($event, [
            'name' => 'Regular Scanner',
            'staff_code' => 'SCN-REG01',
            'role' => 'scanner',
        ]);

        $regularDevice = StaffDevice::create([
            'event_staff_id' => $regularScanner->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Scanner Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        // Re-check in
        $this->withSession([
            'scanner_staff_id' => $supervisor->id,
            'scanner_device_id' => $device->id,
        ])->postJson(route('scanner.scan'), ['ticket_code' => $ticket->ticket_code]);

        $forbiddenResponse = $this->withSession([
            'scanner_staff_id' => $regularScanner->id,
            'scanner_device_id' => $regularDevice->id,
        ])->postJson(route('scanner.reverse'), [
            'ticket_code' => $ticket->ticket_code,
            'reason' => 'Trying to reverse as regular scanner',
        ]);

        $forbiddenResponse->assertStatus(403);
    }

    public function test_organizer_can_revoke_staff_device(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);

        $staff = $this->createStaff($event, [
            'name' => 'Gate Agent',
            'staff_code' => 'SCN-GATE02',
        ]);

        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Lost Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('organizer.events.staff.device.revoke', [$event, $staff, $device]));

        $response->assertRedirect();
        $this->assertEquals('revoked', $device->fresh()->status);
    }

    public function test_ticket_generates_valid_qr_code_data_uri(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $ticket = $this->createTicket($event, ['user_id' => $user->id]);

        $qrDataUri = $ticket->qrCodeDataUri();

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $qrDataUri);
        $this->assertStringContainsString('<svg', $ticket->qrCodeSvgData());
        $this->assertStringContainsString('<svg', $ticket->qrCodeSvgData());
    }

    public function test_my_tickets_page_renders_qr_code_and_gate_modal(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $ticket = $this->createTicket($event, ['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('my-tickets'));

        $response->assertStatus(200);
        $response->assertSee($ticket->ticket_code);
        $response->assertSee('Present at Gate');
        $response->assertSee('Gate Admission QR Code');
    }

    public function test_scanner_terminal_ping_endpoint_syncs_session_and_attendance_metrics(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();
        $event = $this->createEvent($organizer);
        $staff = $this->createStaff($event);
        $device = StaffDevice::create([
            'event_staff_id' => $staff->id,
            'device_uuid' => (string) Str::uuid(),
            'device_name' => 'Gate Handset',
            'status' => 'active',
            'last_active_at' => now(),
        ]);

        $response = $this->withSession([
            'scanner_staff_id' => $staff->id,
            'scanner_device_id' => $device->id,
        ])->getJson(route('scanner.ping'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'active',
            'csrf_token',
            'checked_in_count',
            'total_tickets',
            'my_scans',
        ]);
        $this->assertTrue($response->json('active'));
    }
}
