<?php

namespace Tests\Feature;

use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully_with_active_banners(): void
    {
        // Create an active banner
        $banner = Banner::create([
            'title' => 'Important Community Announcement',
            'image_path' => 'settings/test-banner.png',
            'link_url' => 'https://example.com/banner-link',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Important Community Announcement');
    }

    public function test_homepage_ignores_inactive_banners(): void
    {
        // Create an inactive banner
        $banner = Banner::create([
            'title' => 'Inactive Announcement',
            'image_path' => 'settings/test-banner-inactive.png',
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Inactive Announcement');
    }

    public function test_api_v1_banners_endpoint_returns_active_banners(): void
    {
        // Create an active banner
        Banner::create([
            'title' => 'API Test Banner',
            'image_path' => 'settings/api-banner.png',
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/v1/banners');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'title' => 'API Test Banner',
            ]);
    }
}
