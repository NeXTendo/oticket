<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('api_app') === 'organizer' && $request->session()->has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request, OTicketApi $api): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $response = $api->issueToken([
                ...$credentials,
                'app' => 'organizer',
                'device_name' => 'oticket-organizer-web',
            ]);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['email' => 'The OTicket backend is unavailable. Try again shortly.'])
                ->onlyInput('email');
        }

        if ($response->unauthorized() || $response->forbidden()) {
            return back()->withErrors(['email' => 'These credentials cannot access the organizer application.'])
                ->onlyInput('email');
        }

        if (! $response->successful() || ! is_string($response->json('access_token'))) {
            abort(502, 'The OTicket backend could not establish an organizer session.');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'api_token' => $response->json('access_token'),
            'api_app' => 'organizer',
            'api_user' => $response->json('user'),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request, OTicketApi $api): RedirectResponse
    {
        $token = $request->session()->get('api_token');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (is_string($token)) {
            try {
                $response = $api->delete('/auth/token', $token);
            } catch (ConnectionException $exception) {
                report($exception);

                return redirect()->route('login')
                    ->with('warning', 'You are signed out here. The backend token expires automatically within 12 hours.');
            }

            if (! $response->successful()) {
                return redirect()->route('login')
                    ->with('warning', 'You are signed out here. The backend token expires automatically within 12 hours.');
            }
        }

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
