<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSeries;
use App\Models\Order;
use App\Models\Ticket;
use App\Services\DiscoveryCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredEvents = $this->featuredEvents();

        return view('welcome', compact('featuredEvents'));
    }

    public function eventsIndex(Request $request): View
    {
        $type = $request->get('type', 'all');
        $category = $request->get('category', 'all');
        $search = trim($request->get('q', ''));

        $allUpcoming = DiscoveryCache::upcomingEvents();

        $allEvents = $allUpcoming;

        if ($type !== 'all') {
            $allEvents = $allEvents->where('booking_type', $type);
        }

        if ($category === 'travel') {
            $allEvents = $allEvents->where('booking_type', 'travel');
        } elseif ($category === 'services') {
            $allEvents = $allEvents->where('booking_type', 'services');
        } elseif ($category !== 'all') {
            $allEvents = $allEvents->where('category', $category);
        }

        if ($search !== '') {
            $term = strtolower($search);
            $allEvents = $allEvents->filter(function ($item) use ($term) {
                return str_contains(strtolower($item->name ?? ''), $term)
                    || str_contains(strtolower($item->subtitle ?? ''), $term)
                    || str_contains(strtolower($item->venue_name ?? ''), $term)
                    || str_contains(strtolower($item->getAttribute('search_venues') ?? ''), $term)
                    || str_contains(strtolower($item->description ?? ''), $term);
            });
        }

        return view('events.index', [
            'allEvents' => $allEvents,
            'featuredEvents' => $this->featuredEvents(),
            'activeType' => $type,
            'activeCategory' => $category,
            'searchQuery' => $search,
        ]);
    }

    /**
     * @return Collection<int, Event>
     */
    private function featuredEvents(): Collection
    {
        return DiscoveryCache::featuredEvents();
    }

    public function myTickets()
    {
        $tickets = Ticket::query()
            ->where('user_id', auth()->id())
            ->with(['ticketType', 'event'])
            ->orderByDesc('created_at')
            ->get();

        return view('my-tickets', compact('tickets'));
    }

    public function orderConfirmation(Order $order)
    {
        abort_unless($order->status === 'paid', 404);

        $order->load(['items', 'event', 'user']);

        return view('orders.confirmation', compact('order'));
    }

    public function showEvent(Request $request, Event $event)
    {
        $isOwnEvent = auth()->check()
            && auth()->user()->organizer
            && $event->organizer_id === auth()->user()->organizer->id;

        if ($isOwnEvent && ! $request->boolean('preview')) {
            return redirect()->route('organizer.events.show', $event);
        }

        // Non-organizers (and organizers viewing others' events) only see published events
        if (! $isOwnEvent) {
            abort_unless($event->isPublished(), 404);
        }

        $event->load(['organizer', 'series', 'ticketTypes' => fn ($q) => $q->orderBy('price')]);

        return view('events.show', compact('event', 'isOwnEvent'));
    }

    public function showSeries(Request $request, EventSeries $series): View
    {
        $isOwnSeries = auth()->check()
            && auth()->user()->organizer
            && $series->organizer_id === auth()->user()->organizer->id;

        if (! $isOwnSeries) {
            abort_unless($series->isPublished(), 404);
        }

        $series->load([
            'organizer',
            'events' => function ($query) use ($isOwnSeries): void {
                if (! $isOwnSeries) {
                    $query->published()->upcoming();
                }
                $query->with(['ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price')])
                    ->orderBy('starts_at');
            },
        ]);

        if (! $isOwnSeries && $series->events->isEmpty()) {
            abort(404);
        }

        return view('series.show', [
            'series' => $series,
            'dates' => $series->events,
            'isOwnSeries' => $isOwnSeries,
        ]);
    }
}
