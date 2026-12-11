<?php

namespace App\Http\Controllers;

use App\Models\SellerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function create(): View
    {
        return view('seller-applications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'organization_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'social_handle' => ['required', 'string', 'max:160'],
            'event_description' => ['required', 'string', 'max:2000'],
        ]);
        $data['email'] = Str::lower($data['email']);

        $application = SellerApplication::query()->where('email', $data['email'])->first();

        if ($application && $application->status !== 'rejected') {
            throw ValidationException::withMessages([
                'email' => 'An application for this email is already being reviewed or has been approved.',
            ]);
        }

        if ($application) {
            $application->update([
                ...$data,
                'status' => 'pending',
                'user_id' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'account_setup_token_hash' => null,
                'account_setup_expires_at' => null,
            ]);
        } else {
            SellerApplication::create($data);
        }

        return redirect()->route('seller-applications.create')
            ->with('success', 'Your application is in. We will review it and email you if it is approved.');
    }
}
