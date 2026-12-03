<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_maintenance_mode_hides_the_public_site_but_not_the_admin(): void
    {
        $this->seed();
        $this->get('/')->assertOk();

        Setting::put(['maintenance_mode' => 'on', 'maintenance_message' => 'Back at noon']);
        $this->get('/')->assertStatus(503)->assertSee('Back at noon')->assertHeader('Retry-After');
        $this->get('/self-drive/')->assertStatus(503);
        $this->get('/admin/login')->assertOk();
        $this->get('/up')->assertOk();

        $admin = AdminUser::create(['name' => 'Ed', 'email' => 'ed@test.local', 'password' => Hash::make('a-long-password-1'), 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin, 'admin')->get('/')->assertOk()->assertSee('Maintenance mode is ON');

        Setting::put(['maintenance_mode' => null]);
        auth('admin')->logout();
        $this->get('/')->assertOk();
    }
}
