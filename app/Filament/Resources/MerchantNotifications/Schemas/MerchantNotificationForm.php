<?php

namespace App\Filament\Resources\MerchantNotifications\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MerchantNotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('নোটিশ কনফিগারেশন (Notice Configuration)')
                ->description('মার্চেন্ট ড্যাশবোর্ডে প্রদর্শনের জন্য নোটিশের শিরোনাম ও গুরুত্বের ধরন নির্বাচন করুন')
                ->icon('heroicon-o-bell')
                ->schema([
                    TextInput::make('title')
                        ->label('নোটিশের শিরোনাম (Notice Title)')
                        ->placeholder('যেমন: নতুন সিস্টেম আপডেট এবং সিকিউরিটি পিন নির্দেশিকা...')
                        ->required()
                        ->live(onBlur: true)
                        ->maxLength(255)
                        ->columnSpanFull(),
                    
                    Select::make('type')
                        ->label('নোটিশের ধরন / অগ্রাধিকার (Notice Priority)')
                        ->options([
                            'info'    => '🔵 সাধারণ তথ্য (Info Announcement)',
                            'success' => '🟢 সাফল্য / বিশেষ নোটিশ (Success Alert)',
                            'warning' => '🟡 গুরুত্বপূর্ণ সতর্কতা (Warning Alert)',
                            'danger'  => '🔴 জরুরি অ্যালার্ট (Urgent Danger Alert)',
                        ])
                        ->default('info')
                        ->live()
                        ->native(false)
                        ->required()
                        ->columnSpan(1),

                    Toggle::make('is_active')
                        ->label('নোটিশ সক্রিয় রাখুন (Is Active)')
                        ->helperText('সক্রিয় থাকলে এই নোটিশ মার্চেন্ট প্যানেলে লাইভ দেখতে পাবেন।')
                        ->default(true)
                        ->inline(false)
                        ->columnSpan(1),
                ])
                ->columns(2),

            Section::make('নোটিশের বিস্তারিত তথ্য (Detailed Content)')
                ->description('মার্চেন্টদের উদ্দেশ্যে দিকনির্দেশনা ও মূল বার্তা লিখুন')
                ->icon('heroicon-o-document-text')
                ->schema([
                    Textarea::make('content')
                        ->label('বিস্তারিত বার্তা (Notice Description)')
                        ->placeholder('সম্মানিত মার্চেন্টবৃন্দ, আপনার অ্যাকাউন্টের নিরাপত্তা নিশ্চিত করতে...')
                        ->required()
                        ->live(onBlur: true)
                        ->rows(5)
                        ->columnSpanFull(),
                ]),

            Section::make('মার্চেন্ট ড্যাশবোর্ড লাইভ প্রিভিউ (Live Merchant Notice Preview)')
                ->description('মার্চেন্ট তাদের ড্যাশবোর্ডে এই নোটিশটি ঠিক যেভাবে দেখতে পাবে')
                ->icon('heroicon-o-eye')
                ->schema([
                    Placeholder::make('live_preview')
                        ->hiddenLabel()
                        ->content(function ($get) {
                            $type = $get('type') ?? 'info';
                            $title = $get('title') ?: 'নোটিশের শিরোনাম';
                            $content = $get('content') ?: 'মার্চেন্টদের জন্য বিস্তারিত নোটিশ এখানে দেখা যাবে...';

                            $cardStyles = match($type) {
                                'success' => 'background: #f0fdf4; border-color: #86efac; color: #166534;',
                                'warning' => 'background: #fffbeb; border-color: #fde68a; color: #78350f;',
                                'danger'  => 'background: #fef2f2; border-color: #fca5a5; color: #991b1b;',
                                default   => 'background: #f0f9ff; border-color: #7dd3fc; color: #075985;',
                            };

                            $badgeStyles = match($type) {
                                'success' => 'background: #16a34a; color: #ffffff;',
                                'warning' => 'background: #d97706; color: #ffffff;',
                                'danger'  => 'background: #dc2626; color: #ffffff;',
                                default   => 'background: #0284c7; color: #ffffff;',
                            };

                            $iconEmoji = match($type) {
                                'success' => '✅',
                                'warning' => '⚠️',
                                'danger'  => '🚨',
                                default   => '📢',
                            };

                            return new HtmlString("
                                <div style='padding: 1.25rem; border-radius: 1rem; border: 2px dashed; {$cardStyles} box-shadow: 0 4px 12px rgba(0,0,0,0.03); transition: all 0.3s;'>
                                    <div style='display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;'>
                                        <div style='display: flex; align-items: center; gap: 0.5rem;'>
                                            <span style='font-size: 1.25rem;'>{$iconEmoji}</span>
                                            <span style='padding: 0.25rem 0.65rem; font-size: 10px; font-weight: 900; text-transform: uppercase; border-radius: 0.375rem; letter-spacing: 0.05em; {$badgeStyles}'>
                                                ".strtoupper($type)." NOTICE
                                            </span>
                                        </div>
                                        <span style='font-size: 10px; font-weight: 700; opacity: 0.6;'>Live Merchant View</span>
                                    </div>
                                    <h4 style='font-size: 1.1rem; font-weight: 800; margin: 0 0 0.5rem 0; line-height: 1.3;'>".e($title)."</h4>
                                    <p style='font-size: 0.875rem; font-weight: 500; margin: 0; line-height: 1.6; white-space: pre-line; opacity: 0.95;'>".e($content)."</p>
                                </div>
                            ");
                        })
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
