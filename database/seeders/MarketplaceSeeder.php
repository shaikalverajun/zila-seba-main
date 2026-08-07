<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MarketplaceCategory;
use App\Models\MarketplacePost;
use App\Models\MarketplaceImage;
use App\Models\User;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'icon' => '📱'],
            ['name' => 'Vehicles', 'icon' => '🚗'],
            ['name' => 'Property', 'icon' => '🏠'],
            ['name' => 'Home Appliances', 'icon' => '🧺'],
        ];

        $user = User::first();
        $district = District::first();
        $upazila = Upazila::where('district_id', $district->id)->first();

        foreach ($categories as $cat) {
            $category = MarketplaceCategory::create([
                'name' => $cat['name'],
                'icon' => $cat['icon']
            ]);

            for ($i = 1; $i <= 2; $i++) {
                $post = MarketplacePost::create([
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'upazila_id' => $upazila->id,
                    'title' => "Gently Used {$cat['name']} Item {$i}",
                    'description' => "Selling my {$cat['name']} item. It is in great condition and well-maintained. Contact for more details.",
                    'price' => rand(1000, 20000),
                    'type' => 'sell',
                    'status' => 'active'
                ]);

                MarketplaceImage::create([
                    'marketplace_post_id' => $post->id,
                    'image_path' => 'marketplace/sample.jpg'
                ]);
            }
        }
    }
}
