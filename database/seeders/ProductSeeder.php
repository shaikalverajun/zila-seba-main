<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        ProductVariant::query()->delete();
        Product::query()->delete();
        ProductCategory::query()->delete();

        $categories = [
            ['name' => 'Local Handicrafts', 'icon' => '🎨'],
            ['name' => 'Fresh Organics', 'icon' => '🥦'],
            ['name' => 'Fashion & Textiles', 'icon' => '👕'],
            ['name' => 'Home Decor', 'icon' => '🏠'],
        ];

        foreach ($categories as $cat) {
            $category = ProductCategory::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
            ]);

            // Create products for each category
            for ($i = 1; $i <= 3; $i++) {
                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => "Premium {$cat['name']} Item {$i}",
                    'slug' => Str::slug("Premium {$cat['name']} Item {$i}"),
                    'description' => "This is a high-quality sample product from the {$cat['name']} category. Locally sourced and verified.",
                    'base_price' => rand(500, 5000),
                    'featured_image' => 'products/sample.jpg',
                    'is_featured' => rand(0, 1),
                    'is_active' => true,
                ]);

                // Add variants
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => strtoupper(Str::random(8)),
                    'price' => $product->base_price,
                    'stock' => 50,
                    'attributes' => ['Size' => 'Small / Single']
                ]);

                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => strtoupper(Str::random(8)),
                    'price' => $product->base_price + 200,
                    'stock' => 30,
                    'attributes' => ['Size' => 'Large / Family Pack']
                ]);
            }
        }
    }
}
