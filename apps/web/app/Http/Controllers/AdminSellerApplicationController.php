<?php

namespace App\Http\Controllers;

use App\Mail\SellerAccountSetup;
use App\Models\Organizer;
use App\Models\SellerApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminSellerApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $applications = SellerApplication::query()
            ->with(['user', 'reviewer'])
            ->latest()
            ->get();

        return view('admin.seller-applications.index', compact('applications'));
    }

    public function approve(Request $request, SellerApplication $sellerApplication): RedirectResponse
    {
        $this->authorizeAdmin($request);

        [$application, $setupUrl] = DB::transaction(function () use ($request, $sellerApplication): array {
            $application = SellerApplication::query()
                ->lockForUpdate()
                ->findOrFail($sellerApplication->id);

            abort_unless($application->status === 'pending', 409);

            $user = User::query()->firstOrCreate(
                ['email' => $application->email],
                [
                    'name' => $application->applicant_name,
                    'password' => Str::random(64),
                ],
            );

            if ($user->organizers()->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'This account already has an organizer profile.',
                ]);
            }

            $baseSlug = Str::slug($application->organization_name) ?: 'organizer';
            $slug = $baseSlug;

            if (Organizer::query()->where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(6));
            }

            Organizer::create([
                'user_id' => $user->id,
                'name' => $application->organization_name,
                'slug' => $slug,
                'contact_email' => $application->email,
                'contact_phone' => $application->phone,
                'status' => 'active',
                'commission_rate' => null,
            ]);

            $setupToken = $user->wasRecentlyCreated ? Str::random(64) : null;

            $application->update([
                'status' => 'approved',
                'user_id' => $user->id,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'account_setup_token_hash' => $setupToken === null ? null : hash('sha256', $setupToken),
                'account_setup_expires_at' => $setupToken === null ? null : now()->addDays(7),
            ]);

            $setupUrl = $setupToken === null
                ? null
                : URL::temporarySignedRoute(
                    'seller-account.setup',
                    now()->addDays(7),
                    ['application' => $application->id, 'token' => $setupToken],
                );

            return [$application->fresh(['user', 'reviewer']), $setupUrl];
        });

        Mail::to($application->email)->send(new SellerAccountSetup($application, $setupUrl));

        return back()->with('success', "Approved {$application->organization_name} and sent the access email.");
    }

    public function resendSetup(Request $request, SellerApplication $sellerApplication): RedirectResponse
    {
        $this->authorizeAdmin($request);

        [$application, $setupUrl] = DB::transaction(function () use ($sellerApplication): array {
            $application = SellerApplication::query()
                ->lockForUpdate()
                ->findOrFail($sellerApplication->id);

            abort_unless(
                $application->status === 'approved' && $application->account_setup_token_hash !== null,
                409,
            );

            $setupToken = Str::random(64);
            $application->update([
                'account_setup_token_hash' => hash('sha256', $setupToken),
                'account_setup_expires_at' => now()->addDays(7),
            ]);

            $setupUrl = URL::temporarySignedRoute(
                'seller-account.setup',
                now()->addDays(7),
                ['application' => $application->id, 'token' => $setupToken],
            );

            return [$application->fresh(['user', 'reviewer']), $setupUrl];
        });

        Mail::to($application->email)->send(new SellerAccountSetup($application, $setupUrl));

        return back()->with('success', "Resent the seller account setup email to {$application->email}.");
    }

    public function reject(Request $request, SellerApplication $sellerApplication): RedirectResponse
    {
        $this->authorizeAdmin($request);

        abort_unless($sellerApplication->status === 'pending', 409);

        $sellerApplication->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Rejected {$sellerApplication->organization_name}.");
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }
}
