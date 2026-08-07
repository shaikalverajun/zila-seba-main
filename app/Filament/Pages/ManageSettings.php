<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Actions\Action;

class ManageSettings extends Page implements HasForms
{
    protected static string|\UnitEnum|null $navigationGroup = 'SYSTEM CONFIG';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-8-tooth';
    protected static ?int $navigationSort = 1;

                    use InteractsWithForms;
            protected static ?string $title = 'App Settings';
    protected string $view = 'filament.pages.manage-settings';

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && ($user->hasRole('super_admin') || $user->user_type === 'admin');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTestEmail')
                ->label('Send Test Email (টেস্ট ইমেইল পাঠান)')
                ->icon('heroicon-o-paper-airplane')
                ->color('success')
                ->form([
                    TextInput::make('test_email')
                        ->label('প্রাপকের ইমেইল ঠিকানা (Recipient Email)')
                        ->email()
                        ->default(fn () => auth()->user()?->email ?: 'admin@zilaseba.com')
                        ->required(),
                ])
                ->action(function (array $data) {
                    try {
                        $to = trim($data['test_email']);
                        
                        $resendKey = trim($this->data['resend_api_key'] ?? Setting::get('resend_api_key', env('RESEND_API_KEY')));
                        $mailDriver = trim($this->data['mail_mailer'] ?? Setting::get('mail_mailer', env('MAIL_MAILER', 'resend')));
                        $fromAddress = trim($this->data['mail_from_address'] ?? Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'info@zilaseba.com')));
                        $fromName = trim($this->data['mail_from_name'] ?? Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'Zila Seba BD')));

                        if (empty($resendKey) && $mailDriver === 'resend') {
                            throw new \Exception('Resend API Key পাওয়া যায়নি! অনুগ্রহ করে Resend API Key বসিয়ে Save Settings দিন।');
                        }

                        if ($mailDriver === 'resend') {
                            // Direct HTTP Request to Resend API for instant & accurate testing
                            $response = \Illuminate\Support\Facades\Http::withToken($resendKey)
                                ->post('https://api.resend.com/emails', [
                                    'from'    => "{$fromName} <{$fromAddress}>",
                                    'to'      => [$to],
                                    'subject' => '🚀 Zila Seba BD - Resend Email Test',
                                    'html'    => "
                                        <div style='font-family: Arial, sans-serif; padding: 24px; background-color: #f8fafc; border-radius: 16px; border: 1px solid #e2e8f0; max-width: 600px; margin: 0 auto;'>
                                            <div style='background-color: #059669; padding: 16px; border-radius: 12px; text-align: center; color: #ffffff; font-weight: bold; font-size: 18px;'>
                                                🎉 Zila Seba BD - Resend Email Test Successful!
                                            </div>
                                            <div style='padding: 20px 0; color: #334155; line-height: 1.6;'>
                                                <p>Hello,</p>
                                                <p>This test email was sent successfully using <strong>Resend API</strong> from the Zila Seba Admin Panel.</p>
                                                <div style='background: #f1f5f9; padding: 12px; border-radius: 8px; font-size: 13px; font-weight: bold; color: #0f172a;'>
                                                    • Sender: {$fromName} &lt;{$fromAddress}&gt;<br>
                                                    • Recipient: {$to}<br>
                                                    • Sent At: " . now()->format('d M, Y • h:i:s A') . "
                                                </div>
                                            </div>
                                            <p style='font-size: 11px; color: #94a3b8; text-align: center; margin-top: 20px;'>&copy; " . date('Y') . " Zila Seba BD Portal</p>
                                        </div>
                                    ",
                                ]);

                            if ($response->successful()) {
                                $msgId = $response->json('id');
                                Notification::make()
                                    ->title('Test email sent successfully!')
                                    ->body("Resend Message ID: {$msgId} — Sent to {$to}")
                                    ->success()
                                    ->send();
                            } else {
                                $errorMsg = $response->json('message') ?: $response->body();
                                throw new \Exception("Resend API Error: {$errorMsg}");
                            }
                        } else {
                            // SMTP Driver (smtp.resend.com)
                            if (empty($resendKey)) {
                                throw new \Exception('SMTP Password / Resend API Key পাওয়া যায়নি! অনুগ্রহ করে Resend API Key বসিয়ে Save Settings দিন।');
                            }
                            
                            config([
                                'mail.default' => 'smtp',
                                'mail.mailers.smtp.transport' => 'smtp',
                                'mail.mailers.smtp.host' => 'smtp.resend.com',
                                'mail.mailers.smtp.port' => 465,
                                'mail.mailers.smtp.encryption' => 'ssl',
                                'mail.mailers.smtp.username' => 'resend',
                                'mail.mailers.smtp.password' => $resendKey,
                                'mail.from.address' => $fromAddress,
                                'mail.from.name' => $fromName,
                            ]);

                            \Illuminate\Support\Facades\Mail::purge('smtp');

                            try {
                                \Illuminate\Support\Facades\Mail::raw(
                                    "Zila Seba BD - Resend SMTP Email Test Successful!\n\nSent to: {$to}\nFrom: {$fromName} <{$fromAddress}>\nSent at: " . now()->format('Y-m-d H:i:s A'),
                                    function ($message) use ($to, $fromAddress, $fromName) {
                                        $message->to($to)
                                                ->subject('Zila Seba BD - Resend SMTP Test')
                                                ->from($fromAddress, $fromName);
                                    }
                                );

                                Notification::make()
                                    ->title('Test email sent successfully via Resend SMTP!')
                                    ->body("Sent to {$to}")
                                    ->success()
                                    ->send();
                            } catch (\Throwable $smtpErr) {
                                // Smart fallback to Resend HTTP API if SMTP handshake / 535 fails
                                $fallbackResp = \Illuminate\Support\Facades\Http::withToken($resendKey)
                                    ->post('https://api.resend.com/emails', [
                                        'from'    => "{$fromName} <{$fromAddress}>",
                                        'to'      => [$to],
                                        'subject' => '🚀 Zila Seba BD - Resend API Fallback Test',
                                        'html'    => "<p>Sent successfully via Resend API Driver!</p>",
                                    ]);

                                if ($fallbackResp->successful()) {
                                    Notification::make()
                                        ->title('Email sent via Resend API Fallback!')
                                        ->body("SMTP port 465 error detected, but Resend API successfully delivered email to {$to}! Recommended: Change Mailer option to 'Resend API Driver'.")
                                        ->warning()
                                        ->persistent()
                                        ->send();
                                } else {
                                    $apiErr = $fallbackResp->json('message') ?: $fallbackResp->body();
                                    throw new \Exception("SMTP Error: " . $smtpErr->getMessage() . " | Resend API Error: {$apiErr}");
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Failed to send test email')
                            ->body($e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),
        ];
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        if (isset($settings['home_quick_services'])) {
            $settings['home_quick_services'] = json_decode($settings['home_quick_services'], true) ?: [];
        }
        if (isset($settings['about_us_partners'])) {
            $settings['about_us_partners'] = json_decode($settings['about_us_partners'], true) ?: [];
        }
        if (isset($settings['about_us_directors'])) {
            $settings['about_us_directors'] = json_decode($settings['about_us_directors'], true) ?: [];
        }
        if (isset($settings['app_download_stats'])) {
            $settings['app_download_stats'] = json_decode($settings['app_download_stats'], true) ?: [];
        }
        if (isset($settings['app_download_features'])) {
            $settings['app_download_features'] = json_decode($settings['app_download_features'], true) ?: [];
        }
        if (isset($settings['popup_notice_pages'])) {
            $settings['popup_notice_pages'] = json_decode($settings['popup_notice_pages'], true) ?: [];
        }
        
        $boolKeys = ['maintenance_mode', 'enable_registrations', 'greeting_card_enabled', 'popup_notice_enabled'];
        foreach ($boolKeys as $boolKey) {
            if (isset($settings[$boolKey])) {
                $settings[$boolKey] = filter_var($settings[$boolKey], FILTER_VALIDATE_BOOLEAN);
            }
        }

        if (empty($settings['mail_mailer'])) {
            $settings['mail_mailer'] = 'resend';
        }
        if (empty($settings['mail_from_address'])) {
            $settings['mail_from_address'] = 'info@zilaseba.com';
        }
        if (empty($settings['mail_from_name'])) {
            $settings['mail_from_name'] = 'Zila Seba BD';
        }

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('🚀 Resend API & Email SMTP Settings')
                    ->description('Configure Resend API Key or SMTP for system notifications, password resets, and verification emails.')
                    ->schema([
                        Select::make('mail_mailer')
                            ->label('Email Service Driver (Mailer)')
                            ->options([
                                'resend' => '🚀 Resend API Driver (resend/resend-laravel)',
                                'smtp'   => '📫 Resend SMTP (smtp.resend.com)',
                                'log'    => '📝 Log Only (Development Testing)',
                            ])
                            ->default('resend')
                            ->native(false)
                            ->required(),
                        TextInput::make('resend_api_key')
                            ->label('Resend API Key (re_...)')
                            ->password()
                            ->revealable()
                            ->placeholder('re_123456789_abcdefghijklmnopqrstuvwxyz')
                            ->helperText('Resend Dashboard (resend.com/api-keys) থেকে আপনার API Key টি কপি করে এখানে বসান।'),
                        TextInput::make('mail_from_address')
                            ->label('Sender Email (From Address)')
                            ->placeholder('onboarding@resend.dev')
                            ->default('onboarding@resend.dev')
                            ->helperText('টেস্টিং এর জন্য "onboarding@resend.dev" ব্যবহার করতে পারেন। কাস্টম ডোমেইন ডেলভারির জন্য আপনার ভেরিফাইড ইমেইল দিন।'),
                        TextInput::make('mail_from_name')
                            ->label('Sender Name (From Name)')
                            ->placeholder('Zila Seba BD')
                            ->default('Zila Seba BD'),
                    ])->columns(2),

                Section::make('General Information')
                    ->description('Basic information about the platform.')
                    ->schema([
                        TextInput::make('site_name')
                            ->required(),
                        Textarea::make('site_description')
                            ->rows(3),
                    ])->columns(2),

                Section::make('Branding')
                    ->description('Logos and icons for the website.')
                    ->schema([
                        FileUpload::make('site_logo')
                            ->image()
                            ->directory('settings')
                            ->label('Site Logo'),
                        FileUpload::make('site_favicon')
                            ->image()
                            ->directory('settings')
                            ->label('Favicon'),
                    ])->columns(2),

                Section::make('App Download Links')
                    ->description('Configure mobile app download links for Google Play Store & Apple App Store.')
                    ->schema([
                        TextInput::make('app_download_play_store_link')
                            ->url()
                            ->nullable()
                            ->placeholder('https://play.google.com/store/apps/details?id=com.zilaseba.app')
                            ->label('Google Play Store URL'),
                        TextInput::make('app_download_app_store_link')
                            ->url()
                            ->nullable()
                            ->placeholder('https://apps.apple.com/app/zila-seba/id123456789')
                            ->label('Apple App Store URL'),
                    ])->columns(2),

                Section::make('Social Media')
                    ->description('Connect your social profiles.')
                    ->schema([
                        TextInput::make('social_facebook')->url()->nullable()->label('Facebook URL'),
                        TextInput::make('social_twitter')->url()->nullable()->label('Twitter URL'),
                        TextInput::make('social_instagram')->url()->nullable()->label('Instagram URL'),
                        TextInput::make('social_linkedin')->url()->nullable()->label('LinkedIn URL'),
                        TextInput::make('app_download_link')->url()->nullable()->label('Legacy App Link'),
                        TextInput::make('app_store_link')->url()->nullable()->label('Legacy App Store Link'),
                    ])->columns(2),

                Section::make('Contact Details')
                    ->description('How users can reach support.')
                    ->schema([
                        TextInput::make('support_email')
                            ->email()
                            ->nullable(),
                        TextInput::make('support_phone'),
                        TextInput::make('support_telegram_url')
                            ->url()
                            ->nullable()
                            ->placeholder('https://t.me/zilaseba')
                            ->label('Support Telegram URL'),
                        TextInput::make('address')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Helicopter Service Settings')
                    ->description('Helpline links and numbers for the Helicopter Service Page.')
                    ->schema([
                        TextInput::make('helicopter_phone_number')
                            ->label('Helicopter Call Number')
                            ->placeholder('e.g., 01700000000'),
                        TextInput::make('helicopter_whatsapp_number')
                            ->label('Helicopter WhatsApp Number (with country code)')
                            ->placeholder('e.g., 8801700000000'),
                    ])->columns(2),

                Section::make('Merchant Support & Helpline')
                    ->description('Helpline details and social channels for the merchant dashboard support page.')
                    ->schema([
                        Select::make('support_status')
                            ->label('Support Status')
                            ->options([
                                'online' => 'Online',
                                'offline' => 'Offline',
                            ])
                            ->required(),
                        TextInput::make('support_response_time')
                            ->label('Response Time Banner Text'),
                        TextInput::make('support_schedule')
                            ->label('Support Schedule'),
                        TextInput::make('support_whatsapp_number')
                            ->label('WhatsApp Number'),
                        TextInput::make('support_whatsapp_btn_text')
                            ->label('WhatsApp Button Text'),
                        TextInput::make('support_phone_number')
                            ->label('Support Phone Number'),
                        TextInput::make('support_phone_btn_text')
                            ->label('Phone Button Text'),
                        TextInput::make('support_email_address')
                            ->email()
                            ->nullable()
                            ->label('Support Email Address'),
                        TextInput::make('support_email_btn_text')
                            ->label('Email Button Text'),
                        TextInput::make('support_facebook_url')
                            ->url()
                            ->nullable()
                            ->label('Support Facebook Page URL'),
                        TextInput::make('support_messenger_url')
                            ->url()
                            ->nullable()
                            ->label('Support Messenger URL'),
                        TextInput::make('support_instagram_url')
                            ->url()
                            ->nullable()
                            ->label('Support Instagram URL'),
                        TextInput::make('support_youtube_url')
                            ->url()
                            ->nullable()
                            ->label('Support YouTube URL'),
                        TextInput::make('support_telegram_url')
                            ->url()
                            ->nullable()
                            ->label('Support Telegram URL'),
                    ])->columns(2),

                Section::make('Maintenance Mode Settings')
                    ->description('Configure the maintenance page when Maintenance Mode is turned ON.')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Maintenance Mode ON/OFF'),
                        DateTimePicker::make('maintenance_end_time')
                            ->label('Reopen Date & Time')
                            ->placeholder('Select when the website should reopen')
                            ->required(fn ($get) => $get('maintenance_mode')),
                        TextInput::make('maintenance_title')
                            ->label('Maintenance Title')
                            ->placeholder('We\'ll Be Right Back!')
                            ->default('We\'ll Be Right Back!'),
                        Textarea::make('maintenance_message')
                            ->label('Maintenance Message')
                            ->rows(3)
                            ->placeholder('We are currently undergoing scheduled maintenance. Please check back soon.')
                            ->default('We are currently undergoing scheduled maintenance. Please check back soon.'),

                        TextInput::make('maintenance_contact_email')
                            ->email()
                            ->nullable()
                            ->label('Contact Email')
                            ->placeholder('support@zilaseba.com'),
                        TextInput::make('maintenance_contact_phone')
                            ->label('Contact Phone')
                            ->placeholder('017XXXXXXXX'),
                        TextInput::make('maintenance_support_link')
                            ->url()
                            ->nullable()
                            ->label('Support Link (e.g. WhatsApp, Messenger, Support Page)')
                            ->placeholder('https://t.me/zilaseba'),
                    ])->columns(2),

                Section::make('📢 Popup Notice Settings')
                    ->description('Show a modal popup notice when users visit the homepage or other pages.')
                    ->schema([
                        Toggle::make('popup_notice_enabled')
                            ->label('Enable Popup Notice')
                            ->helperText('Enable or disable the popup notice globally.')
                            ->live(onBlur: true),
                        Select::make('popup_notice_pages')
                            ->label('Show on Selected Pages')
                            ->options([
                                'all' => 'All Pages (সব পেজে)',
                                'home' => 'Homepage (হোমপেজ)',
                                'services' => 'Services Page (/services)',
                                'zila-hat' => 'Zila Hat / Shop Page (/zila-hat)',
                                'blood' => 'Blood Donation Page (/blood)',
                                'marketplace' => 'Marketplace Page (/marketplace)',
                                'jobs' => 'Jobs Portal Page (/jobs)',
                                'events' => 'Event Portal Page (/events)',
                                'info-bd' => 'Info BD Page (/info-bd)',
                                'blog' => 'Blog / News Page (/blog)',
                                'notices' => 'Notices Page (/notices)',
                                'help-center' => 'Help Center (/help-center)',
                                'greeting-card' => 'Greeting Card Page (/greeting-card)',
                            ])
                            ->multiple()
                            ->default(['home'])
                            ->required(fn ($get) => $get('popup_notice_enabled')),
                        TextInput::make('popup_notice_custom_paths')
                            ->label('Custom Page Paths (Optional)')
                            ->placeholder('e.g., /marketplace, /jobs')
                            ->helperText('কমা দিয়ে একাধিক কাস্টম পাথ দিতে পারেন (যেমন: /marketplace, /jobs)'),
                        Select::make('popup_notice_type')
                            ->label('Notice Type (Icon & Accent)')
                            ->options([
                                'info' => 'Info / Megaphone (Emerald)',
                                'warning' => 'Alert / Warning (Red/Orange)',
                                'offer' => 'Offer / Gift (Pink/Rose)',
                                'bell' => 'Notification / Bell (Blue/Indigo)'
                            ])
                            ->default('info')
                            ->required(fn ($get) => $get('popup_notice_enabled')),
                        TextInput::make('popup_notice_title')
                            ->label('Popup Notice Title')
                            ->placeholder('e.g., বিশেষ অফার! / জরুরি বিজ্ঞপ্তি')
                            ->required(fn ($get) => $get('popup_notice_enabled')),
                        Textarea::make('popup_notice_message')
                            ->label('Popup Notice Message / HTML')
                            ->rows(4)
                            ->placeholder('বিজ্ঞপ্তির বিস্তারিত বিবরণ এখানে লিখুন...')
                            ->required(fn ($get) => $get('popup_notice_enabled')),
                        TextInput::make('popup_notice_btn_text')
                            ->label('Action Button Text (Optional)')
                            ->placeholder('e.g., বিস্তারিত দেখুন / কেনাকাটা করুন (ফাঁকা রাখলে বাটন দেখাবে না)')
                            ->nullable(),
                        TextInput::make('popup_notice_btn_link')
                            ->label('Action Button Link (Optional)')
                            ->placeholder('e.g., /shop, /services or external URL')
                            ->nullable(),
                    ])->columns(2),

                Section::make('System Settings')
                    ->description('Control platform behavior.')
                    ->schema([
                        Toggle::make('enable_registrations')
                            ->label('Enable New User Registrations')
                            ->default(true),
                    ])->columns(2),

                Section::make('Statistics / Totals Override')
                    ->description('Provide custom stats numbers. If empty, the platform will dynamically calculate the values from the database.')
                    ->schema([
                        TextInput::make('stats_total_events')
                            ->numeric()
                            ->label('Total Events Override')
                            ->placeholder('e.g., 150'),
                        TextInput::make('stats_total_categories')
                            ->numeric()
                            ->label('Total Categories Override')
                            ->placeholder('e.g., 24'),
                        TextInput::make('stats_total_districts')
                            ->numeric()
                            ->label('Total Districts Override')
                            ->placeholder('e.g., 64'),
                    ])->columns(3),

                Section::make('Homepage Hero')
                    ->description('Content for the main homepage banner area.')
                    ->schema([
                        TextInput::make('home_hero_title')
                            ->label('Hero Title')
                            ->placeholder('Empowering Our Community Together'),
                        Textarea::make('home_hero_subtitle')
                            ->label('Hero Subtitle')
                            ->placeholder('Find blood donors, buy local products...'),
                        TextInput::make('home_hero_btn1_text')
                            ->label('Primary Button Text')
                            ->placeholder('Explore Zila Hat'),
                        TextInput::make('home_hero_btn1_link')
                            ->label('Primary Button Link')
                            ->placeholder('/zila-hat'),
                        TextInput::make('home_hero_btn2_text')
                            ->label('Secondary Button Text')
                            ->placeholder('Find Blood'),
                        TextInput::make('home_hero_btn2_link')
                            ->label('Secondary Button Link')
                            ->placeholder('/blood'),
                    ])->columns(2),

                Section::make('Homepage Quick Services')
                    ->description('The 4 quick service blocks below the hero banner.')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('home_quick_services')
                            ->label('Quick Services')
                            ->schema([
                                TextInput::make('icon')->required()->placeholder('e.g., 🩸'),
                                TextInput::make('name')->required()->placeholder('Blood Donation'),
                                TextInput::make('desc')->required()->label('Description')->placeholder('Save lives today'),
                                TextInput::make('link')->required()->placeholder('/blood'),
                                TextInput::make('color')->required()->placeholder('bg-red-50 text-red-600'),
                            ])
                            ->columns(5)
                            ->defaultItems(4)
                            ->maxItems(4)
                    ]),

                Section::make('Homepage CTA')
                    ->description('Expert Directory Call to Action section.')
                    ->schema([
                        TextInput::make('home_cta_title')
                            ->label('CTA Title')
                            ->placeholder('Find Trusted Local Experts'),
                        Textarea::make('home_cta_description')
                            ->label('CTA Description')
                            ->placeholder('Need an ambulance, a plumber...'),
                        TextInput::make('home_cta_btn_text')
                            ->label('CTA Button Text')
                            ->placeholder('Open Directory'),
                        TextInput::make('home_cta_btn_link')
                            ->label('CTA Button Link')
                            ->placeholder('/services'),
                    ])->columns(2),

                Section::make('Events Page Banners')
                    ->description('Upload custom banner images for the Events Index page.')
                    ->schema([
                        FileUpload::make('events_banner_1')
                            ->image()
                            ->directory('events')
                            ->label('Banner 1 (Tech summit / Large Left)'),
                        FileUpload::make('events_banner_2')
                            ->image()
                            ->directory('events')
                            ->label('Banner 2 (Rock concert / Small Right)'),
                        FileUpload::make('events_banner_3')
                            ->image()
                            ->directory('events')
                            ->label('Banner 3 (Food festival / Small Left)'),
                        FileUpload::make('events_banner_4')
                            ->image()
                            ->directory('events')
                            ->label('Banner 4 (Business workshop / Large Right)'),
                    ])->columns(2),

                Section::make('About Us Page Settings')
                    ->description('Manage partners and board of directors for the About Us page.')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('about_us_partners')
                            ->label('Partners / Associates Logos')
                            ->schema([
                                FileUpload::make('logo')
                                    ->image()
                                    ->directory('about-us')
                                    ->required()
                                    ->label('Partner Logo'),
                                TextInput::make('name')
                                    ->required()
                                    ->label('Partner Name')
                                    ->placeholder('e.g., BRAC Bank'),
                            ])
                            ->columns(2)
                            ->defaultItems(2),

                        \Filament\Forms\Components\Repeater::make('about_us_directors')
                            ->label('Board of Directors / Team')
                            ->schema([
                                FileUpload::make('avatar')
                                    ->image()
                                    ->directory('about-us')
                                    ->required()
                                    ->label('Director Avatar (Circular Photo)'),
                                TextInput::make('name')
                                    ->required()
                                    ->label('Name')
                                    ->placeholder('e.g., Tarek Rifat'),
                                TextInput::make('designation')
                                    ->label('Designation / Role')
                                    ->placeholder('e.g., Managing Director'),
                            ])
                            ->columns(3)
                            ->defaultItems(2),
                    ]),

                Section::make('App Download Page Settings')
                    ->description('Manage play store links, descriptions, and feature cards for the App Download page.')
                    ->schema([
                        TextInput::make('app_download_play_store_link')
                            ->label('Google Play Store Link')
                            ->url()
                            ->placeholder('https://play.google.com/store/apps/details?id=com.zilaseba'),
                        TextInput::make('app_download_app_store_link')
                            ->label('Apple App Store Link')
                            ->url()
                            ->placeholder('https://apps.apple.com/app/zila-seba'),
                        TextInput::make('app_download_hero_title')
                            ->label('Hero Title')
                            ->placeholder('Zila Seba App - আপনার জেলা এখন হাতের মুঠোয়!'),
                        Textarea::make('app_download_hero_description')
                            ->label('Hero Description')
                            ->placeholder('Stay connected with your local district, manage marketplace ads instantly...'),
                        TextInput::make('app_download_user_count_text')
                            ->label('Users Social Proof Text')
                            ->placeholder('e.g., 50,000+ Users trust Zila Seba App'),
                        
                        \Filament\Forms\Components\Repeater::make('app_download_stats')
                            ->label('Statistics Strip (Max 4 items)')
                            ->schema([
                                TextInput::make('icon')->required()->placeholder('e.g., 👥'),
                                TextInput::make('value')->required()->placeholder('e.g., 50K+'),
                                TextInput::make('label')->required()->placeholder('e.g., Active Users'),
                                TextInput::make('color')->required()->placeholder('e.g., bg-emerald-100 text-[#00a859]'),
                            ])
                            ->columns(4)
                            ->defaultItems(4)
                            ->maxItems(4),

                        \Filament\Forms\Components\Repeater::make('app_download_features')
                            ->label('Features Grid (Max 6 items)')
                            ->schema([
                                TextInput::make('icon')->required()->placeholder('e.g., ⚡'),
                                TextInput::make('title')->required()->placeholder('e.g., দ্রুত নোটিফিকেশন'),
                                TextInput::make('desc')->required()->label('Description')->placeholder('e.g., জরুরি নোটিস, রক্তের প্রয়োজন...'),
                                TextInput::make('color')->required()->placeholder('e.g., bg-emerald-50 text-[#00a859]'),
                            ])
                            ->columns(4)
                            ->defaultItems(6)
                            ->maxItems(6),
                    ]),

                Section::make('🎴 Greeting Card')
                    ->description('Greeting card page settings — turn on/off from here. Users can upload their photo and download a branded card.')
                    ->schema([
                        Toggle::make('greeting_card_enabled')
                            ->label('Enable Greeting Card Page')
                            ->helperText('When ON — /greeting-card page is visible. When OFF — it returns 404.')
                            ->columnSpanFull(),
                        TextInput::make('greeting_card_title')
                            ->label('Card Page Title')
                            ->placeholder('আপনার শুভেচ্ছা কার্ড তৈরি করুন'),
                        TextInput::make('greeting_card_occasion')
                            ->label('Occasion Name')
                            ->placeholder('যেমন: ঈদ মোবারক, শুভ নববর্ষ'),
                        Textarea::make('greeting_card_subtitle')
                            ->label('Page Subtitle / Instructions')
                            ->placeholder('ছবি আপলোড করুন এবং আপনার নাম দিন')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('greeting_card_overlay_text')
                            ->label('Card Overlay Text')
                            ->placeholder('জেলা সেবার পক্ষ থেকে শুভেচ্ছা')
                            ->helperText('This text appears on the generated card image.'),
                        FileUpload::make('greeting_card_frame_image')
                            ->label('Card Frame / Background Image')
                            ->image()
                            ->directory('greeting-cards')
                            ->helperText('Upload the decorative frame or background for the greeting card (PNG with transparency recommended).'),
                    ])->columns(2),


            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                Setting::set($key, $value);
            }

            // Auto-sync public favicon and logo files
            if (!empty($data['site_favicon'])) {
                $faviconPath = storage_path('app/public/' . $data['site_favicon']);
                if (file_exists($faviconPath)) {
                    @copy($faviconPath, public_path('favicon.ico'));
                    @copy($faviconPath, public_path('favicon.png'));
                }
            }
            if (!empty($data['site_logo'])) {
                $logoPath = storage_path('app/public/' . $data['site_logo']);
                if (file_exists($logoPath)) {
                    @copy($logoPath, public_path('logo.png'));
                }
            }

            Notification::make()
                ->title('Settings saved successfully!')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error saving settings: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }
}
