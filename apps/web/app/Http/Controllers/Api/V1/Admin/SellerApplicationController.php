<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SellerAccountSetup;
use App\Models\Organizer;
use App\Models\SellerApplication;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SellerApplicationController extends Controller
{
    public function index(): JsonResponse
    {
        $applications = SellerApplication::query()
            ->with(['user:id,name,email', 'reviewer:id,name,email'])
            ->latest()
            ->paginate(25);

        $applications->getCollection()->transform(fn (SellerApplication $application): array => $this->payload($application));

        return response()->json($applications);
    }

    public function approve(Request $request, SellerApplication $sellerApplication, AuditLogger $auditLogger): JsonResponse
    {
        $reviewer = $request->user();
        abort_unless($reviewer instanceof User, 401);

        [$application, $setupUrl] = DB::transaction(function () use ($request, $reviewer, $sellerApplication, $auditLogger): array {
            $application = SellerApplication::query()
                ->lockForUpdate()
                ->findOrFail($sellerApplication->id);

            abort_unless($application->status === 'pending', 409, 'This application has already been reviewed.');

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
                'reviewed_by' => $reviewer->id,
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

            $auditLogger->record($request, $reviewer, 'seller_application.approved', $application, [
                'organization_name' => $application->organization_name,
                'email' => $application->email,
            ]);

            return [$application->fresh(['user:id,name,email', 'reviewer:id,name,email']), $setupUrl];
        });

        Mail::to($application->email)->send(new SellerAccountSetup($application, $setupUrl));

        return response()->json([
            'message' => "Approved {$application->organization_name} and sent the access email.",
            'data' => $this->payload($application),
        ]);
    }

    public function resendSetup(Request $request, SellerApplication $sellerApplication, AuditLogger $auditLogger): JsonResponse
    {
        $reviewer = $request->user();
        abort_unless($reviewer instanceof User, 401);

        [$application, $setupUrl] = DB::transaction(function () use ($request, $reviewer, $sellerApplication, $auditLogger): array {
            $application = SellerApplication::query()
                ->lockForUpdate()
                ->findOrFail($sellerApplication->id);

            abort_unless(
                $application->status === 'approved' && $application->account_setup_token_hash !== null,
                409,
                'This application does not have a pending account setup.',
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

            $auditLogger->record($request, $reviewer, 'seller_application.setup_resent', $application, [
                'email' => $application->email,
            ]);

            return [$application->fresh(['user:id,name,email', 'reviewer:id,name,email']), $setupUrl];
        });

        Mail::to($application->email)->send(new SellerAccountSetup($application, $setupUrl));

        return response()->json([
            'message' => "Resent the seller account setup email to {$application->email}.",
            'data' => $this->payload($application),
        ]);
    }

    public function reject(Request $request, SellerApplication $sellerApplication, AuditLogger $auditLogger): JsonResponse
    {
        $reviewer = $request->user();
        abort_unless($reviewer instanceof User, 401);

        abort_unless($sellerApplication->status === 'pending', 409, 'This application has already been reviewed.');

        DB::transaction(function () use ($request, $reviewer, $sellerApplication, $auditLogger): void {
            $sellerApplication->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $auditLogger->record($request, $reviewer, 'seller_application.rejected', $sellerApplication, [
                'organization_name' => $sellerApplication->organization_name,
                'email' => $sellerApplication->email,
            ]);
        });

        return response()->json([
            'message' => "Rejected {$sellerApplication->organization_name}.",
            'data' => $this->payload($sellerApplication->fresh(['user:id,name,email', 'reviewer:id,name,email'])),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(SellerApplication $application): array
    {
        return [
            'id' => $application->id,
            'applicant_name' => $application->applicant_name,
            'organization_name' => $application->organization_name,
            'email' => $application->email,
            'phone' => $application->phone,
            'social_handle' => $application->social_handle,
            'event_description' => $application->event_description,
            'status' => $application->status,
            'has_pending_setup' => $application->status === 'approved' && $application->account_setup_token_hash !== null,
            'reviewed_at' => $application->reviewed_at?->toIso8601String(),
            'created_at' => $application->created_at?->toIso8601String(),
            'reviewer' => $application->reviewer ? [
                'id' => $application->reviewer->id,
                'name' => $application->reviewer->name,
                'email' => $application->reviewer->email,
            ] : null,
        ];
    }
}
