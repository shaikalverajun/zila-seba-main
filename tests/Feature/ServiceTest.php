<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use App\Models\ServiceCategory;
use App\Models\ServiceEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_page_loads_successfully_and_renders_provider_details(): void
    {
        // Create location entities
        $division = Division::create(['name' => 'Dhaka', 'bn_name' => 'ঢাকা']);
        $district = District::create(['division_id' => $division->id, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা']);
        $upazila = Upazila::create(['district_id' => $district->id, 'name' => 'Mirpur', 'bn_name' => 'মিরপুর']);

        // Create category
        $category = ServiceCategory::create([
            'name' => 'Plumber Service',
            'slug' => 'plumber-service',
            'icon' => '🔧',
        ]);

        // Create service provider entry
        ServiceEntry::create([
            'category_id' => $category->id,
            'division_id' => $division->id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'name' => 'Quick Fix Plumbers',
            'contact_person' => 'John Doe',
            'phone' => '01711122233',
            'alt_phone' => '01799887766',
            'address' => 'Mirpur-10, Dhaka',
            'description' => 'We offer the best plumbing services in Dhaka city.',
            'is_verified' => true,
            'status' => 'approved',
        ]);

        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Quick Fix Plumbers');
        $response->assertSee('John Doe');
        $response->assertSee('01711122233');
        $response->assertSee('01799887766');
        $response->assertSee('Mirpur-10, Dhaka');
        $response->assertSee('We offer the best plumbing services');
        $response->assertSee('Verified');
    }
}
