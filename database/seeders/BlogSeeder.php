<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\District;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Local News', 'Success Stories', 'Events', 'Travel'];
        $district = District::first();

        foreach ($categories as $cat) {
            $category = BlogCategory::create([
                'name' => $cat,
                'slug' => Str::slug($cat)
            ]);

            for ($i = 1; $i <= 2; $i++) {
                $title = "Interesting {$cat} from our District {$i}";
                BlogPost::create([
                    'category_id' => $category->id,
                    'user_id' => \App\Models\User::first()->id ?? 1,
                    'district_id' => $district->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'content' => "This is a detailed article about {$title}. We are covering the latest happenings and inspiring stories from within the heart of our community.",
                    'featured_image' => 'blog/sample.jpg',
                    'status' => 'published'
                ]);
            }
        }
    }
}
