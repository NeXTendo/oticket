<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeriesController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $series = $api->get('/organizer/series', [
            'page' => $request->integer('page', 1),
        ])->throw()->json();

        return view('organizer.series', [
            'seriesList' => $series['data'] ?? [],
            'pagination' => $series,
        ]);
    }

    public function show(string $series, OTicketApi $api): View
    {
        $response = $api->get('/organizer/series/'.$series)->throw()->json();

        return view('organizer.series-show', [
            'series' => $response['data'],
        ]);
    }

    public function update(Request $request, string $series, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'cover_image_path' => ['nullable', 'url', 'max:500'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $file = $data['cover_image'] ?? null;
        unset($data['cover_image']);

        try {
            $response = $api->patchMultipart('/organizer/series/'.$series, $data, $file);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['series' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->withInput();
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', [
                'series' => $response->json('message', 'The series could not be updated.'),
            ]))->withInput();
        }

        abort_unless($response->successful(), 502, 'The backend could not update the series.');

        return redirect()->route('series.show', $series)->with('status', 'Series updated.');
    }

    public function addDate(Request $request, string $series, OTicketApi $api): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['nullable', 'in:draft,published'],
        ]);

        try {
            $response = $api->post('/organizer/series/'.$series.'/dates', $data);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['date' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->withInput();
        }

        if ($response->unprocessableEntity()) {
            return back()->withErrors($response->json('errors', [
                'date' => $response->json('message', 'Could not add this date to the series.'),
            ]))->withInput();
        }

        abort_unless($response->created(), 502, 'The backend could not add the date.');

        return redirect()->route('series.show', $series)->with('status', 'New date added to series.');
    }
}
