<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\District;
use App\Models\Upazila;
use App\Models\Division;
use App\Models\User;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
            'phone' => '01700000001',
        ]);

        $division = Division::first();
        $district = District::first();
        $upazila = Upazila::where('district_id', $district->id)->first();

        // 4 Mockup Events
        $mockEvents = [
            [
                'title' => 'Tech Innovation Summit 2024',
                'category_name' => 'Community Program',
                'description' => 'The largest gathering of tech innovators, startups, and investors in Bangladesh. Explore tech trends, AI advancements, and network with industry leaders.',
                'banner_image' => 'images/events/tech_summit.png',
                'event_date' => '2026-06-15',
                'event_time' => '09:00:00',
                'location_address' => 'Bashundhara Convention Center, Dhaka',
                'organizer_name' => 'Tech Bangladesh',
                'ticket_registration_link' => 'https://example.com/tech-summit',
                'status' => 'approved',
            ],
            [
                'title' => 'Rock Night Live in Dhaka',
                'category_name' => 'Local Festival',
                'description' => 'Experience the energy of live rock music featuring the best local bands and solo performers. Get ready for an unforgettable night of sound and lights!',
                'banner_image' => 'images/events/rock_concert.png',
                'event_date' => '2026-06-22',
                'event_time' => '18:00:00',
                'location_address' => 'Army Stadium, Dhaka',
                'organizer_name' => 'SoundWave Band',
                'ticket_registration_link' => 'https://example.com/rock-night',
                'status' => 'approved',
            ],
            [
                'title' => 'Dhaka Food Festival 2024',
                'category_name' => 'Local Festival',
                'description' => 'A culinary journey through the rich flavors of traditional and modern Bangladeshi cuisine. Enjoy street food stalls, live cooking stations, and gourmet desserts.',
                'banner_image' => 'images/events/food_festival.png',
                'event_date' => '2026-07-05',
                'event_time' => '11:00:00',
                'location_address' => 'Gulshan Youth Club, Dhaka',
                'organizer_name' => 'Food Lovers BD',
                'ticket_registration_link' => 'https://example.com/food-fest',
                'status' => 'approved',
            ],
            [
                'title' => 'Business Growth Workshop',
                'category_name' => 'Community Program',
                'description' => 'Learn actionable strategies to scale your business, manage sales funnels, and build high-performance teams from experienced corporate executives.',
                'banner_image' => 'images/events/business_workshop.png',
                'event_date' => '2026-07-12',
                'event_time' => '10:00:00',
                'location_address' => 'BRAC Center Auditorium, Dhaka',
                'organizer_name' => 'Business Builders BD',
                'ticket_registration_link' => 'https://example.com/business-workshop',
                'status' => 'approved',
            ]
        ];

        foreach ($mockEvents as $eventData) {
            $category = EventCategory::firstOrCreate(
                ['slug' => Str::slug($eventData['category_name'])],
                ['name' => $eventData['category_name']]
            );

            Event::updateOrCreate(
                ['slug' => Str::slug($eventData['title'])],
                [
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'title' => $eventData['title'],
                    'description' => $eventData['description'],
                    'banner_image' => $eventData['banner_image'],
                    'event_date' => $eventData['event_date'],
                    'event_time' => $eventData['event_time'],
                    'division_id' => $division->id ?? null,
                    'district_id' => $district->id ?? null,
                    'upazila_id' => $upazila->id ?? null,
                    'location_address' => $eventData['location_address'],
                    'organizer_name' => $eventData['organizer_name'],
                    'ticket_registration_link' => $eventData['ticket_registration_link'],
                    'status' => $eventData['status'],
                ]
            );
        }
    }
}
