<?php

namespace Tests\Feature;

use App\Mail\SellerAccountSetup;
use App\Models\SellerApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SellerApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_application_is_saved_without_creating_an_account(): void
    {
        $response = $this->post(route('seller-applications.store'), $this->applicationDetails());

        $response->assertRedirect(route('seller-applications.create'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('seller_applications', [
            'email' => 'host@example.com',
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_seller_application_requires_all_contact_and_event_details(): void
    {
        $response = $this->post(route('seller-applications.store'), []);

        $response->assertSessionHasErrors([
            'applicant_name',
            'organization_name',
            'email',
            'phone',
            'social_handle',
            'event_description',
        ]);
        $this->assertDatabaseCount('seller_applications', 0);
    }

    public function test_seller_applications_admin_pages_are_not_accessible_from_web_app(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get('/admin/seller-applications')
            ->assertNotFound();
    }

    public function test_non_admin_cannot_review_seller_applications_via_api(): void
    {
        $user = User::factory()->create();
        SellerApplication::factory()->create();
        $token = $user->createToken('web-user', ['organizer'])->plainTextToken;

        $this->withToken($token)
            ->getJson(route('api.admin.seller-applications.index'))
            ->assertForbidden();
    }

    public function test_approving_an_application_creates_seller_access_and_sends_a_setup_link(): void
    {
        $admin = $this->makeAdmin();
        $token = $admin->createToken('admin-app', ['admin'])->plainTextToken;
        $application = SellerApplication::factory()->create();
        Mail::fake();

        $response = $this->withToken($token)
            ->postJson(route('api.admin.seller-applications.approve', $application));

        $response->assertOk();
        $application->refresh();
        $user = User::findOrFail($application->user_id);

        $this->assertSame('approved', $application->status);
        $this->assertSame($admin->id, $application->reviewed_by);
        $this->assertNotNull($application->account_setup_token_hash);
        $this->assertDatabaseHas('organizers', [
            'user_id' => $user->id,
            'name' => $application->organization_name,
            'status' => 'active',
            'commission_rate' => null,
        ]);

        $setupUrl = null;
        Mail::assertSent(SellerAccountSetup::class, function (SellerAccountSetup $mail) use (&$setupUrl): bool {
            $setupUrl = $mail->setupUrl;

            return $setupUrl !== null;
        });

        $this->assertNotNull($setupUrl);
        $this->get($setupUrl)->assertOk();
        $this->post($setupUrl, [
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('organizer.dashboard'));

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertNull($application->fresh()->account_setup_token_hash);
        $this->get($setupUrl)->assertNotFound();
    }

    public function test_rejecting_an_application_does_not_create_a_seller_account(): void
    {
        $admin = $this->makeAdmin();
        $token = $admin->createToken('admin-app', ['admin'])->plainTextToken;
        $application = SellerApplication::factory()->create();

        $this->withToken($token)
            ->postJson(route('api.admin.seller-applications.reject', $application))
            ->assertOk();

        $this->assertDatabaseHas('seller_applications', [
            'id' => $application->id,
            'status' => 'rejected',
        ]);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('organizers', 0);
    }

    public function test_admin_can_resend_an_expired_seller_setup_link(): void
    {
        $admin = $this->makeAdmin();
        $token = $admin->createToken('admin-app', ['admin'])->plainTextToken;
        $application = SellerApplication::factory()->create();
        Mail::fake();

        $this->withToken($token)
            ->postJson(route('api.admin.seller-applications.approve', $application))
            ->assertOk();
        $application->refresh();

        $expiredSetupUrl = null;
        Mail::assertSent(SellerAccountSetup::class, function (SellerAccountSetup $mail) use (&$expiredSetupUrl): bool {
            $expiredSetupUrl = $mail->setupUrl;

            return true;
        });

        $application->update(['account_setup_expires_at' => now()->subMinute()]);
        $this->get($expiredSetupUrl)->assertNotFound();

        $this->withToken($token)
            ->postJson(route('api.admin.seller-applications.resend-setup', $application))
            ->assertOk();

        $replacementSetupUrl = null;
        Mail::assertSent(SellerAccountSetup::class, function (SellerAccountSetup $mail) use ($expiredSetupUrl, &$replacementSetupUrl): bool {
            if ($mail->setupUrl !== $expiredSetupUrl) {
                $replacementSetupUrl = $mail->setupUrl;

                return true;
            }

            return false;
        });

        $this->assertNotNull($replacementSetupUrl);
        $this->get($expiredSetupUrl)->assertNotFound();
        $this->get($replacementSetupUrl)->assertOk();
        $this->assertTrue($application->fresh()->account_setup_expires_at->isFuture());
    }

    public function test_legacy_registration_url_leads_to_seller_application(): void
    {
        $this->get(route('register'))
            ->assertRedirect(route('seller-applications.create'));
    }

    /**
     * @return array<string, string>
     */
    private function applicationDetails(): array
    {
        return [
            'applicant_name' => 'Chanda Mwewa',
            'organization_name' => 'Lusaka Live',
            'email' => 'host@example.com',
            'phone' => '+260977123456',
            'social_handle' => '@lusakalive',
            'event_description' => 'We host live music events for around 300 guests.',
        ];
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }
}
