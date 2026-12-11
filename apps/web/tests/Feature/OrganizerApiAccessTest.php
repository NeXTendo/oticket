<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizerApiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_cannot_view_another_organizers_event(): void
    {
        $organizerUser = User::factory()->create();
        $organizer = $this->createOrganizer($organizerUser);
        $otherOrganizer = $this->createOrganizer(User::factory()->create());
        $event = $this->createEvent($otherOrganizer);
        $token = $organizerUser->createToken('organizer-app', ['organizer'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/organizer/events/'.$event->slug)
            ->assertNotFound();
    }

    public function test_organizer_cannot_create_an_event_for_another_organizer(): void
    {
        $user = User::factory()->create();
        $ownOrganizer = $this->createOrganizer($user);
        $otherOrganizer = $this->createOrganizer(User::factory()->create());
        $token = $user->createToken('organizer-app', ['organizer'])->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/organizer/events', [
            'organizer_id' => $otherOrganizer->id,
            'name' => 'Unauthorized Event',
            'description' => 'Should not be created.',
            'category' => 'music',
            'venue_name' => 'Lusaka Arena',
            'starts_at' => '2027-01-10 18:00:00',
            'status' => 'draft',
            'ticket_types' => [[
                'name' => 'General',
                'price' => 100,
                'quantity_total' => 50,
            ]],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('organizer_id');

        $this->assertDatabaseMissing('events', ['name' => 'Unauthorized Event']);
        $this->assertModelExists($ownOrganizer);
    }

    public function test_organizer_can_create_an_owned_event_with_ticket_types_and_audit_entry(): void
    {
        $user = User::factory()->create();
        $organizer = $this->createOrganizer($user);
        $token = $user->createToken('organizer-app', ['organizer'])->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/organizer/events', [
            'organizer_id' => $organizer->id,
            'name' => 'Organizer API Festival',
            'description' => 'A live music event.',
            'category' => 'music',
            'venue_name' => 'Lusaka Arena',
            'starts_at' => '2027-01-10 18:00:00',
            'status' => 'draft',
            'ticket_types' => [[
                'name' => 'General',
                'price' => 100,
                'quantity_total' => 50,
            ]],
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Organizer API Festival')
            ->assertJsonPath('data.ticket_types.0.name', 'General');

        $event = Event::query()->where('name', 'Organizer API Festival')->firstOrFail();
        $ticketType = TicketType::query()->where('event_id', $event->id)->firstOrFail();

        $this->assertSame($organizer->id, $event->organizer_id);
        $this->assertSame('General', $ticketType->name);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'organizer.event.created',
            'subject_type' => Event::class,
            'subject_id' => (string) $event->id,
        ]);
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
            'name' => 'Other Organizer Event',
            'slug' => 'other-organizer-event-'.$organizer->id,
            'description' => 'Owned by another organizer.',
            'category' => 'music',
            'venue_name' => 'Lusaka Arena',
            'starts_at' => now()->addDays(30),
            'status' => 'draft',
        ]);
    }
}
