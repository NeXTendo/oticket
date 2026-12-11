<?php

namespace Tests\Feature;

use App\Livewire\Checkout;
use App\Livewire\TicketSelector;
use App\Mail\TicketOrderConfirmation;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organizer;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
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
            'commission_rate' => 2.50,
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
            'buyer_name' => 'Francis Mutale',
            'buyer_email' => $attendee->email,
            'buyer_phone' => '260977123456',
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
            'commission_rate' => 2.50,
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

        Mail::fake();

        Livewire::actingAs($attendee)
            ->test(Checkout::class, ['order' => $order])
            ->set('buyerName', 'Francis Mutale')
            ->set('buyerEmail', $attendee->email)
            ->set('phoneNumber', '260977123456')
            ->call('simulatePaymentSuccess')
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertCount(1, $order->tickets);
        Mail::assertSent(TicketOrderConfirmation::class);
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
            'commission_rate' => 2.50,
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

    public function test_guest_can_proceed_to_checkout_without_an_account(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-guest',
            'contact_email' => 'guest@eventco.com',
            'status' => 'active',
            'commission_rate' => 2.50,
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
            ->assertRedirect(route('checkout', Order::query()->value('order_number')));

        $order = Order::query()->firstOrFail();
        $this->get(route('checkout', $order->order_number))
            ->assertOk()
            ->assertSee('No account needed')
            ->assertDontSee('Bookings');

        $this->assertDatabaseHas('orders', [
            'event_id' => $event->id,
            'user_id' => null,
            'status' => 'pending_payment',
        ]);
    }

    public function test_ticket_sales_stay_disabled_until_a_commission_rate_is_configured(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'New Seller',
            'slug' => 'new-seller-no-rate',
            'contact_email' => 'new-seller@example.com',
            'status' => 'active',
            'commission_rate' => null,
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'New Seller Event',
            'slug' => 'new-seller-event',
            'description' => 'A new event',
            'category' => 'music',
            'venue_name' => 'Lusaka',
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

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Tickets are not on sale yet')
            ->assertDontSee('Your paper pass');

        Livewire::test(TicketSelector::class, ['event' => $event])
            ->call('proceedToCheckout', [$ticketType->id => 1])
            ->assertSet('errorMessage', 'Ticket sales are not enabled for this organizer yet.');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_cannot_open_an_order_from_another_session(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-private-checkout',
            'contact_email' => 'private@eventco.com',
            'status' => 'active',
            'commission_rate' => 2.50,
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Private Checkout Event',
            'slug' => 'private-checkout-event',
            'description' => 'Live concert',
            'category' => 'music',
            'venue_name' => 'Lusaka Stadium',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $order = Order::create([
            'event_id' => $event->id,
            'order_number' => 'ORD-PRIVATE1',
            'status' => 'pending_payment',
            'reserved_until' => now()->addMinutes(10),
        ]);

        $this->get(route('checkout', $order->order_number))->assertForbidden();
    }

    public function test_guest_checkout_saves_buyer_details_and_emails_ticket_access(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $organizerUser->id,
            'name' => 'Event Co',
            'slug' => 'event-co-guest-payment',
            'contact_email' => 'guest-payment@eventco.com',
            'status' => 'active',
            'commission_rate' => 2.50,
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Guest Purchase Event',
            'slug' => 'guest-purchase-event',
            'description' => 'Live concert',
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

        $order = Order::create([
            'event_id' => $event->id,
            'order_number' => 'ORD-GUESTBUY',
            'subtotal' => 300,
            'total' => 300,
            'status' => 'pending_payment',
            'reserved_until' => now()->addMinutes(10),
            'hold_reference' => Str::uuid()->toString(),
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 3,
            'unit_price' => 100,
        ]);

        Mail::fake();

        $this->withSession(['checkout_order_ids' => [$order->id]]);

        Livewire::test(Checkout::class, ['order' => $order])
            ->set('buyerName', 'Chanda Mwewa')
            ->set('buyerEmail', 'chanda@example.com')
            ->set('phoneNumber', '260977123456')
            ->set("attendeeNames.{$orderItem->id}.0", 'Nadia <script>alert(1)</script>')
            ->set("attendeeNames.{$orderItem->id}.1", 'Mumba Chanda')
            ->call('simulatePaymentSuccess')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'buyer_name' => 'Chanda Mwewa',
            'buyer_email' => 'chanda@example.com',
            'buyer_phone' => '260977123456',
            'user_id' => null,
            'status' => 'paid',
        ]);
        $tickets = $order->tickets()->orderBy('tickets.id')->get();
        $this->assertCount(3, $tickets);
        $this->assertSame([
            'Nadia <script>alert(1)</script>',
            'Mumba Chanda',
            'Chanda Mwewa',
        ], $tickets->pluck('holder_name')->all());

        foreach ($tickets as $ticket) {
            $this->assertDatabaseHas('tickets', [
                'id' => $ticket->id,
                'user_id' => null,
            ]);
        }

        Mail::assertSent(TicketOrderConfirmation::class, 1);
        $ticketCodes = $tickets->pluck('ticket_code')->all();
        Mail::assertSent(TicketOrderConfirmation::class, function (TicketOrderConfirmation $mail) use ($ticketCodes): bool {
            if (! $mail->hasTo('chanda@example.com')) {
                return false;
            }

            $mail->assertSeeInHtml('Nadia <script>alert(1)</script>');
            $mail->assertDontSeeInHtml('<script>alert(1)</script>', false);
            $mail->assertSeeInHtml('<img', false);
            $mail->assertSeeInHtml('data:image/svg+xml;base64,', false);

            foreach ($ticketCodes as $ticketCode) {
                $mail->assertSeeInHtml($ticketCode);
                $mail->assertSeeInText($ticketCode);
            }

            $this->assertSame(3, substr_count($mail->render(), '<img'));

            return true;
        });

        $confirmationUrl = URL::temporarySignedRoute(
            'orders.confirmation',
            now()->addMinutes(10),
            ['order' => $order->order_number],
        );

        $this->get($confirmationUrl)
            ->assertOk()
            ->assertSee('Your tickets are in your inbox.')
            ->assertSee('3 tickets')
            ->assertDontSee($tickets->first()->ticket_code);
    }
}
