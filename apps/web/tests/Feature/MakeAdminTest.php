<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MakeAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_admin_account_with_interactively_set_password(): void
    {
        $password = 'Local-Test-Admin-94!';

        $this->artisan('oticket:make-admin ceo@oticket.store')
            ->expectsQuestion('Admin name', 'OTicket CEO')
            ->expectsQuestion('Admin password', $password)
            ->expectsQuestion('Confirm admin password', $password)
            ->assertExitCode(0);

        $admin = User::query()->where('email', 'ceo@oticket.store')->firstOrFail();

        $this->assertSame('OTicket CEO', $admin->name);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));
    }

    public function test_command_updates_existing_admin_account_password(): void
    {
        $password = 'Updated-Test-Admin-94!';
        $existingUser = User::factory()->create(['email' => 'ceo@oticket.store']);

        $this->artisan('oticket:make-admin ceo@oticket.store')
            ->expectsQuestion('Admin name', $existingUser->name)
            ->expectsQuestion('Admin password', $password)
            ->expectsQuestion('Confirm admin password', $password)
            ->assertExitCode(0);

        $existingUser->refresh();

        $this->assertTrue($existingUser->isAdmin());
        $this->assertTrue(Hash::check($password, $existingUser->password));
    }

    public function test_command_does_not_create_account_when_password_confirmation_mismatches(): void
    {
        $this->artisan('oticket:make-admin ceo@oticket.store')
            ->expectsQuestion('Admin name', 'OTicket CEO')
            ->expectsQuestion('Admin password', 'Local-Test-Admin-94!')
            ->expectsQuestion('Confirm admin password', 'Different-Test-Password-94!')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'ceo@oticket.store']);
    }

    public function test_admin_is_not_redirected_to_an_admin_dashboard_after_web_login(): void
    {
        $password = 'Login-Test-Admin-94!';
        $admin = User::factory()->create([
            'email' => 'ceo@oticket.store',
            'password' => $password,
            'onboarded_at' => now(),
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $this->post(route('login'), [
            'email' => 'ceo@oticket.store',
            'password' => $password,
        ])->assertRedirect(route('home'));
    }
}
