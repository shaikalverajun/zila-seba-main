<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Division;
use App\Models\Notice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_notices_page_loads_successfully_with_district_notice(): void
    {
        $division = Division::create(['name' => 'Dhaka', 'bn_name' => 'ঢাকা']);
        $district = District::create(['division_id' => $division->id, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা']);

        Notice::create([
            'division_id' => $division->id,
            'district_id' => $district->id,
            'title' => 'District Announcement',
            'content' => 'This is a test announcement for the district.',
            'is_important' => true,
        ]);

        $response = $this->get('/notices');

        $response->assertStatus(200);
        $response->assertSee('District Announcement');
        $response->assertSee('Dhaka');
    }

    public function test_notices_page_loads_successfully_with_global_notice(): void
    {
        // Create a notice where division_id, district_id, upazila_id are null (Global Notice)
        Notice::create([
            'title' => 'Global Announcement',
            'content' => 'This is a test global announcement.',
            'is_important' => false,
        ]);

        $response = $this->get('/notices');

        $response->assertStatus(200);
        $response->assertSee('Global Announcement');
        $response->assertSee('All Districts');
    }
}
