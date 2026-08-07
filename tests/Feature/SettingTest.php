<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_get_and_set_helper_methods(): void
    {
        Setting::set('site_name', 'Test Zila Seba');
        $this->assertEquals('Test Zila Seba', Setting::get('site_name'));
        $this->assertEquals('Default Value', Setting::get('non_existent', 'Default Value'));
    }

    public function test_api_v1_settings_returns_all_settings(): void
    {
        Setting::set('site_name', 'Zila Seba Test API');
        Setting::set('support_email', 'support@example.com');

        $response = $this->getJson('/api/v1/settings');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'site_name' => 'Zila Seba Test API',
                    'support_email' => 'support@example.com',
                ]
            ]);
    }

    public function test_maintenance_mode_blocks_guests_but_allows_admins_and_auth_paths(): void
    {
        Setting::set('maintenance_mode', '1');

        // Guest requesting home page should get 503
        $response = $this->get('/');
        $response->assertStatus(503);

        // Guest requesting API settings should get 503
        $response = $this->getJson('/api/v1/settings');
        $response->assertStatus(503);

        // Guest requesting login should be allowed (200)
        $response = $this->get('/login');
        $response->assertStatus(200);

        // Admin requesting home page should be allowed (200)
        $admin = User::factory()->create([
            'email' => 'admin@admin.com',
            'user_type' => 'admin',
            'phone' => '01700000000',
        ]);
        $response = $this->actingAs($admin)->get('/');
        $response->assertStatus(200);
    }

    public function test_registration_toggle_blocks_registration_when_disabled(): void
    {
        Setting::set('enable_registrations', '0');

        // GET /register should redirect to login
        $response = $this->get('/register');
        $response->assertRedirect('/login');
        $response->assertSessionHas('error');

        // POST /register should be forbidden (403)
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01712345678',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertStatus(403);
    }

    public function test_registration_toggle_allows_registration_when_enabled(): void
    {
        Setting::set('enable_registrations', '1');

        // GET /register should load successfully
        $response = $this->get('/register');
        $response->assertStatus(200);

        // POST /register should succeed
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01712345678',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'user_type' => 'customer',
        ]);
    }
}
