<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventSeries;
use App\Models\Organizer;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class EventSeriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_a_multi_date_series_and_add_dates_later(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'name' => 'Yo Maps Management',
            'slug' => 'yo-maps-management',
            'contact_email' => 'team@yomaps.zm',
            'status' => 'active',
            'commission_rate' => 5.00,
        ]);

        $token = $user->createToken('organizer-app', ['organizer'])->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/v1/organizer/events', [
            'organizer_id' => $organizer->id,
            'is_multi_date' => true,
            'name' => 'Yo Maps Tour 2026',
            'series_subtitle' => 'Live Across Zambia',
            'description' => 'National stadium and arena tour.',
            'category' => 'music',
            'status' => 'published',
            'dates' => [
                [
                    'label' => 'Lusaka Show',
                    'venue_name' => 'Heroes Stadium',
                    'venue_address' => 'Great North Road, Lusaka',
                    'starts_at' => '2027-03-10 18:00:00',
                    'ends_at' => '2027-03-10 23:30:00',
                ],
                [
                    'label' => 'Ndola Show',
                    'venue_name' => 'Levy Mwanawasa Stadium',
                    'venue_address' => 'Ndola, Copperbelt',
                    'starts_at' => '2027-03-17 18:00:00',
                    'ends_at' => '2027-03-17 23:30:00',
                ],
            ],
            'ticket_types' => [
                [
                    'name' => 'General Admission',
                    'price' => 200,
                    'quantity_total' => 500,
                ],
                [
                    'name' => 'VIP',
                    'price' => 600,
                    'quantity_total' => 100,
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('series.title', 'Yo Maps Tour 2026')
            ->assertJsonPath('series.subtitle', 'Live Across Zambia')
            ->assertJsonCount(2, 'series.events');

        $series = EventSeries::query()->where('title', 'Yo Maps Tour 2026')->firstOrFail();
        $this->assertSame(2, $series->events()->count());
        $this->assertSame(4, TicketType::query()->count());

        $addDateResponse = $this->withToken($token)->postJson("/api/v1/organizer/series/{$series->slug}/dates", [
            'label' => 'Livingstone Finale',
            'venue_name' => 'Livingstone Waterfront',
            'starts_at' => '2027-03-24 17:00:00',
        ]);

        $addDateResponse->assertCreated()
            ->assertJsonPath('data.name', 'Yo Maps Tour 2026 — Livingstone Finale')
            ->assertJsonCount(2, 'data.ticket_types');

        $this->assertSame(3, $series->events()->count());
    }

    public function test_other_organizer_cannot_modify_or_add_dates_to_someone_elses_series(): void
    {
        $owner = User::factory()->create();
        $ownerOrg = Organizer::create([
            'user_id' => $owner->id,
            'name' => 'ICTAZ',
            'slug' => 'ictaz',
            'contact_email' => 'events@ictaz.zm',
            'status' => 'active',
        ]);
        $series = EventSeries::create([
            'organizer_id' => $ownerOrg->id,
            'title' => 'ICTAZ Conference',
            'slug' => 'ictaz-conference',
            'description' => '3-day annual tech conference.',
            'category' => 'tech',
            'status' => 'published',
        ]);

        $stranger = User::factory()->create();
        Organizer::create([
            'user_id' => $stranger->id,
            'name' => 'Other Org',
            'slug' => 'other-org',
            'contact_email' => 'other@example.test',
            'status' => 'active',
        ]);
        $token = $stranger->createToken('organizer-app', ['organizer'])->plainTextToken;

        $this->withToken($token)
            ->getJson("/api/v1/organizer/series/{$series->slug}")
            ->assertNotFound();

        $this->withToken($token)
            ->postJson("/api/v1/organizer/series/{$series->slug}/dates", [
                'venue_name' => 'Hijacked Venue',
                'starts_at' => '2027-04-01 09:00:00',
            ])
            ->assertNotFound();
    }

    public function test_discovery_shows_series_as_single_card_and_series_page_lists_all_dates(): void
    {
        $user = User::factory()->create();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'name' => 'ICTAZ Zambia',
            'slug' => 'ictaz-zambia',
            'contact_email' => 'conf@ictaz.zm',
            'status' => 'active',
            'commission_rate' => 5.00,
        ]);

        $series = EventSeries::create([
            'organizer_id' => $organizer->id,
            'title' => 'ICTAZ Annual Conference',
            'slug' => 'ictaz-annual-conference',
            'subtitle' => '3-Day National Summit',
            'description' => 'Three full days of keynotes and workshops.',
            'category' => 'tech',
            'status' => 'published',
        ]);

        foreach ([1, 2, 3] as $day) {
            $event = Event::create([
                'organizer_id' => $organizer->id,
                'series_id' => $series->id,
                'name' => "ICTAZ Annual Conference — Day {$day}",
                'slug' => "ictaz-annual-conference-day-{$day}",
                'description' => 'Conference day pass.',
                'category' => 'tech',
                'venue_name' => 'Mulungushi International Conference Centre',
                'starts_at' => now()->addDays(10 + $day)->setHour(9)->setMinute(0),
                'status' => 'published',
            ]);

            TicketType::create([
                'event_id' => $event->id,
                'name' => 'Delegate Pass',
                'price' => 350,
                'quantity_total' => 100,
                'quantity_sold' => 5,
                'quantity_reserved' => 0,
                'max_per_order' => 5,
                'is_active' => true,
            ]);
        }

        config(['cache.default' => 'file']);
        Cache::store('file')->clear();

        // Discovery shows one unified series card linking to /series/ictaz-annual-conference
        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('ICTAZ Annual Conference')
            ->assertSee('3 dates')
            ->assertSee(route('series.show', $series->slug), false)
            ->assertSee('1 experience')
            ->assertDontSee('ICTAZ Annual Conference — Day 1');

        // Second request hits warm file cache cleanly without serialization errors
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ICTAZ Annual Conference')
            ->assertSee('3 dates')
            ->assertSee(route('series.show', $series->slug), false);

        // Public series landing page lists all 3 dates chronologically
        $this->get(route('series.show', $series->slug))
            ->assertOk()
            ->assertSee('ICTAZ Annual Conference')
            ->assertSee('3-Day National Summit')
            ->assertSeeInOrder([
                'ICTAZ Annual Conference — Day 1',
                'ICTAZ Annual Conference — Day 2',
                'ICTAZ Annual Conference — Day 3',
            ])
            ->assertSee(route('events.show', 'ictaz-annual-conference-day-1'), false);

        // Individual date page links back to the parent series page
        $this->get(route('events.show', 'ictaz-annual-conference-day-1'))
            ->assertOk()
            ->assertSee(route('series.show', $series->slug), false)
            ->assertSee('All dates');
    }
}
