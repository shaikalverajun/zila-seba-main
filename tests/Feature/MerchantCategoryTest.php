<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use App\Models\ProductCategory;
use App\Models\Merchant;
use App\Models\MerchantGuidelineVersion;
use App\Models\MerchantGuidelineAcceptance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MerchantCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Division $division;
    protected District $district;
    protected Upazila $upazila;
    protected ProductCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Create standard user
        $this->user = User::factory()->create([
            'user_type' => 'customer',
            'phone' => '01712345678',
        ]);

        // Accept latest guideline version to bypass guideline redirection
        $version = MerchantGuidelineVersion::create([
            'version' => 1,
            'changelog' => 'v1',
            'guidelines_snapshot' => [],
            'require_reacceptance' => false,
        ]);

        MerchantGuidelineAcceptance::create([
            'user_id' => $this->user->id,
            'version' => 1,
            'status' => 'accepted',
            'accepted_date' => now()->toDateString(),
            'accepted_time' => now()->toTimeString(),
        ]);

        // Create geographical data
        $this->division = Division::create(['name' => 'Dhaka']);
        $this->district = District::create(['name' => 'Dhaka', 'division_id' => $this->division->id]);
        $this->upazila = Upazila::create(['name' => 'Dhanmondi', 'district_id' => $this->district->id]);

        // Create initial category
        $this->category = ProductCategory::create([
            'name' => 'Electronics',
            'slug' => 'electronics'
        ]);
    }

    public function test_merchant_application_fails_without_category_or_suggestion()
    {
        $response = $this->actingAs($this->user)->post('/merchant/apply', $this->getValidFormData([
            'product_category_id' => '',
            'suggested_category' => '',
        ]));

        $response->assertSessionHasErrors(['product_category_id', 'suggested_category']);
    }

    public function test_merchant_application_succeeds_with_existing_category()
    {
        $response = $this->actingAs($this->user)->post('/merchant/apply', $this->getValidFormData([
            'product_category_id' => $this->category->id,
            'suggested_category' => '',
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('merchants', [
            'user_id' => $this->user->id,
            'product_category_id' => $this->category->id,
            'suggested_category' => null,
            'verification_status' => 'pending',
        ]);
    }

    public function test_merchant_application_succeeds_with_suggested_category()
    {
        $response = $this->actingAs($this->user)->post('/merchant/apply', $this->getValidFormData([
            'product_category_id' => '',
            'suggested_category' => 'Handmade Crafts',
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('merchants', [
            'user_id' => $this->user->id,
            'product_category_id' => null,
            'suggested_category' => 'Handmade Crafts',
            'verification_status' => 'pending',
        ]);

        // Category should NOT be created while application is pending
        $this->assertDatabaseMissing('product_categories', [
            'name' => 'Handmade Crafts',
        ]);
    }

    public function test_merchant_application_succeeds_without_payment_information()
    {
        $response = $this->actingAs($this->user)->post('/merchant/apply', $this->getValidFormData([
            'payment_method' => '',
            'payment_account_number' => '',
            'payment_account_name' => '',
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('merchants', [
            'user_id' => $this->user->id,
            'payment_method' => null,
            'payment_account_number' => null,
            'payment_account_name' => null,
            'verification_status' => 'pending',
        ]);
    }

    public function test_suggested_category_is_automatically_created_upon_verification()
    {
        // 1. Create a merchant application with a suggested category
        $merchant = Merchant::create([
            'user_id' => $this->user->id,
            'shop_name' => 'Crafty Shop',
            'shop_address' => 'Road 1',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'owner_name' => 'Craft Owner',
            'shop_phone' => '01712345678',
            'nid_number' => '123456789012',
            'nid_front_image' => 'front.jpg',
            'nid_back_image' => 'back.jpg',
            'payment_method' => 'Bkash',
            'payment_account_number' => '01712345678',
            'payment_account_name' => 'Owner Name',
            'suggested_category' => 'Organic Foods',
            'verification_status' => 'pending',
        ]);

        $this->assertDatabaseMissing('product_categories', [
            'name' => 'Organic Foods',
        ]);

        // 2. Change verification status to verified (simulating admin approval)
        $merchant->update([
            'verification_status' => 'verified',
        ]);

        // 3. Verify category is created and linked, and suggestion is cleared
        $this->assertDatabaseHas('product_categories', [
            'name' => 'Organic Foods',
            'slug' => 'organic-foods',
        ]);

        $newCategory = ProductCategory::where('name', 'Organic Foods')->first();
        $this->assertNotNull($newCategory);

        $merchant->refresh();
        $this->assertEquals($newCategory->id, $merchant->product_category_id);
        $this->assertNull($merchant->suggested_category);
    }

    public function test_payment_details_are_synchronized_upon_verification()
    {
        // Test bKash sync
        $merchantBkash = Merchant::create([
            'user_id' => $this->user->id,
            'shop_name' => 'Crafty Shop 1',
            'shop_address' => 'Road 1',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'owner_name' => 'Craft Owner',
            'shop_phone' => '01712345678',
            'nid_number' => '123456789012',
            'nid_front_image' => 'front.jpg',
            'nid_back_image' => 'back.jpg',
            'payment_method' => 'Bkash',
            'payment_account_number' => '01799999999',
            'payment_account_name' => 'Craft Owner',
            'verification_status' => 'pending',
        ]);
        $merchantBkash->update(['verification_status' => 'verified']);
        $merchantBkash->refresh();
        $this->assertEquals('01799999999', $merchantBkash->bkash_number);

        // Test Nagad sync
        $merchantNagad = Merchant::create([
            'user_id' => $this->user->id,
            'shop_name' => 'Crafty Shop 2',
            'shop_address' => 'Road 1',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'owner_name' => 'Craft Owner',
            'shop_phone' => '01712345678',
            'nid_number' => '123456789013',
            'nid_front_image' => 'front.jpg',
            'nid_back_image' => 'back.jpg',
            'payment_method' => 'Nagad',
            'payment_account_number' => '01788888888',
            'payment_account_name' => 'Craft Owner',
            'verification_status' => 'pending',
        ]);
        $merchantNagad->update(['verification_status' => 'verified']);
        $merchantNagad->refresh();
        $this->assertEquals('01788888888', $merchantNagad->nagad_number);

        // Test Bank sync
        $merchantBank = Merchant::create([
            'user_id' => $this->user->id,
            'shop_name' => 'Crafty Shop 3',
            'shop_address' => 'Road 1',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'owner_name' => 'Craft Owner',
            'shop_phone' => '01712345678',
            'nid_number' => '123456789014',
            'nid_front_image' => 'front.jpg',
            'nid_back_image' => 'back.jpg',
            'payment_method' => 'Bank',
            'payment_account_number' => '1234567890',
            'payment_account_name' => 'Sohag Bank Account',
            'verification_status' => 'pending',
        ]);
        $merchantBank->update(['verification_status' => 'verified']);
        $merchantBank->refresh();
        $this->assertStringContainsString('Sohag Bank Account', $merchantBank->bank_details);
        $this->assertStringContainsString('1234567890', $merchantBank->bank_details);
    }

    private function getValidFormData(array $overrides = []): array
    {
        return array_merge([
            'shop_name' => 'Karim Crafts',
            'shop_email' => 'karim@example.com',
            'product_category_id' => $this->category->id,
            'suggested_category' => '',
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'shop_address' => 'Dhanmondi, Road 15',
            'owner_name' => 'Karim Uddin',
            'shop_phone' => '01711223344',
            'owner_email' => 'owner@example.com',
            'nid_number' => '987654321012',
            'nid_front_image' => UploadedFile::fake()->image('nid_front.jpg'),
            'nid_back_image' => UploadedFile::fake()->image('nid_back.jpg'),
            'payment_method' => 'Bkash',
            'payment_account_number' => '01711223344',
            'payment_account_name' => 'Karim Uddin',
            'shop_description' => 'We sell handmade crafts.',
            'agree_terms' => '1',
        ], $overrides);
    }
}
