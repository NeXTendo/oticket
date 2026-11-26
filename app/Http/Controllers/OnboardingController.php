<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

    public function showOrganizer()
    {
        $user = auth()->user();
        $organizer = $user->organizer ?? new Organizer;

        return view('onboarding.organizer', compact('user', 'organizer'));
    }

    public function saveOrganizer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:120'],
            'contact_phone' => ['required', 'string', 'max:25'],
            'payout_account' => ['required', 'string', 'max:60'],
            'tier' => ['nullable', 'string', 'in:standard,partner,premium'],
            'logo_path' => ['nullable', 'string', 'max:500'],
        ]);

        $user = auth()->user();

        $logoPath = $data['logo_path'] ?? null;
        if ($request->hasFile('logo_file')) {
            $request->validate(['logo_file' => ['image', 'max:3072']]);
            $stored = $request->file('logo_file')->store('organizers', 'public');
            $logoPath = asset('storage/'.$stored);
        }

        $slug = Str::slug($data['name']);
        if (Organizer::where('slug', $slug)->where('user_id', '!=', $user->id)->exists()) {
            $slug .= '-'.strtolower(Str::random(4));
        }

        $organizer = Organizer::updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $data['name'],
                'slug' => $slug,
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'payout_account' => $data['payout_account'],
                'tier' => $data['tier'] ?? 'standard',
                'logo_path' => $logoPath ?? $user->organizer?->logo_path,
                'status' => 'active',
                'commission_rate' => 5.00,
            ]
        );

        $user->update([
            'phone' => $data['contact_phone'],
            'onboarded_at' => now(),
        ]);

        return redirect()->route('organizer.events.create', ['onboarding' => 1])
            ->with('success', 'Organizer profile verified. Let’s set up your first booking or event!');
    }
}
