<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $events = $api->get('/organizer/events', [
            'page' => $request->integer('page', 1),
        ])->throw()->json();

        return view('organizer.events', [
            'events' => $events['data'] ?? [],
            'pagination' => $events,
        ]);
    }

    public function create(OTicketApi $api): View
    {
        $dashboard = $api->get('/organizer/dashboard')->throw()->json();

        return view('organizer.event-form', [
            'event' => null,
            'organizers' => $dashboard['organizers'] ?? [],
        ]);
    }

    public function store(Request $request, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate($this->eventRules(true));
        $file = $data['cover_image'] ?? null;
        unset($data['cover_image']);

        try {
            $response = $api->postMultipart('/organizer/events', $data, $file);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['event' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->withInput();
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', [
                'event' => $response->json('message', 'The event details could not be saved.'),
            ]))->withInput();
        }

        abort_unless($response->created(), 502, 'The backend could not create the event.');

        $seriesSlug = $response->json('series.slug');
        if (is_string($seriesSlug) && $seriesSlug !== '') {
            return redirect()->route('series.show', $seriesSlug)->with('status', 'Multi-date series created.');
        }

        return redirect()->route('events.index')->with('status', 'Event created.');
    }

    public function show(string $event, OTicketApi $api): View
    {
        $eventResponse = $api->get('/organizer/events/'.$event)->throw()->json();

        return view('organizer.event-show', [
            'event' => $eventResponse['data'],
            'ordersCount' => $eventResponse['orders_count'],
            'ticketsIssued' => $eventResponse['tickets_issued'],
            'checkedIn' => $eventResponse['checked_in'],
            'ticketSalesZmw' => $eventResponse['ticket_sales_zmw'],
        ]);
    }

    public function edit(string $event, OTicketApi $api): View
    {
        $eventResponse = $api->get('/organizer/events/'.$event)->throw()->json();

        return view('organizer.event-form', [
            'event' => $eventResponse['data'],
            'organizers' => [],
        ]);
    }

    public function update(Request $request, string $event, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate($this->eventRules(false));
        $file = $data['cover_image'] ?? null;
        unset($data['cover_image']);

        try {
            $response = $api->patchMultipart('/organizer/events/'.$event, $data, $file);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['event' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->withInput();
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', [
                'event' => $response->json('message', 'The event could not be updated.'),
            ]))->withInput();
        }

        abort_unless($response->successful(), 502, 'The backend could not update the event.');

        return redirect()->route('events.show', $event)->with('status', 'Event updated.');
    }

    public function attendees(Request $request, string $event, OTicketApi $api): View
    {
        $filters = $request->only(['search', 'status']);
        $attendees = $api->get('/organizer/events/'.$event.'/attendees', array_filter(
            $filters,
            fn ($value) => $value !== null && $value !== ''
        ))->throw()->json();
        $eventResponse = $api->get('/organizer/events/'.$event)->throw()->json();

        return view('organizer.attendees', [
            'event' => $eventResponse['data'],
            'attendees' => $attendees['data'] ?? [],
            'pagination' => $attendees,
            'filters' => $filters,
        ]);
    }

    public function checkInStation(Request $request, string $event, OTicketApi $api): View
    {
        $eventResponse = $api->get('/organizer/events/'.$event)->throw()->json();
        $checkIns = $api->get('/organizer/events/'.$event.'/check-ins', [
            'page' => $request->integer('page', 1),
        ])->throw()->json();

        return view('organizer.check-in', [
            'event' => $eventResponse['data'],
            'checkIns' => $checkIns['data'] ?? [],
            'pagination' => $checkIns,
        ]);
    }

    public function scan(Request $request, string $event, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'ticket_code' => ['required', 'string', 'max:200'],
            'gate' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $response = $api->post('/organizer/events/'.$event.'/scan', $data);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['scan' => 'The OTicket backend is unavailable. Try again shortly.']);
        }

        $result = $response->json('data', []);
        if ($response->successful()) {
            return back()->with('scan_result', $result);
        }

        if ($response->unprocessableEntity()) {
            return back()->with('scan_result', $result);
        }

        abort(502, 'The ticket scan could not be completed.');
    }

    public function reverseCheckIn(Request $request, string $event, string $ticket, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        try {
            $response = $api->post(
                '/organizer/events/'.$event.'/tickets/'.$ticket.'/reverse-check-in',
                $data
            );
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['ticket' => 'The OTicket backend is unavailable. Try again shortly.']);
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', [
                'ticket' => $response->json('message', 'The check-in could not be reversed.'),
            ]));
        }

        abort_unless($response->successful(), 502, 'The check-in could not be reversed.');

        return back()->with('status', 'Ticket check-in reversed.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function eventRules(bool $creating): array
    {
        $isMultiDate = $creating && request()->boolean('is_multi_date');

        return [
            'organizer_id' => [$creating ? 'required' : 'sometimes', 'integer'],
            'is_multi_date' => ['sometimes', 'boolean'],
            'series_subtitle' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'cover_image_path' => ['nullable', 'url', 'max:500'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'venue_name' => [$isMultiDate ? 'nullable' : 'required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'venue_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => [$isMultiDate ? 'nullable' : 'required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'dates' => [$isMultiDate ? 'required' : 'sometimes', 'array', $isMultiDate ? 'min:1' : 'min:0'],
            'dates.*.label' => ['nullable', 'string', 'max:120'],
            'dates.*.venue_name' => ['required_with:dates', 'string', 'max:200'],
            'dates.*.venue_address' => ['nullable', 'string', 'max:300'],
            'dates.*.starts_at' => ['required_with:dates', 'date'],
            'dates.*.ends_at' => ['nullable', 'date', 'after:dates.*.starts_at'],
            'status' => ['required', 'in:draft,published'],
            'ticket_types' => ['required', 'array', 'min:1'],
            'ticket_types.*.id' => ['nullable', 'integer'],
            'ticket_types.*.name' => ['required', 'string', 'max:100'],
            'ticket_types.*.description' => ['nullable', 'string', 'max:255'],
            'ticket_types.*.price' => ['required', 'numeric', 'min:0'],
            'ticket_types.*.quantity_total' => ['required', 'integer', 'min:1'],
            'ticket_types.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
            'ticket_types.*.sales_start_at' => ['nullable', 'date'],
            'ticket_types.*.sales_end_at' => ['nullable', 'date'],
            'ticket_types.*.is_active' => ['nullable', 'boolean'],
        ];
    }
}
