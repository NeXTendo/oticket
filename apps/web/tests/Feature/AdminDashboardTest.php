<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_is_not_accessible_from_the_public_web_app(): void
    {
        $this->get('/admin')->assertNotFound();

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertNotFound();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get('/admin')->assertNotFound();
    }
}
