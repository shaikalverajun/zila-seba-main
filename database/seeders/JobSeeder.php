<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobCategory;
use App\Models\JobPost;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['IT & Software', 'Marketing', 'Healthcare', 'Education'];
        $district = District::first();
        $upazila = Upazila::where('district_id', $district->id)->first();

        foreach ($categories as $cat) {
            $category = JobCategory::create([
                'name' => $cat,
                'slug' => Str::slug($cat)
            ]);

            for ($i = 1; $i <= 2; $i++) {
                JobPost::create([
                    'user_id' => \App\Models\User::first()->id ?? 1,
                    'job_category_id' => $category->id,
                    'district_id' => $district->id,
                    'upazila_id' => $upazila->id,
                    'title' => "Senior {$cat} Professional {$i}",
                    'slug' => Str::slug("Senior {$cat} Professional {$i}"),
                    'company_name' => "Global Tech Solution {$i}",
                    'company_website' => 'https://example.com',
                    'employment_status' => 'Full-time',
                    'description' => "<p>We are looking for a dedicated professional to join our growing team.</p>",
                    'requirements' => "<p>At least 3 years of experience and a relevant degree.</p>",
                    'salary_range' => '30,000 - 50,000 BDT',
                    'application_deadline' => now()->addDays(20),
                    'status' => 'published'
                ]);
            }
        }
    }
}
