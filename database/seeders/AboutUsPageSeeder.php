<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutUsPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert About Us page if it does not exist
        DB::table('pages')->updateOrInsert(
            ['slug' => 'about-us'],
            [
                'title' => 'About Us',
                'content' => '<h1>About Us</h1><p>Welcome to Zila Seba. This is a placeholder About Us page.</p>',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
?>
