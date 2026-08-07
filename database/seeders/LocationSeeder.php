<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to truncate safely
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }

        Division::truncate();
        District::truncate();
        Upazila::truncate();

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Helper function to extract data from PHPMyAdmin JSON export
        $extractData = function($json) {
            foreach ($json as $item) {
                if (isset($item['type']) && $item['type'] === 'table' && isset($item['data'])) {
                    return $item['data'];
                }
            }
            return $json;
        };

        // 1. Seed Divisions
        $divisionsJson = json_decode(File::get(database_path('data/divisions.json')), true);
        $divisionsData = $extractData($divisionsJson);
        
        foreach ($divisionsData as $item) {
            Division::create([
                'id' => $item['id'],
                'name' => $item['name'],
                'bn_name' => $item['bn_name'],
                'url' => $item['url'] ?? null,
            ]);
        }
        $this->command->info('Divisions seeded!');

        // 2. Seed Districts
        $districtsJson = json_decode(File::get(database_path('data/districts.json')), true);
        $districtsData = $extractData($districtsJson);

        foreach ($districtsData as $item) {
            District::create([
                'id' => $item['id'],
                'division_id' => $item['division_id'],
                'name' => $item['name'],
                'bn_name' => $item['bn_name'],
                'lat' => $item['lat'] ?? null,
                'lon' => $item['lon'] ?? null,
                'url' => $item['url'] ?? null,
            ]);
        }
        $this->command->info('Districts seeded!');

        // 3. Seed Upazilas
        $upazilasJson = json_decode(File::get(database_path('data/upazilas.json')), true);
        $upazilasData = $extractData($upazilasJson);

        foreach ($upazilasData as $item) {
            Upazila::create([
                'id' => $item['id'],
                'district_id' => $item['district_id'],
                'name' => $item['name'],
                'bn_name' => $item['bn_name'],
                'url' => $item['url'] ?? null,
            ]);
        }
        $this->command->info('Upazilas seeded!');
    }
}
