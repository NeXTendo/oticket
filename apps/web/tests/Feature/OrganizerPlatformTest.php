<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organizer;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrganizerPlatformTest extends TestCase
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
            'starts_at' => now()->addDays(10),
            'status' => 'published',
        ], $overrides));
    }

    private function createTicketType(Event $event, array $overrides = []): TicketType
    {
        return TicketType::create(array_merge([
            'event_id' => $event->id,
            'name' => 'General Admission',
            'price' => 150,
            'quantity_total' => 100,
            'quantity_sold' => 0,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ], $overrides));
    }

    private function createTicket(Event $event, TicketType $ticketType, User $user, array $overrides = []): Ticket
    {
        $order = Order::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'subtotal' => $ticketType->price,
            'total' => $ticketType->price,
            'status' => 'paid',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => $ticketType->price,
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

    public function test_guest_is_redirected_from_organizer_dashboard(): void
    {
        $response = $this->get(route('organizer.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_organizer_can_view_dashboard(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();

        $response = $this->actingAs($user)->get(route('organizer.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Apex Events Lusaka');
    }

    public function test_organizer_can_view_events_list(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();

        $this->createEvent($organizer, [
            'name' => 'Lusaka Summer Fest',
        ]);

        $response = $this->actingAs($user)->get(route('organizer.events.index'));
        $response->assertStatus(200);
        $response->assertSee('Lusaka Summer Fest');
    }

    public function test_organizer_viewing_own_public_event_url_redirects_to_management_overview(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();

        $event = $this->createEvent($organizer, [
            'slug' => 'lusaka-summer-fest',
            'status' => 'published',
        ]);

        // Regular visit redirects to organizer.events.show
        $response = $this->actingAs($user)->get(route('events.show', $event->slug));
        $response->assertRedirect(route('organizer.events.show', $event));

        // Visit with ?preview=1 stays on public page with preview banner
        $previewResponse = $this->actingAs($user)->get(route('events.show', ['event' => $event->slug, 'preview' => 1]));
        $previewResponse->assertStatus(200);
        $previewResponse->assertSee('Organizer Preview Mode');
    }

    public function test_organizer_can_view_event_management_tabs(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();

        $event = $this->createEvent($organizer, [
            'name' => 'Lusaka Food Carnival',
        ]);

        // Overview
        $resShow = $this->actingAs($user)->get(route('organizer.events.show', $event));
        $resShow->assertStatus(200);

        // Orders
        $resOrders = $this->actingAs($user)->get(route('organizer.events.orders', $event));
        $resOrders->assertStatus(200);

        // Attendees
        $resAttendees = $this->actingAs($user)->get(route('organizer.events.attendees', $event));
        $resAttendees->assertStatus(200);

        // Checkin Station
        $resCheckin = $this->actingAs($user)->get(route('organizer.events.checkin', $event));
        $resCheckin->assertStatus(200);
    }

    public function test_organizer_can_checkin_attendee_via_ticket_code(): void
    {
        [$user, $organizer] = $this->createOrganizerUser();

        $event = $this->createEvent($organizer);
        $ticketType = $this->createTicketType($event, ['price' => 150]);
        $attendeeUser = User::factory()->create(['name' => 'Chanda Mwewa']);

        $ticket = $this->createTicket($event, $ticketType, $attendeeUser, [
            'ticket_code' => 'TESTCODE99',
            'status' => 'valid',
        ]);

        $response = $this->actingAs($user)->post(route('organizer.events.checkin.scan', $event), [
            'ticket_code' => 'TESTCODE99',
        ]);

        $response->assertSessionHas('scan_success');
        $this->assertEquals('used', $ticket->fresh()->status);
    }

    public function test_organizer_cannot_access_another_organizers_event(): void
    {
        [$user1, $org1] = $this->createOrganizerUser();

        $user2 = User::factory()->create();
        $org2 = Organizer::create([
            'user_id' => $user2->id,
            'name' => 'Other Organizer',
            'slug' => 'other-organizer',
            'contact_email' => 'other@example.com',
            'status' => 'active',
        ]);

        $event2 = $this->createEvent($org2);

        $response = $this->actingAs($user1)->get(route('organizer.events.show', $event2));
        $response->assertStatus(403);
    }
}
