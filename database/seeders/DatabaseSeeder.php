<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Core Permissions & Admin
        $this->call([
            PermissionSeeder::class,
        ]);

        // Create Super Admin if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'phone' => '01700000000',
            ]
        );
        $admin->assignRole('super_admin');

        // 2. Geography
        $this->call([
            LocationSeeder::class,
        ]);

        // 3. District Moderators
        $this->call([
            ModeratorSeeder::class,
        ]);

        // 4. Resource Content
        $this->call([
            ProductSeeder::class,
            BloodSeeder::class,
            ServiceSeeder::class,
            NoticeSeeder::class,
            BlogSeeder::class,
            MarketplaceSeeder::class,
            JobSeeder::class,
        ]);
    }
}
