<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DiscoveryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_discovery_without_ticket_prices_or_event_filters(): void
    {
        $event = $this->createEvent('Lusaka Sunset Sessions', 'music', 'Levy Junction');
        $this->createTicketType($event, 0);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Find something worth showing up for.')
            ->assertSee($event->name)
            ->assertSee('Search events, places or routes')
            ->assertSee('Currently trending')
            ->assertDontSee('Coming up in Zambia')
            ->assertDontSee('Make a date of it')
            ->assertDontSee('No account needed to book.')
            ->assertDontSee('Explore')
            ->assertSee('data-featured-count="1"', false)
            ->assertSee(route('events.index'), false)
            ->assertSee('href="'.route('events.index', ['type' => 'events']).'"', false)
            ->assertSee('href="'.route('events.index', ['type' => 'travel']).'"', false)
            ->assertSee('href="'.route('seller-applications.create').'"', false)
            ->assertDontSee('K199.00')
            ->assertDontSee('Search bookings')
            ->assertDontSee('Browse booking type');
    }

    public function test_homepage_shows_only_the_three_best_selling_upcoming_events(): void
    {
        $mostPopular = $this->createEvent('Most Popular Event', 'music', 'Lusaka');
        $popular = $this->createEvent('Popular Event', 'festival', 'Kitwe');
        $lessPopular = $this->createEvent('Less Popular Event', 'sports', 'Ndola');
        $unsold = $this->createEvent('Unsold Event', 'arts', 'Livingstone');
        $withoutTicketTypes = $this->createEvent('No Tickets Event', 'travel', 'Lusaka');

        $this->createTicketType($mostPopular, 20);
        $this->createTicketType($popular, 12);
        $this->createTicketType($lessPopular, 4);
        $this->createTicketType($unsold, 0);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                $mostPopular->name,
                $popular->name,
                $lessPopular->name,
            ])
            ->assertDontSee($unsold->name)
            ->assertDontSee($withoutTicketTypes->name)
            ->assertSee('data-featured-count="3"', false);
    }

    public function test_homepage_centers_two_available_events(): void
    {
        $firstEvent = $this->createEvent('First Available Event', 'music', 'Lusaka');
        $secondEvent = $this->createEvent('Second Available Event', 'festival', 'Kitwe');

        $this->createTicketType($firstEvent, 2);
        $this->createTicketType($secondEvent, 1);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-featured-count="2"', false)
            ->assertSee('featured-events-track flex flex-wrap justify-center', false);
    }

    public function test_event_directory_applies_type_category_and_search_filters(): void
    {
        $travelEvent = $this->createEvent('Lusaka Coach Connection', 'travel', 'Lusaka Coach Station');
        $this->createEvent('Copperbelt Music Night', 'music', 'Kitwe');

        $this->get(route('events.index', [
            'type' => 'travel',
            'category' => 'travel',
            'q' => 'Coach',
        ]))
            ->assertOk()
            ->assertSee($travelEvent->name)
            ->assertSee('1 experience');
    }

    public function test_event_directory_renders_details_below_images_without_filter_navigation(): void
    {
        $event = $this->createEvent('Copperbelt Jazz Night', 'music', 'Kitwe Arts Centre');
        $this->createTicketType($event, 0);
        $formattedStartsAt = $event->starts_at->format('D, M j · g:i A');

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Find your next plan')
            ->assertSee('Explore what’s on.')
            ->assertSee('Browse live events, journeys, and experiences happening across Zambia.')
            ->assertSee('Search events, places or routes')
            ->assertSee('Currently trending')
            ->assertSeeInOrder([
                $event->name,
                $formattedStartsAt,
                $event->venue_name,
                'From K199.00',
            ])
            ->assertSee('grid grid-cols-2 justify-items-center gap-x-3 gap-y-7 sm:gap-x-5 sm:gap-y-9 md:grid-cols-[repeat(auto-fill,minmax(240px,1fr))]', false)
            ->assertSee('aspect-square overflow-hidden rounded-[28px]', false)
            ->assertDontSee('Everything')
            ->assertDontSee('Clear filters')
            ->assertDontSee('Filter by experience type')
            ->assertDontSee('Filter by category');
    }

    public function test_header_does_not_show_admin_link_even_for_admins(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('>Admin<', false);
    }

    public function test_discovery_cache_survives_file_store_serialization_across_requests(): void
    {
        $event = $this->createEvent('Cached Lusaka Live', 'music', 'Showgrounds');
        $this->createTicketType($event, 10);

        config(['cache.default' => 'file']);
        Cache::store('file')->clear();

        $this->get(route('home'))->assertOk()->assertSee($event->name);
        $this->get(route('home'))->assertOk()->assertSee($event->name);
        $this->get(route('events.index'))->assertOk()->assertSee($event->name)->assertSee('From K199.00');
        $this->get(route('events.index'))->assertOk()->assertSee($event->name)->assertSee('From K199.00');
    }

    public function test_event_directory_escapes_search_input(): void
    {
        $query = '<script>alert(1)</script>';

        $this->get(route('events.index', ['q' => $query]))
            ->assertOk()
            ->assertDontSee($query, false)
            ->assertSee('Nothing matches just yet');
    }

    private function createEvent(string $name, string $category, string $venue): Event
    {
        $user = User::factory()->create();
        $slug = str($name)->slug()->toString();
        $organizer = Organizer::create([
            'user_id' => $user->id,
            'name' => "{$name} Organizers",
            'slug' => "{$slug}-organizer",
            'contact_email' => "{$slug}@example.com",
            'status' => 'active',
            'commission_rate' => 2.50,
        ]);

        return Event::create([
            'organizer_id' => $organizer->id,
            'name' => $name,
            'slug' => $slug,
            'description' => "A memorable {$category} experience.",
            'category' => $category,
            'venue_name' => $venue,
            'starts_at' => now()->addDays(10),
            'status' => 'published',
        ]);
    }

    private function createTicketType(Event $event, int $quantitySold): TicketType
    {
        return TicketType::create([
            'event_id' => $event->id,
            'name' => 'General Admission',
            'price' => 199,
            'quantity_total' => 100,
            'quantity_sold' => $quantitySold,
            'quantity_reserved' => 0,
            'max_per_order' => 5,
            'is_active' => true,
        ]);
    }
}
