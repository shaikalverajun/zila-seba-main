<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\District;
use Illuminate\Support\Facades\Hash;

class ModeratorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = District::limit(5)->get();

        foreach ($districts as $index => $district) {
            $slug = strtolower(str_replace(' ', '', $district->name));
            
            User::updateOrCreate(
                ['email' => "moderator_{$slug}@zila.com"],
                [
                    'name' => "{$district->name} Moderator",
                    'password' => Hash::make('password'),
                    'user_type' => 'moderator',
                    'district_id' => $district->id,
                    'phone' => '017' . sprintf('%08d', $index + 100),
                ]
            );
        }

        // Create a generic test moderator
        User::updateOrCreate(
            ['email' => 'mod@zila.com'],
            [
                'name' => 'Demo Moderator',
                'password' => Hash::make('password'),
                'user_type' => 'moderator',
                'district_id' => $districts->first()?->id ?? 1,
                'phone' => '01799999999',
            ]
        );
    }
}
