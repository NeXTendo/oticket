<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    public function index(OTicketApi $api): View
    {
        $organizers = $api->get('/admin/organizers')->throw()->json();

        return view('admin.organizers', ['organizers' => $organizers['data'] ?? []]);
    }

    public function update(Request $request, int $organizer, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,suspended'],
            'commission_rate' => ['required', 'numeric', 'between:0,100'],
        ]);

        try {
            $response = $api->patch('/admin/organizers/'.$organizer, $data);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['organizer' => 'The OTicket backend is unavailable. Try again shortly.']);
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', []))->withInput();
        }

        abort_unless($response->successful(), 502, 'The backend could not update the organizer.');

        return redirect()->route('organizers.index')->with('status', 'Organizer updated.');
    }
}
