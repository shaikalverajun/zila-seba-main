<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created_with_unit_value_and_unit_type(): void
    {
        $category = ProductCategory::create([
            'name' => 'Vegetables',
            'slug' => 'vegetables',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Fresh Potato',
            'slug' => 'fresh-potato',
            'base_price' => 120,
            'featured_image' => 'products/potato.jpg',
            'unit_value' => 2.5,
            'unit_type' => 'KG',
            'is_active' => true,
        ]);

        $this->assertEquals(2.5, $product->unit_value);
        $this->assertEquals('KG', $product->unit_type);

        $response = $this->get('/zila-hat');
        $response->assertStatus(200);
        $response->assertSee('Fresh Potato');
        $response->assertSee('2.5 KG');

        $responseDetail = $this->get('/zila-hat/fresh-potato');
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('2.5 KG');
    }
}
