<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_returns_401_without_a_token(): void
    {
        $this->getJson('/api/v1/admin/dashboard')
            ->assertUnauthorized();
    }

    public function test_organizer_token_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create();
        $organizer = $this->createOrganizer($user);
        $token = $user->createToken('organizer-app', ['organizer'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_create_an_event_and_the_change_is_audited(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $token = $admin->createToken('admin-app', ['admin'])->plainTextToken;
        $organizer = $this->createOrganizer(User::factory()->create());

        $this->withToken($token)->postJson('/api/v1/admin/events', [
            'organizer_id' => $organizer->id,
            'name' => 'Admin API Festival',
            'category' => 'music',
            'venue_name' => 'Lusaka Arena',
            'starts_at' => '2027-01-10 18:00:00',
            'status' => 'draft',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Admin API Festival');

        $event = Event::query()->where('name', 'Admin API Festival')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'event.created',
            'subject_type' => Event::class,
            'subject_id' => (string) $event->id,
        ]);
    }

    public function test_admin_cannot_delete_an_event_with_orders(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $token = $admin->createToken('admin-app', ['admin'])->plainTextToken;
        $organizer = $this->createOrganizer(User::factory()->create());
        $event = $this->createEvent($organizer);
        $order = Order::create([
            'event_id' => $event->id,
            'order_number' => 'ORD-ADMIN-KEEP',
            'buyer_name' => 'Test Buyer',
            'subtotal' => 100,
            'total' => 100,
            'status' => 'paid',
        ]);

        $this->withToken($token)
            ->deleteJson('/api/v1/admin/events/'.$event->slug)
            ->assertStatus(409)
            ->assertJsonPath('message', 'Events with sales cannot be deleted.');

        $this->assertModelExists($event);
        $this->assertModelExists($order);
    }

    private function createOrganizer(User $user): Organizer
    {
        return Organizer::create([
            'user_id' => $user->id,
            'name' => 'Organizer '.$user->id,
            'slug' => 'organizer-'.$user->id,
            'contact_email' => 'organizer-'.$user->id.'@example.test',
            'status' => 'active',
            'commission_rate' => 5,
        ]);
    }

    private function createEvent(Organizer $organizer): Event
    {
        return Event::create([
            'organizer_id' => $organizer->id,
            'name' => 'Admin API Event',
            'slug' => 'admin-api-event-'.$organizer->id,
            'description' => 'An event used by an API feature test.',
            'category' => 'music',
            'venue_name' => 'Lusaka Arena',
            'starts_at' => now()->addDays(30),
            'status' => 'draft',
        ]);
    }
}
