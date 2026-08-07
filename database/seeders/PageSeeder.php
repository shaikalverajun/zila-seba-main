<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'status' => 'published',
                'content' => '
                    <div class="space-y-6">
                        <p class="text-lg">At <strong>Zila Seba</strong>, accessible from our portal, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by Zila Seba and how we use it.</p>
                        
                        <h3 class="text-2xl font-bold text-slate-800 mt-8">1. Information We Collect</h3>
                        <p>We collect information you provide directly to us when registering, posting in the marketplace, requesting blood, or applying for jobs. This may include:</p>
                        <ul class="list-disc pl-6 space-y-2 mt-4">
                            <li>Name, email address, phone number, and account credentials.</li>
                            <li>District, division, and sub-district (Upazila) location data.</li>
                            <li>Profile photographs, marketplace listings, and resume/CV text.</li>
                        </ul>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">2. How We Use Your Information</h3>
                        <p>We use the information we collect in various ways, including to:</p>
                        <ul class="list-disc pl-6 space-y-2 mt-4">
                            <li>Provide, operate, and maintain our community service platform.</li>
                            <li>Improve, personalize, and expand local marketplace operations.</li>
                            <li>Send urgent SMS alerts and notifications for blood donation matches.</li>
                            <li>Identify and prevent fraudulent activities or unauthorized listings.</li>
                        </ul>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">3. Security of Data</h3>
                        <p>The security of your personal data is important to us, but remember that no method of transmission over the Internet is 100% secure. While we strive to use commercially acceptable means to protect your Personal Data, we cannot guarantee its absolute security.</p>
                    </div>
                '
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'status' => 'published',
                'content' => '
                    <div class="space-y-6">
                        <p class="text-lg">Welcome to <strong>Zila Seba</strong>! These Terms of Service outline the rules and regulations for the use of our district-based community service platform.</p>
                        
                        <h3 class="text-2xl font-bold text-slate-800 mt-8">1. Acceptance of Terms</h3>
                        <p>By accessing this website, we assume you accept these terms and conditions. Do not continue to use Zila Seba if you do not agree to take all of the terms and conditions stated on this page.</p>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">2. User Accounts and Verification</h3>
                        <p>To access certain features (like listing a service, posting in the marketplace, or requesting blood), you must register an account. You are responsible for maintaining the confidentiality of your credentials and for all activities that occur under your account.</p>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">3. Content and Marketplace Policies</h3>
                        <ul class="list-disc pl-6 space-y-2 mt-4">
                            <li>All postings must represent authentic community services, donations, or products.</li>
                            <li>Moderators reserve the right to review, approve, edit, or delete any listing that violates district scoping rules or public safety guidelines.</li>
                            <li>Spamming, harassment, and listing of illegal goods are strictly prohibited.</li>
                        </ul>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">4. Limitation of Liability</h3>
                        <p>Zila Seba is a facilitator platform. We are not responsible for direct interactions, monetary transactions, or physical coordination between community members, including marketplace trade and blood donations.</p>
                    </div>
                '
            ],
            [
                'title' => 'Help Center',
                'slug' => 'help-center',
                'status' => 'published',
                'content' => '
                    <div class="space-y-6">
                        <p class="text-lg">Need assistance? The <strong>Zila Seba Help Center</strong> is designed to guide you through using the platform features to support your district.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-lg mb-2">🩸 Blood Donation</h4>
                                <p class="text-sm">Learn how to create a request, search for donors in your area, and set up your notification preferences to save lives.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-lg mb-2">🛒 Zila Hat & Marketplace</h4>
                                <p class="text-sm">Find instructions on setting up your merchant profile, posting items, managing active listings, and communicating with buyers.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-lg mb-2">👷 Expert Directory</h4>
                                <p class="text-sm">Find localized professionals (plumbers, doctors, electricians) verified by our district moderators.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-lg mb-2">🛡️ Account Moderation</h4>
                                <p class="text-sm">Understand our district scoping rules, why a post might be pending approval, and how to verify your status.</p>
                            </div>
                        </div>
                    </div>
                '
            ],
            [
                'title' => 'Frequently Asked Questions (FAQ)',
                'slug' => 'faq',
                'status' => 'published',
                'content' => '
                    <div class="space-y-8">
                        <div class="border-b border-slate-100 pb-6">
                            <h4 class="font-bold text-slate-800 text-lg mb-2">Q: Is Zila Seba free to use?</h4>
                            <p class="text-slate-600">A: Yes! Zila Seba is fully open-source and free for all community members to register, request blood, search for experts, and list marketplace items.</p>
                        </div>
                        <div class="border-b border-slate-100 pb-6">
                            <h4 class="font-bold text-slate-800 text-lg mb-2">Q: Who approves my marketplace and expert listings?</h4>
                            <p class="text-slate-600">A: Dedicated district moderators review every submission scoping within their district. You will receive an email and system notice once your listing is approved.</p>
                        </div>
                        <div class="border-b border-slate-100 pb-6">
                            <h4 class="font-bold text-slate-800 text-lg mb-2">Q: How can I register as a blood donor?</h4>
                            <p class="text-slate-600">A: Go to your Dashboard, navigate to the Blood Profile section, enter your blood type, eligibility details, and check the "Make active donor" box.</p>
                        </div>
                        <div class="border-b border-slate-100 pb-6">
                            <h4 class="font-bold text-slate-800 text-lg mb-2">Q: How do I assign myself to a different district?</h4>
                            <p class="text-slate-600">A: Click the District Selector button in the top navigation bar, select your Division, and choose your new local District. The site content will adapt immediately.</p>
                        </div>
                    </div>
                '
            ],
            [
                'title' => 'Support Page',
                'slug' => 'support',
                'status' => 'published',
                'content' => '
                    <div class="space-y-6">
                        <p class="text-lg">Have a question or facing an issue? Our support team is here to help you around the clock.</p>
                        
                        <div class="bg-emerald-50 border border-emerald-100 p-6 rounded-3xl mt-8">
                            <h4 class="font-bold text-emerald-800 text-lg mb-2">📞 Direct Helpline</h4>
                            <p class="text-emerald-700 text-sm">Call us directly at <strong>01700-000000</strong> (Toll-Free) for urgent blood request matching assistance or technical bugs.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-md mb-2">📧 Email Support</h4>
                                <p class="text-sm">Reach out to <a href="mailto:support@zilaseba.com" class="text-primary font-bold">support@zilaseba.com</a>. We respond to all queries within 12 hours.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl">
                                <h4 class="font-bold text-slate-800 text-md mb-2">🏢 District Moderator Offices</h4>
                                <p class="text-sm">Contact your regional representative at the local moderator center through `/district-panel` messaging.</p>
                            </div>
                        </div>
                    </div>
                '
            ],
            [
                'title' => 'Media Partner',
                'slug' => 'media-partner',
                'status' => 'published',
                'content' => '
                    <div class="space-y-6">
                        <p class="text-lg">Zila Seba collaborates closely with national and regional media outlets to disseminate critical community updates, blood donation drives, and local developmental achievements.</p>
                        
                        <h3 class="text-2xl font-bold text-slate-800 mt-8">Our Media Network</h3>
                        <p>We are proudly partnered with leading television networks, online news agencies, and local district journals across Bangladesh to keep everyone informed and connected.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl text-center">
                                <span class="text-3xl block mb-2">📺</span>
                                <h4 class="font-bold text-slate-800">TV Networks</h4>
                                <p class="text-xs text-slate-500 mt-2">Broadcast partners for local emergency and blood donation alerts.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl text-center">
                                <span class="text-3xl block mb-2">📰</span>
                                <h4 class="font-bold text-slate-800">Print Journals</h4>
                                <p class="text-xs text-slate-500 mt-2">Weekly regional news spreads detailing district developments.</p>
                            </div>
                            <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl text-center">
                                <span class="text-3xl block mb-2">🌐</span>
                                <h4 class="font-bold text-slate-800">Digital Blogs</h4>
                                <p class="text-xs text-slate-500 mt-2">Online portals tracking merchant applications and jobs.</p>
                            </div>
                        </div>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8">Media Kit & Press Queries</h3>
                        <p>Are you a journalist or news representative looking to report on district-level digital advancements, community resilience, or local economic boosts? Contact our media coordination desk at <a href="mailto:press@zilaseba.com" class="text-primary font-bold">press@zilaseba.com</a> to request high-resolution assets, official platform metrics, and coordinator interviews.</p>
                    </div>
                '
            ],
            [
                'title' => 'App Download',
                'slug' => 'app-download',
                'status' => 'published',
                'content' => '
                    <div class="space-y-8 text-center max-w-2xl mx-auto py-6">
                        <div class="space-y-3">
                            <span class="text-5xl block">📱</span>
                            <h2 class="text-3xl font-black text-slate-900">Get the Zila Seba App</h2>
                            <p class="text-slate-500 leading-relaxed">Stay connected with your local district, manage marketplace ads instantly, and receive high-priority local notifications directly on your Android device.</p>
                        </div>

                        <!-- Google Play Button -->
                        <div class="pt-4 flex justify-center">
                            <a href="https://play.google.com/store" target="_blank" class="inline-flex items-center bg-slate-900 hover:bg-slate-800 text-white rounded-3xl px-8 py-4 transition duration-300 shadow-xl shadow-slate-900/10 border-2 border-slate-950 scale-105 hover:scale-110">
                                <!-- Google Play Icon -->
                                <svg class="w-8 h-8 mr-4 text-white fill-current" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.222 9.374c1.037-.61 1.037-2.137 0-2.748L11.528 5.04 8.32 8l3.207 2.96zm-3.595 2.116L7.583 8.68 1.03 14.73c.201 1.029 1.36 1.61 2.303 1.055zM1 13.396V2.603L6.846 8zM1.03 1.27l6.553 6.05 3.044-2.81L3.333.215C2.39-.341 1.231.24 1.03 1.27"/>
                                </svg>
                                <div class="text-left leading-tight">
                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Get it on</p>
                                    <p class="text-lg font-black font-sans">Google Play</p>
                                </div>
                            </a>
                        </div>

                        <!-- Key App Features -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-12 border-t border-slate-100 text-left">
                            <div class="space-y-2">
                                <div class="text-xl">⚡</div>
                                <h4 class="font-bold text-slate-800">Instant SMS & Push</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Receive urgent blood donation matching alerts in your locality without any lag.</p>
                            </div>
                            <div class="space-y-2">
                                <div class="text-xl">📸</div>
                                <h4 class="font-bold text-slate-800">Quick Ad Posting</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Take photos of products or services on your phone and upload to Zila Hat directly.</p>
                            </div>
                            <div class="space-y-2">
                                <div class="text-xl">📶</div>
                                <h4 class="font-bold text-slate-800">Offline Services</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Access verified local plumbers, electricians, and emergency contacts offline.</p>
                            </div>
                        </div>
                    </div>
                '
            ]
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
