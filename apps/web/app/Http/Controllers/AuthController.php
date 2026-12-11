<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, remember: true)) {
            $request->session()->regenerate();

            $redirect = $request->input('redirect');

            if ($redirect && ! str_contains($redirect, 'livewire')) {
                return redirect()->to($redirect);
            }

            $user = Auth::user();

            if ($user->organizer) {
                return redirect()->route('organizer.dashboard');
            }

            if (! $user->isOnboarded()) {
                return redirect()->route('onboarding.attendee');
            }

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.'])->withInput();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
