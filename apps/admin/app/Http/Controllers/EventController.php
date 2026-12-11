<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(OTicketApi $api): View
    {
        $events = $api->get('/admin/events')->throw()->json();
        $organizers = $api->get('/admin/organizers')->throw()->json();

        return view('admin.events', [
            'events' => $events['data'] ?? [],
            'organizers' => $organizers['data'] ?? [],
        ]);
    }

    public function store(Request $request, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'organizer_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['required', 'in:draft,published'],
            'ticket_name' => ['required', 'string', 'max:100'],
            'ticket_description' => ['nullable', 'string', 'max:255'],
            'ticket_price' => ['required', 'numeric', 'min:0'],
            'ticket_quantity' => ['required', 'integer', 'min:1'],
            'ticket_max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $payload = [
            'organizer_id' => $data['organizer_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'],
            'venue_name' => $data['venue_name'],
            'venue_address' => $data['venue_address'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'status' => $data['status'],
            'ticket_types' => [[
                'name' => $data['ticket_name'],
                'description' => $data['ticket_description'] ?? null,
                'price' => $data['ticket_price'],
                'quantity_total' => $data['ticket_quantity'],
                'max_per_order' => $data['ticket_max_per_order'] ?? 10,
            ]],
        ];

        try {
            $response = $api->post('/admin/events', $payload);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['event' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->withInput();
        }

        if ($response->unprocessableEntity()) {
            $errors = $response->json('errors', []);
            foreach ([
                'ticket_types.0.name' => 'ticket_name',
                'ticket_types.0.description' => 'ticket_description',
                'ticket_types.0.price' => 'ticket_price',
                'ticket_types.0.quantity_total' => 'ticket_quantity',
                'ticket_types.0.max_per_order' => 'ticket_max_per_order',
            ] as $apiField => $formField) {
                if (isset($errors[$apiField])) {
                    $errors[$formField] = $errors[$apiField];
                }
            }

            return back()->withErrors($errors)->withInput();
        }

        abort_unless($response->created(), 502, 'The backend could not create the event.');

        return redirect()->route('events.index')->with('status', 'Event created.');
    }

    public function update(Request $request, string $event, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,published,cancelled'],
        ]);

        try {
            $response = $api->patch('/admin/events/'.$event, $data);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['event' => 'The OTicket backend is unavailable. Try again shortly.']);
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors([
                'event' => $response->json('message', 'The event could not be updated.'),
            ]);
        }

        abort_unless($response->successful(), 502, 'The backend could not update the event.');

        return redirect()->route('events.index')->with('status', 'Event updated.');
    }
}
