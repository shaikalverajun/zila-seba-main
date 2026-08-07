<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\User;
use App\Models\District;
use App\Models\Upazila;

class BloodSeeder extends Seeder
{
    public function run(): void
    {
        $district = District::first();
        $upazila = Upazila::where('district_id', $district->id)->first();
        $users = User::take(5)->get();

        $groups = ['A+', 'B+', 'O+', 'AB+'];

        foreach ($users as $index => $user) {
            Donor::create([
                'user_id' => $user->id,
                'blood_group' => $groups[$index % 4],
                'upazila_id' => $upazila->id,
                'last_donation_date' => now()->subMonths(rand(4, 12)),
                'is_phone_hidden' => false,
                'status' => 'available',
            ]);
        }

        BloodRequest::create([
            'user_id' => $users->first()->id,
            'blood_group' => 'O+',
            'upazila_id' => $upazila->id,
            'hospital_name' => 'City General Hospital',
            'contact_phone' => '01700000000',
            'urgency' => 'critical',
            'status' => 'open'
        ]);
    }
}
