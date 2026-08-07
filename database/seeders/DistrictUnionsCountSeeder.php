<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictUnionsCountSeeder extends Seeder
{
    /**
     * Seed unions_count for all 64 districts of Bangladesh.
     * Source: Bangladesh Bureau of Statistics / Local Government Division
     */
    public function run(): void
    {
        $unionsData = [
            'Comilla'          => 192,
            'Feni'             => 43,
            'Brahmanbaria'     => 100,
            'Rangamati'        => 50,
            'Noakhali'         => 87,
            'Chandpur'         => 88,
            'Lakshmipur'       => 58,
            'Chattogram'       => 191,
            'Coxsbazar'        => 71,
            'Khagrachhari'     => 38,
            'Bandarban'        => 31,
            'Sirajganj'        => 106,
            'Pabna'            => 79,
            'Bogura'           => 108,
            'Rajshahi'         => 72,
            'Natore'           => 65,
            'Joypurhat'        => 40,
            'Chapainawabganj'  => 49,
            'Naogaon'          => 99,
            'Jashore'          => 92,
            'Satkhira'         => 77,
            'Meherpur'         => 18,
            'Narail'           => 31,
            'Chuadanga'        => 35,
            'Kushtia'          => 67,
            'Magura'           => 37,
            'Khulna'           => 68,
            'Bagerhat'         => 75,
            'Jhenaidah'        => 67,
            'Jhalakathi'       => 30,
            'Patuakhali'       => 73,
            'Pirojpur'         => 53,
            'Barisal'          => 81,
            'Bhola'            => 65,
            'Barguna'          => 38,
            'Sylhet'           => 101,
            'Moulvibazar'      => 67,
            'Habiganj'         => 77,
            'Sunamganj'        => 88,
            'Narsingdi'        => 67,
            'Gazipur'          => 50,
            'Shariatpur'       => 64,
            'Narayanganj'      => 37,
            'Tangail'          => 115,
            'Kishoreganj'      => 108,
            'Manikganj'        => 65,
            'Dhaka'            => 129,
            'Munshiganj'       => 67,
            'Rajbari'          => 46,
            'Madaripur'        => 59,
            'Gopalganj'        => 67,
            'Faridpur'         => 79,
            'Panchagarh'       => 42,
            'Dinajpur'         => 130,
            'Lalmonirhat'      => 45,
            'Nilphamari'       => 53,
            'Gaibandha'        => 82,
            'Thakurgaon'       => 61,
            'Rangpur'          => 85,
            'Kurigram'         => 73,
            'Sherpur'          => 52,
            'Mymensingh'       => 146,
            'Jamalpur'         => 67,
            'Netrokona'        => 80,
        ];

        $updated = 0;
        foreach ($unionsData as $name => $count) {
            $rows = District::where('name', $name)->update(['unions_count' => $count]);
            $updated += $rows;
        }

        $this->command->info("Updated unions_count for {$updated} districts.");
    }
}
