<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use App\Models\MarketplaceCategory;
use App\Models\MarketplacePost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceCategorySuggestTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Division $division;
    protected District $district;
    protected Upazila $upazila;
    protected MarketplaceCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Create user
        $this->user = User::factory()->create([
            'user_type' => 'customer',
            'phone' => '01712345678',
        ]);

        // Geography data
        $this->division = Division::create(['name' => 'Dhaka']);
        $this->district = District::create(['name' => 'Dhaka', 'division_id' => $this->division->id]);
        $this->upazila = Upazila::create(['name' => 'Dhanmondi', 'district_id' => $this->district->id]);

        // Initial Category
        $this->category = MarketplaceCategory::create([
            'name' => 'Electronics',
        ]);
    }

    public function test_marketplace_ad_creation_page_loads()
    {
        $response = $this->actingAs($this->user)->get('/marketplace/create');
        $response->assertStatus(200);
    }

    public function test_can_post_ad_with_existing_category()
    {
        $response = $this->actingAs($this->user)->post('/marketplace', [
            'category_id' => $this->category->id,
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'title' => 'iPhone 15 Pro Max',
            'description' => 'Brand new conditions.',
            'price' => 120000,
            'type' => 'sell',
            'images' => [UploadedFile::fake()->image('iphone.jpg')],
        ]);

        $response->assertRedirect('/marketplace');
        $this->assertDatabaseHas('marketplace_posts', [
            'title' => 'iPhone 15 Pro Max',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_post_ad_with_newly_suggested_category()
    {
        $this->assertDatabaseMissing('marketplace_categories', [
            'name' => 'Books & Hobbies',
        ]);

        $response = $this->actingAs($this->user)->post('/marketplace', [
            'category_id' => 'other',
            'new_category' => 'Books & Hobbies',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'title' => 'Harry Potter Set',
            'description' => 'Full hardcover collection.',
            'price' => 3500,
            'type' => 'sell',
            'images' => [UploadedFile::fake()->image('books.jpg')],
        ]);

        $response->assertRedirect('/marketplace');

        $this->assertDatabaseHas('marketplace_categories', [
            'name' => 'Books & Hobbies',
        ]);

        $newCategory = MarketplaceCategory::where('name', 'Books & Hobbies')->first();
        $this->assertNotNull($newCategory);

        $this->assertDatabaseHas('marketplace_posts', [
            'title' => 'Harry Potter Set',
            'category_id' => $newCategory->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_new_category_is_required_if_other_is_selected()
    {
        $response = $this->actingAs($this->user)->post('/marketplace', [
            'category_id' => 'other',
            'new_category' => '',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'title' => 'Harry Potter Set',
            'description' => 'Full hardcover collection.',
            'price' => 3500,
            'type' => 'sell',
            'images' => [UploadedFile::fake()->image('books.jpg')],
        ]);

        $response->assertSessionHasErrors(['new_category']);
    }
}
