<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\ServiceEntry;
use App\Models\District;
use App\Models\Upazila;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        ServiceEntry::query()->delete();
        ServiceCategory::query()->delete();

        $categories = [
            ['name' => 'Medical Doctors', 'slug' => 'doctor'],
            ['name' => 'Emergency Ambulance', 'slug' => 'ambulance'],
            ['name' => 'Technical Experts', 'slug' => 'technician'],
            ['name' => 'Legal Services', 'slug' => 'lawyer'],
        ];

        $district = District::first();
        $upazila = Upazila::where('district_id', $district->id)->first();

        foreach ($categories as $cat) {
            $category = ServiceCategory::create($cat);

            for ($i = 1; $i <= 3; $i++) {
                ServiceEntry::create([
                    'category_id' => $category->id,
                    'district_id' => $district->id,
                    'upazila_id' => $upazila->id,
                    'name' => "Expert {$cat['name']} Specialist {$i}",
                    'description' => "Highly qualified professional providing top-notch services in the {$cat['name']} sector.",
                    'phone' => '0180000000' . $i,
                    'address' => 'Central Market Square',
                    'is_verified' => true
                ]);
            }
        }
    }
}
