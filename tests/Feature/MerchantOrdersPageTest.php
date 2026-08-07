<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantOrdersPageTest extends TestCase
{
    use RefreshDatabase;

    protected User $merchantUser;
    protected Merchant $merchant;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        // Create division, district, upazila
        $division = \App\Models\Division::create(['name' => 'Dhaka']);
        $district = \App\Models\District::create(['name' => 'Dhaka', 'division_id' => $division->id]);
        $upazila = \App\Models\Upazila::create(['name' => 'Dhanmondi', 'district_id' => $district->id]);

        // Create a merchant user
        $this->merchantUser = User::factory()->create([
            'user_type' => 'merchant',
            'phone' => '01711112222',
        ]);

        // Create the associated merchant profile
        $this->merchant = Merchant::create([
            'user_id' => $this->merchantUser->id,
            'shop_name' => 'Test Store',
            'shop_address' => 'Test Address',
            'owner_name' => 'Test Owner',
            'shop_phone' => '01711112222',
            'nid_number' => '123456789012',
            'payment_method' => 'Bkash',
            'payment_account_number' => '01711112222',
            'payment_account_name' => 'Test Owner',
            'division_id' => $division->id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'slug' => 'test-store',
            'verification_status' => 'verified',
        ]);

        $category = ProductCategory::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
        ]);

        // Create a product owned by this merchant
        $this->product = Product::create([
            'name' => 'Merchant Product',
            'slug' => 'merchant-product',
            'description' => 'Product description',
            'base_price' => 150,
            'user_id' => $this->merchantUser->id,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
    }

    /**
     * Test page access for merchant.
     */
    public function test_merchant_can_access_orders_page()
    {
        $order = Order::create([
            'user_id' => $this->merchantUser->id,
            'phone' => '01711112222',
            'shipping_address' => 'Test Address',
            'total_amount' => 150,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'price' => 150,
            'quantity' => 1,
        ]);

        $this->withoutExceptionHandling();

        try {
            $response = $this->actingAs($this->merchantUser)->get('/merchant/orders');
            $response->assertStatus(200);
        } catch (\Throwable $e) {
            echo "\n================= PRIMARY EXCEPTION =================\n";
            echo "CLASS: " . get_class($e) . "\n";
            echo "MESSAGE: " . $e->getMessage() . "\n";
            echo "FILE: " . $e->getFile() . " on line " . $e->getLine() . "\n";
            echo "TRACE: \n" . substr($e->getTraceAsString(), 0, 1500) . "\n";
            echo "=====================================================\n\n";
            throw $e;
        }
    }
}
