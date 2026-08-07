<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaticPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>1. Introduction</h2><p>Welcome to Zila Seba. We respect your privacy and are committed to protecting your personal data.</p><h2>2. Data We Collect</h2><p>We may collect, use, store and transfer different kinds of personal data about you.</p>',
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'content' => '<h2>1. Terms</h2><p>By accessing this website, you are agreeing to be bound by these website Terms and Conditions of Use.</p><h2>2. Disclaimer</h2><p>The materials on Zila Seba\'s web site are provided "as is".</p>',
            ],
            [
                'title' => 'Help Center',
                'slug' => 'help-center',
                'content' => '<h2>Welcome to the Help Center</h2><p>If you have any issues using Zila Seba, please browse our FAQ or contact our support team.</p>',
            ],
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'content' => '<h3>How do I apply to become a merchant?</h3><p>You can apply by going to your dashboard and clicking "Apply for Merchant".</p><h3>Is Zila Seba free?</h3><p>Yes, standard community services are free for all users.</p>',
            ],
            [
                'title' => 'Support',
                'slug' => 'support',
                'content' => '<h2>Contact Support</h2><p>For urgent inquiries, please call us at 01700-000000 or email support@zilaseba.com.</p>',
            ]
        ];

        foreach ($pages as $page) {
            DB::table('pages')->updateOrInsert(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
