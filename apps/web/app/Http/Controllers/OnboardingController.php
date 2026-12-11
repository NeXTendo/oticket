<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function showAttendee()
    {
        $user = auth()->user();

        return view('onboarding.attendee', compact('user'));
    }

    public function saveAttendee(Request $request)
    {
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:25'],
            'city' => ['nullable', 'string', 'max:60'],
        ]);

        $user = auth()->user();
        $user->update([
            'phone' => $data['phone'] ?? $user->phone,
            'city' => $data['city'] ?? $user->city,
            'onboarded_at' => now(),
        ]);

        return redirect()->route('home')->with('success', 'Welcome to OTicket! Your preferences have been saved.');
    }

    public function showOrganizer(): RedirectResponse
    {
        return redirect()->route('seller-applications.create');
    }

    public function saveOrganizer(): RedirectResponse
    {
        return redirect()->route('seller-applications.create');
    }
}
