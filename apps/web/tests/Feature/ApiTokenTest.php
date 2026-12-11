<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class ApiTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_admin_credentials_issue_a_limited_expiring_token(): void
    {
        $password = 'Admin-Api-Test-724!';
        $admin = User::factory()->create([
            'email' => 'api-admin@example.test',
            'password' => $password,
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $response = $this->postJson('/api/v1/auth/token', [
            'email' => $admin->email,
            'password' => $password,
            'app' => 'admin',
            'device_name' => 'admin-app-test',
        ]);

        $response->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.is_admin', true)
            ->assertJsonStructure(['access_token', 'expires_at']);

        $token = PersonalAccessToken::query()->sole();
        $this->assertSame(['admin'], $token->abilities);
        $this->assertTrue($token->expires_at->isFuture());
    }

    public function test_wrong_credentials_return_401_without_creating_a_token(): void
    {
        $user = User::factory()->create([
            'email' => 'api-admin@example.test',
            'password' => 'Correct-Password-724!',
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'Incorrect-Password-724!',
            'app' => 'admin',
            'device_name' => 'admin-app-test',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'The provided credentials are invalid.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_non_admin_cannot_request_an_admin_token(): void
    {
        $user = User::factory()->create([
            'email' => 'organizer@example.test',
            'password' => 'Organizer-Password-724!',
        ]);

        $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'Organizer-Password-724!',
            'app' => 'admin',
            'device_name' => 'admin-app-test',
        ])->assertForbidden()
            ->assertJsonPath('message', 'This account cannot access that application.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
