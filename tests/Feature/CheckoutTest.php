<?php

namespace Tests\Feature;

use App\Livewire\Checkout;
use App\Livewire\TicketSelector;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organizer;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_checkout_page(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co',
            'contact_email' => 'info@eventco.com',
            'status' => 'active',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Concert',
            'slug' => 'concert',
            'description' => 'Live concert',
            'category' => 'music',
            'venue_name' => 'Lusaka Stadium',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'price' => 300,
            'quantity_total' => 50,
            'quantity_sold' => 0,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);

        $attendee = User::factory()->create();

        $order = Order::create([
            'user_id' => $attendee->id,
            'event_id' => $event->id,
            'order_number' => 'ORD-Z4NJUXNL',
            'subtotal' => 300,
            'total' => 300,
            'status' => 'pending_payment',
            'reserved_until' => now()->addMinutes(10),
            'hold_reference' => Str::uuid()->toString(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => 300,
        ]);

        $response = $this->actingAs($attendee)->get(route('checkout', $order->order_number));

        $response->assertStatus(200);
        $response->assertSee('Checkout');
        $response->assertSee('Payment');
        $response->assertSee('ORD-Z4NJUXNL');
        $response->assertSee('Concert');
    }

    public function test_simulated_payment_success_generates_tickets(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-2',
            'contact_email' => 'info2@eventco.com',
            'status' => 'active',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Festival',
            'slug' => 'festival',
            'description' => 'Live festival',
            'category' => 'music',
            'venue_name' => 'Lusaka Stadium',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name' => 'Standard',
            'price' => 100,
            'quantity_total' => 50,
            'quantity_sold' => 0,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);

        $attendee = User::factory()->create(['name' => 'Francis Mutale']);

        $order = Order::create([
            'user_id' => $attendee->id,
            'event_id' => $event->id,
            'order_number' => 'ORD-SIMTEST1',
            'subtotal' => 100,
            'total' => 100,
            'status' => 'pending_payment',
            'reserved_until' => now()->addMinutes(10),
            'hold_reference' => Str::uuid()->toString(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => 100,
        ]);

        Livewire::actingAs($attendee)
            ->test(Checkout::class, ['order' => $order])
            ->call('simulatePaymentSuccess')
            ->assertRedirect(route('orders.confirmation', $order->order_number));

        $order->refresh();
        $this->assertEquals('paid', $order->status);
        $this->assertCount(1, $order->tickets);
    }

    public function test_ticket_selector_can_proceed_to_checkout(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-3',
            'contact_email' => 'info3@eventco.com',
            'status' => 'active',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Tech Summit',
            'slug' => 'tech-summit',
            'description' => 'Summit',
            'category' => 'tech',
            'venue_name' => 'Lusaka Hub',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name' => 'Standard Pass',
            'price' => 150,
            'quantity_total' => 50,
            'quantity_sold' => 0,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);

        $attendee = User::factory()->create();

        Livewire::actingAs($attendee)
            ->test(TicketSelector::class, ['event' => $event])
            ->call('proceedToCheckout', [$ticketType->id => 1])
            ->assertRedirect();
    }

    public function test_guest_is_redirected_to_login_when_proceeding_to_checkout(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-guest',
            'contact_email' => 'guest@eventco.com',
            'status' => 'active',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Tech Summit Guest',
            'slug' => 'tech-summit-guest',
            'description' => 'Summit',
            'category' => 'tech',
            'venue_name' => 'Lusaka Hub',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name' => 'Standard Pass',
            'price' => 150,
            'quantity_total' => 50,
            'quantity_sold' => 0,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);

        Livewire::test(TicketSelector::class, ['event' => $event])
            ->call('proceedToCheckout', [$ticketType->id => 1])
            ->assertRedirect(route('login', ['redirect' => route('events.show', $event->slug)]));
    }
}
