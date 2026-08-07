<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('faqs')->truncate();

        $faqs = [
            // Getting Started
            [
                'category' => 'general',
                'question' => 'Zila Seba কী?',
                'answer'   => 'Zila Seba হলো একটি জেলা-ভিত্তিক ডিজিটাল কমিউনিটি প্ল্যাটফর্ম। এখানে স্থানীয় ক্রেতা-বিক্রেতা, চাকরিপ্রার্থী, রক্তদাতা, বিশেষজ্ঞ সেবাদাতা এবং সরকারি নোটিশ একত্রে পাওয়া যায়।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'general',
                'question' => 'Zila Seba ব্যবহার কি বিনামূল্যে?',
                'answer'   => 'হ্যাঁ! ব্রাউজিং, কেনাকাটা, রক্তের অনুরোধ, চাকরির তালিকা এবং অধিকাংশ ফিচার সম্পূর্ণ বিনামূল্যে। মার্চেন্টরা শুধুমাত্র সম্পন্ন বিক্রয়ে একটি ছোট কমিশন দেন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Orders
            [
                'category' => 'marketplace',
                'question' => 'আমি কীভাবে আমার অর্ডার ট্র্যাক করবো?',
                'answer'   => 'Dashboard → My Orders-এ যান। প্রতিটি অর্ডারের রিয়েল-টাইম স্ট্যাটাস দেখা যাবে: Pending, Processing, Shipped, Delivered বা Cancelled।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'marketplace',
                'question' => 'অর্ডার দেওয়ার পর কি বাতিল করা যাবে?',
                'answer'   => 'মার্চেন্ট "Processing" মার্ক করার আগ পর্যন্ত অর্ডার বাতিল করা যাবে। একবার Processing শুরু হলে, আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Payments
            [
                'category' => 'payments',
                'question' => 'কোন কোন পেমেন্ট পদ্ধতি গ্রহণযোগ্য?',
                'answer'   => 'আমরা bKash, Nagad, Rocket, Visa, Mastercard এবং আরও অনেক পদ্ধতি গ্রহণ করি। সকল লেনদেন SSL এনক্রিপশনে সুরক্ষিত।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'payments',
                'question' => 'রিফান্ড কীভাবে পাবো?',
                'answer'   => 'ডেলিভারির ৪৮ ঘণ্টার মধ্যে অর্ডার আইডি ও সমস্যার বিবরণ সহ সাপোর্টে যোগাযোগ করুন। যাচাইয়ের পর ৩–৫ কার্যদিবসে রিফান্ড প্রক্রিয়া করা হয়।',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Merchant
            [
                'category' => 'merchant',
                'question' => 'কীভাবে মার্চেন্ট হবো?',
                'answer'   => 'লগইন করুন, তারপর Dashboard → Become a Merchant-এ যান। Merchant Guidelines পড়ুন ও সম্মতি দিন, দোকানের তথ্য ও NID পূরণ করুন। আবেদন ২৪–৪৮ ঘণ্টার মধ্যে রিভিউ করা হয়।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'merchant',
                'question' => 'মার্চেন্টরা পেআউট কখন পাবেন?',
                'answer'   => 'পেআউট প্রতি রবিবার ও বুধবার প্রক্রিয়া করা হয়। ন্যূনতম উত্তোলনের পরিমাণ ৳৫০০। অর্থ আপনার নিবন্ধিত মোবাইল ব্যাংকিং অ্যাকাউন্টে পাঠানো হয়।',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Safety
            [
                'category' => 'blood',
                'question' => 'মার্চেন্টরা কীভাবে যাচাই করা হয়?',
                'answer'   => 'প্রতিটি মার্চেন্ট আবেদন আমাদের টিম ম্যানুয়ালি রিভিউ করে। NID, যোগাযোগের তথ্য এবং দোকানের তথ্য যাচাইয়ের পরই মার্চেন্ট স্ট্যাটাস দেওয়া হয়।',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Account
            [
                'category' => 'account',
                'question' => 'পাসওয়ার্ড কীভাবে পরিবর্তন করবো?',
                'answer'   => 'Dashboard → Profile → Edit Profile-এ যান। Security সেকশন থেকে বর্তমান পাসওয়ার্ড দিয়ে নতুন পাসওয়ার্ড আপডেট করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'account',
                'question' => 'অ্যাকাউন্ট কীভাবে মুছে ফেলবো?',
                'answer'   => 'অ্যাকাউন্ট মুছে ফেলতে সরাসরি আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন। এটি একটি অপরিবর্তনীয় প্রক্রিয়া — সকল ডেটা, অর্ডার ও মার্চেন্ট রেকর্ড স্থায়ীভাবে মুছে যাবে।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('faqs')->insert($faqs);

        echo 'FAQs seeded successfully (' . count($faqs) . ' records).' . PHP_EOL;
    }
}
