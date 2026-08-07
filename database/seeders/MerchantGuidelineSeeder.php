<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MerchantGuideline;

class MerchantGuidelineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guidelines = [
            [
                'title' => 'Merchant Eligibility',
                'icon' => 'user',
                'content' => '<p>To register as a Zila Hat Merchant, you must meet the following criteria:</p><ul><li>Be a citizen of Bangladesh aged <strong>18 years</strong> or above.</li><li>Operate a physical shop, farm, craft center, or cottage industry within your selected district.</li><li>Have a valid Zila Seba user account with verified profile details.</li></ul>',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'Shop Verification Policy',
                'icon' => 'shield-check',
                'content' => '<p>To protect consumers and maintain trust, all vendor accounts undergo verification:</p><ul><li>Submit high-resolution color scans of your **National ID Card (NID)** (both front and back).</li><li>Providing a valid **Trade License** is highly recommended and fast-tracks the approval process.</li><li>Our district moderation team will audit and review submissions within <strong>48 to 72 hours</strong>.</li></ul>',
                'sort_order' => 20,
                'is_active' => true,
            ],
            [
                'title' => 'Product Listing Rules',
                'icon' => 'document-text',
                'content' => '<p>Maintain high listing quality by adhering to the following rules:</p><ul><li>Use clear, descriptive titles and set accurate prices in BDT.</li><li>Upload **real product images** showing the actual condition of the items. Internet stock pictures are discouraged.</li><li>Clearly mention stock availability and keep counts updated in the merchant panel.</li></ul>',
                'sort_order' => 30,
                'is_active' => true,
            ],
            [
                'title' => 'Prohibited Products Policy',
                'icon' => 'no-symbol',
                'content' => '<p>The following items are strictly banned from being listed on Zila Hat:</p><ul><li>Illegal substances, narcotics, weapons, or explosives.</li><li>Counterfeit, pirated, or replica luxury goods.</li><li>Expired foodstuffs, hazardous materials, or prescription drugs.</li><li>Any products that violate intellectual property, copyright, or local laws of Bangladesh.</li></ul>',
                'sort_order' => 40,
                'is_active' => true,
            ],
            [
                'title' => 'Order Management Rules',
                'icon' => 'shopping-bag',
                'content' => '<p>Efficient order fulfillment ensures a high vendor rating:</p><ul><li>Acknowledge and confirm new customer orders within **12 hours** of receipt.</li><li>Update order status tags (Confirmed, Shipped, Delivered) in real-time as you process delivery.</li><li>Notify the customer immediately if an item goes out of stock after order placement.</li></ul>',
                'sort_order' => 50,
                'is_active' => true,
            ],
            [
                'title' => 'Delivery & Fulfillment Guidelines',
                'icon' => 'truck',
                'content' => '<p>All deliveries must be safe, quick, and trackable:</p><ul><li>Pack goods securely using bubbles, cartons, or weather-proof bags to prevent damage.</li><li>Deliver goods using trusted local courier services or your own delivery agents.</li><li>Complete delivery within the timeframe promised to the customer at checkout.</li></ul>',
                'sort_order' => 60,
                'is_active' => true,
            ],
            [
                'title' => 'Return & Refund Policy',
                'icon' => 'arrow-path',
                'content' => '<p>Zila Hat guarantees buyer protection on incorrect or damaged items:</p><ul><li>Customers can file return/refund claims within **3 days** of delivery if items are incorrect, broken, or defective.</li><li>Merchants are obligated to communicate, investigate claims, and process refunds or replacements fairly.</li><li>Platform mediation is triggered if an agreement is not reached between buyer and merchant within 48 hours.</li></ul>',
                'sort_order' => 70,
                'is_active' => true,
            ],
            [
                'title' => 'Payment & Commission Policy',
                'icon' => 'banknotes',
                'content' => '<p>Withdrawals and fee deductions are managed directly via your account panel:</p><ul><li>Merchants can submit withdrawal requests for cleared earnings at any time.</li><li>Funds are disbursed via **bKash, Nagad, or Bank Transfer** within 24-48 business hours.</li><li>Zila Hat reserves the right to charge a standard marketplace commission (up to **5%**) on completed transactions.</li></ul>',
                'sort_order' => 80,
                'is_active' => true,
            ],
            [
                'title' => 'Account Suspension & Violation Policy',
                'icon' => 'exclamation-triangle',
                'content' => '<p>Account violations result in warning points or immediate ban:</p><ul><li>Shipping defective, counterfeit, or incorrect items to buyers.</li><li>Unusually high cancelation rates or delayed order processing.</li><li>Unprofessional conduct or fraudulent behavior.</li><li>Accumulating 3 warnings will result in permanent merchant account suspension and hold on payouts.</li></ul>',
                'sort_order' => 90,
                'is_active' => true,
            ],
            [
                'title' => 'Merchant Responsibilities',
                'icon' => 'user-group',
                'content' => '<p>Be an outstanding local business partner by committing to:</p><ul><li>Maintaining up-to-date contact numbers (Shop Phone and WhatsApp).</li><li>Responding to user messages, chats, and comments regarding listed items politely.</li><li>Adhering to Bangladesh consumer rights and fair trade regulations.</li></ul>',
                'sort_order' => 100,
                'is_active' => true,
            ],
            [
                'title' => 'Terms & Conditions',
                'icon' => 'clipboard-document-list',
                'content' => '<p>By applying to become a Zila Hat Merchant, you agree that:</p><ul><li>Zila Hat is a facilitator and is not directly responsible for merchant-buyer disputes outside the platform framework.</li><li>The platform reserves the right to adjust commission rates or update policies with a 14-day notice period.</li><li>You are solely responsible for taxes and local license renewals pertaining to your business.</li></ul>',
                'sort_order' => 110,
                'is_active' => true,
            ],
        ];

        foreach ($guidelines as $guideline) {
            MerchantGuideline::updateOrCreate(
                ['title' => $guideline['title']],
                $guideline
            );
        }
    }
}
