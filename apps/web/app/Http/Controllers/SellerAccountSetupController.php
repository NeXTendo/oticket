<?php

namespace App\Http\Controllers;

use App\Models\SellerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SellerAccountSetupController extends Controller
{
    public function show(SellerApplication $application, string $token): View
    {
        $this->authorizeSetup($application, $token);

        return view('seller-applications.setup', compact('application', 'token'));
    }

    public function update(Request $request, SellerApplication $application, string $token): RedirectResponse
    {
        $this->authorizeSetup($application, $token);

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = $application->user;
        abort_unless($user !== null, 404);

        $user->update([
            'password' => $data['password'],
            'onboarded_at' => now(),
        ]);

        $application->update([
            'account_setup_token_hash' => null,
            'account_setup_expires_at' => null,
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('organizer.dashboard');
    }

    private function authorizeSetup(SellerApplication $application, string $token): void
    {
        abort_unless(
            $application->status === 'approved'
                && $application->account_setup_token_hash !== null
                && $application->account_setup_expires_at?->isFuture()
                && hash_equals($application->account_setup_token_hash, hash('sha256', $token)),
            404,
        );
    }
}
