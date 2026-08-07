<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notice;
use App\Models\District;
use App\Models\Upazila;
use App\Models\Division;
use App\Models\NoticeCategory;
use Illuminate\Support\Str;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate existing notices
        Notice::query()->delete();
        NoticeCategory::query()->delete();

        // Create some categories
        $categories = [
            'project' => ['name' => 'Project', 'icon' => 'briefcase', 'color' => 'blue'],
            'education' => ['name' => 'Education', 'icon' => 'academic-cap', 'color' => 'emerald'],
            'government' => ['name' => 'Government', 'icon' => 'building-library', 'color' => 'rose'],
        ];

        $categoryIds = [];
        foreach ($categories as $key => $cat) {
            $createdCat = NoticeCategory::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'color' => $cat['color']
            ]);
            $categoryIds[$key] = $createdCat->id;
        }

        $district = District::where('name', 'Gazipur')->first() ?? District::first();
        if (!$district) {
            $district = District::create(['name' => 'Gazipur', 'division_id' => 1]);
        }
        $division = Division::find($district->division_id);
        $upazila = Upazila::where('district_id', $district->id)->where('name', 'Kaliakair')->first() ?? Upazila::where('district_id', $district->id)->first();
        if (!$upazila) {
            $upazila = Upazila::create(['name' => 'Kaliakair', 'district_id' => $district->id]);
        }

        $notices = [
            [
                'title' => 'পরিষ্কার-পরিচ্ছন্নতা অভিযান কর্মসূচি',
                'category_key' => 'project',
                'content' => 'আগামী ৩০ মে, ২০২৬ তারিখে কালিয়াকৈরের উপজেলা বিভিন্ন এলাকাও পরিষ্কার-পরিচ্ছন্নতা অভিযান পরিচালনা করা হবে। সকলের অংশগ্রহণ কাম্য।',
                'created_at' => '2026-05-26 10:00:00',
            ],
            [
                'title' => 'ডিজিটাল দক্ষতা উন্নয়ন প্রশিক্ষণ কর্মশালা',
                'category_key' => 'education',
                'content' => 'তরুণদের জন্য ডিজিটাল দক্ষতা উন্নয়ন বিষয়ক ৩ দিনব্যাপী প্রশিক্ষণ কর্মশালার আয়োজন করা হয়েছে। আগ্রহীরা নির্ধারিত সময়ে নিবন্ধন করুন।',
                'created_at' => '2026-05-26 11:30:00',
            ],
            [
                'title' => 'ঈদুল আযহা উপলক্ষে ছুটির ঘোষণা',
                'category_key' => 'government',
                'content' => 'ঈদুল আযহা উপলক্ষে উপজেলা প্রশাসনের সকল দফতর আগামী ৮ জুন থেকে ১২ জুন, ২০২৬ পর্যন্ত বন্ধ থাকবে।',
                'created_at' => '2026-05-23 09:15:00',
            ]
        ];

        foreach ($notices as $noticeData) {
            Notice::create([
                'division_id' => $division->id ?? null,
                'district_id' => $district->id ?? null,
                'upazila_id' => $upazila->id ?? null,
                'title' => $noticeData['title'],
                'notice_category_id' => $categoryIds[$noticeData['category_key']] ?? null,
                'content' => $noticeData['content'],
                'is_important' => true,
                'created_at' => $noticeData['created_at'],
            ]);
        }
    }
}
