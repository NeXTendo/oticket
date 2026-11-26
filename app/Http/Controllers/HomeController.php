<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $category = $request->get('category', 'all');
        $search = trim($request->get('q', ''));

        // Fetch all upcoming published events with relationships in a single query
        $allUpcoming = Event::query()
            ->published()
            ->upcoming()
            ->with(['organizer', 'ticketTypes'])
            ->orderBy('starts_at')
            ->get();

        $featuredEvent = $allUpcoming->first();

        // Calculate counts in memory without additional database roundtrips
        $counts = [
            'all' => $allUpcoming->count(),
            'events' => $allUpcoming->where('booking_type', 'events')->count(),
            'travel' => $allUpcoming->where('booking_type', 'travel')->count(),
            'services' => $allUpcoming->where('booking_type', 'services')->count(),
        ];

        // Apply filters in memory
        $allEvents = $allUpcoming;

        if ($type !== 'all') {
            $allEvents = $allEvents->where('booking_type', $type);
        }

        if ($category !== 'all') {
            $allEvents = $allEvents->where('category', $category);
        }

        if ($search !== '') {
            $term = strtolower($search);
            $allEvents = $allEvents->filter(function ($item) use ($term) {
                return str_contains(strtolower($item->name ?? ''), $term)
                    || str_contains(strtolower($item->venue_name ?? ''), $term)
                    || str_contains(strtolower($item->description ?? ''), $term);
            });
        }

        return view('welcome', [
            'allEvents' => $allEvents,
            'featuredEvent' => $featuredEvent,
            'activeType' => $type,
            'activeCategory' => $category,
            'searchQuery' => $search,
            'counts' => $counts,
        ]);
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
        abort_if($order->user_id !== auth()->id(), 403);
        abort_unless($order->status === 'paid', 404);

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

        $event->load(['organizer', 'ticketTypes' => fn ($q) => $q->orderBy('price')]);

        return view('events.show', compact('event', 'isOwnEvent'));
    }
}
