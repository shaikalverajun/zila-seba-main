<?php

namespace App\Filament\Resources\Merchants\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class MerchantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
                    /* ─────────────────────────────────────────────────────────────
                       MAIN COLUMN (Spans 1 column in 2 column layout)
                    ───────────────────────────────────────────────────────────── */
                    Grid::make(1)
                        ->columnSpan(1)
                        ->schema([
                            /* ─────────────────────────────────────────────────────────────
                               SECTION 1 — Shop Profile
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Zila Hat Merchant Profile')
                                ->description('Core store profile and owner identification.')
                                ->icon('heroicon-o-building-storefront')
                                ->schema([
                                    TextInput::make('shop_name')
                                        ->label('Store / Shop Name')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('e.g. Sobji Bazar, Fashion Zone')
                                        ->helperText('The brand or store name displayed on the shop directory.'),

                                    Select::make('product_category_id')
                                        ->label('Product Category')
                                        ->relationship('productCategory', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->helperText('Select the primary category for this merchant store.'),

                                    TextInput::make('suggested_category')
                                        ->label('Suggested Category')
                                        ->placeholder('Suggested by merchant')
                                        ->maxLength(255)
                                        ->visible(fn ($record) => filled($record?->suggested_category))
                                        ->helperText('This category was suggested by the merchant. It will be automatically created and linked once verified/approved.')
                                        ->columnSpanFull(),

                                    TextInput::make('owner_name')
                                        ->label('Owner Name')
                                        ->maxLength(255)
                                        ->placeholder('Owner Full Name')
                                        ->required(),

                                    TextInput::make('owner_email')
                                        ->label('Owner Email Address')
                                        ->email()
                                        ->maxLength(255)
                                        ->placeholder('owner@example.com'),

                                    TextInput::make('shop_email')
                                        ->label('Store Email Address')
                                        ->email()
                                        ->maxLength(255)
                                        ->placeholder('store@email.com'),

                                    TextInput::make('shop_phone')
                                        ->label('Store Contact Phone')
                                        ->tel()
                                        ->required()
                                        ->regex('/^(?:\+88|88)?(01[3-9]\d{8})$/')
                                        ->validationAttribute('store contact phone')
                                        ->maxLength(20)
                                        ->placeholder('e.g. 017XXXXXXXX')
                                        ->helperText('Please enter a valid 11-digit Bangladeshi mobile number.'),

                                    TextInput::make('whatsapp_number')
                                        ->label('WhatsApp Number')
                                        ->tel()
                                        ->regex('/^(?:\+88|88)?(01[3-9]\d{8})$/')
                                        ->validationAttribute('WhatsApp number')
                                        ->maxLength(20)
                                        ->placeholder('e.g. 017XXXXXXXX')
                                        ->helperText('Optional contact number for instant customer chat.'),

                                    TextInput::make('shop_map_location')
                                        ->label('Google Maps Embed URL / Coordinate')
                                        ->maxLength(255)
                                        ->placeholder('https://google.com/maps/...')
                                        ->columnSpanFull(),

                                    Textarea::make('shop_description')
                                        ->label('Store Bio / Description')
                                        ->placeholder('Write a short description about the store, products, or service quality...')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ])->columns(2),

                            /* ─────────────────────────────────────────────────────────────
                               SECTION 2 — Address & Location
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Location & Address')
                                ->description('Geographical information of the store.')
                                ->icon('heroicon-o-map')
                                ->schema([
                                    Select::make('division_id')
                                        ->label('Division')
                                        ->relationship('division', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->live()
                                        ->afterStateUpdated(function (callable $set) {
                                            $set('district_id', null);
                                            $set('upazila_id', null);
                                        })
                                        ->placeholder('Select division'),

                                    Select::make('district_id')
                                        ->label('District')
                                        ->relationship(
                                            'district',
                                            'name',
                                            fn (\Illuminate\Database\Eloquent\Builder $query, callable $get)
                                                => $query->where('division_id', $get('division_id'))
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->live()
                                        ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null))
                                        ->placeholder('Select district'),

                                    Select::make('upazila_id')
                                        ->label('Upazila')
                                        ->relationship(
                                            'upazila',
                                            'name',
                                            fn (\Illuminate\Database\Eloquent\Builder $query, callable $get)
                                                => $query->where('district_id', $get('district_id'))
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->placeholder('Select upazila'),

                                    Textarea::make('shop_address')
                                        ->label('Full Store Address')
                                        ->required()
                                        ->rows(2)
                                        ->placeholder('House/Shop No, Road, Market Name...')
                                        ->columnSpanFull(),
                                ])->columns(3),

                            /* ─────────────────────────────────────────────────────────────
                               SECTION 3 — Verification Documents
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Identity & Verification Documents')
                                ->description('Legal credentials submitted by the vendor to verify authenticity.')
                                ->icon('heroicon-o-shield-check')
                                ->schema([
                                    TextInput::make('nid_number')
                                        ->label('NID Card Number')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(50)
                                        ->placeholder('National ID Number')
                                        ->columnSpanFull(),

                                    Grid::make(2)
                                        ->schema([
                                            FileUpload::make('nid_front_image')
                                                ->label('NID Front Side Scan')
                                                ->image()
                                                ->disk('public')
                                                ->directory('merchant_docs/nid')
                                                ->maxSize(5120)
                                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),

                                            Placeholder::make('nid_front_preview')
                                                ->label('NID Front Preview')
                                                ->content(fn ($record) => new \Illuminate\Support\HtmlString(
                                                    self::getDocumentPreviewHtml($record?->nid_front_image, 'NID Front', 'indigo')
                                                )),
                                        ]),

                                    Grid::make(2)
                                        ->schema([
                                            FileUpload::make('nid_back_image')
                                                ->label('NID Back Side Scan')
                                                ->image()
                                                ->disk('public')
                                                ->directory('merchant_docs/nid')
                                                ->maxSize(5120)
                                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),

                                            Placeholder::make('nid_back_preview')
                                                ->label('NID Back Preview')
                                                ->content(fn ($record) => new \Illuminate\Support\HtmlString(
                                                    self::getDocumentPreviewHtml($record?->nid_back_image, 'NID Back', 'indigo')
                                                )),
                                        ]),

                                    Grid::make(2)
                                        ->schema([
                                            FileUpload::make('trade_license_path')
                                                ->label('Trade License (PDF or Image Scan)')
                                                ->disk('public')
                                                ->directory('merchant_docs/trade_licenses')
                                                ->maxSize(5120)
                                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                                                ->helperText('Upload trade license document if available. Max 5MB.'),

                                            Placeholder::make('trade_license_preview')
                                                ->label('Trade License Preview')
                                                ->content(fn ($record) => new \Illuminate\Support\HtmlString(
                                                    self::getDocumentPreviewHtml($record?->trade_license_path, 'Trade License', 'rose')
                                                )),
                                        ]),
                                ])->columns(1),

                            /* ─────────────────────────────────────────────────────────────
                               SECTION 4 — Payout Details
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Payout & Financial Accounts')
                                ->description('Configured payment numbers and bank accounts for vendor withdrawals.')
                                ->icon('heroicon-o-banknotes')
                                ->schema([
                                    TextInput::make('payment_method')
                                        ->label('Application Payment Method')
                                        ->placeholder('Method selected during application')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->visible(fn ($record) => filled($record?->payment_method)),

                                    TextInput::make('payment_account_name')
                                        ->label('Application Account Name')
                                        ->placeholder('Account Name submitted')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->visible(fn ($record) => filled($record?->payment_account_name)),

                                    TextInput::make('payment_account_number')
                                        ->label('Application Account Number')
                                        ->placeholder('Account/Wallet number submitted')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->visible(fn ($record) => filled($record?->payment_account_number))
                                        ->columnSpanFull(),

                                    TextInput::make('bkash_number')
                                        ->label('bKash Personal Number')
                                        ->tel()
                                        ->regex('/^(?:\+88|88)?(01[3-9]\d{8})$/')
                                        ->validationAttribute('bKash personal number')
                                        ->maxLength(20)
                                        ->placeholder('017XXXXXXXX'),

                                    TextInput::make('nagad_number')
                                        ->label('Nagad Personal Number')
                                        ->tel()
                                        ->regex('/^(?:\+88|88)?(01[3-9]\d{8})$/')
                                        ->validationAttribute('Nagad personal number')
                                        ->maxLength(20)
                                        ->placeholder('017XXXXXXXX'),

                                    Textarea::make('bank_details')
                                        ->label('Bank Account Details')
                                        ->placeholder("Bank Name:\nBranch:\nAccount Name:\nAccount Number:\nRouting Number:")
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ])->columns(2),
                        ]),

                    /* ─────────────────────────────────────────────────────────────
                       SIDEBAR COLUMN (Spans 1 column)
                    ───────────────────────────────────────────────────────────── */
                    Grid::make(1)
                        ->schema([
                            /* ─────────────────────────────────────────────────────────────
                               SECTION 5 — Moderation & Status
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Moderation & Status')
                                ->description('Control verification state and owner linking.')
                                ->icon('heroicon-o-check-badge')
                                ->schema([
                                    Placeholder::make('verification_status_badge')
                                        ->label('Verification Status Display')
                                        ->content(function ($record) {
                                            if (!$record) return 'New Merchant Account';
                                            
                                            $status = $record->verification_status ?? 'pending';
                                            
                                            $statusIcon = match($status) {
                                                'verified' => "<svg style='width: 16px; height: 16px; display: inline-block; vertical-align: middle;' fill='none' stroke='currentColor' stroke-width='3' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M4.5 12.75l6 6 9-13.5' /></svg>",
                                                'rejected' => "<svg style='width: 16px; height: 16px; display: inline-block; vertical-align: middle;' fill='none' stroke='currentColor' stroke-width='3' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M6 18L18 6M6 6l12 12' /></svg>",
                                                default => "<svg style='width: 16px; height: 16px; display: inline-block; vertical-align: middle;' class='animate-spin' fill='none' stroke='currentColor' stroke-width='3' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99' /></svg>",
                                            };
                                            
                                            $badgeColorClasses = match($status) {
                                                'verified' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/30 dark:bg-emerald-950/40 dark:text-emerald-400 dark:border-emerald-900/50',
                                                'rejected' => 'bg-rose-500/10 text-rose-600 border-rose-500/30 dark:bg-rose-950/40 dark:text-rose-450 dark:border-rose-900/50',
                                                default => 'bg-amber-500/10 text-amber-600 border-amber-500/30 dark:bg-amber-950/40 dark:text-amber-450 dark:border-amber-900/50 animate-pulse',
                                            };

                                            $bgColor = match($status) {
                                                'verified' => 'bg-emerald-50/20 border-emerald-100/60 dark:bg-emerald-950/5 dark:border-emerald-900/10',
                                                'rejected' => 'bg-rose-50/20 border-rose-100/60 dark:bg-rose-950/5 dark:border-rose-900/10',
                                                default => 'bg-amber-50/20 border-amber-100/60 dark:bg-amber-950/5 dark:border-amber-900/10',
                                            };
                                            
                                            $statusText = match($status) {
                                                'verified' => 'Verified & Active',
                                                'rejected' => 'Rejected',
                                                default => 'Pending Verification',
                                            };

                                            $helperText = match($status) {
                                                'verified' => 'This merchant profile is approved and actively listing products on the marketplace.',
                                                'rejected' => 'This merchant profile was rejected. The owner cannot sell items on Zila Hat.',
                                                default => 'This profile is awaiting review by a system administrator or district moderator.',
                                            };

                                            return new \Illuminate\Support\HtmlString("
                                                <div class='p-4 rounded-2xl border text-center transition-all shadow-sm {$bgColor}' style='font-family: Inter, system-ui, sans-serif;'>
                                                    <span class='text-[10px] text-slate-400 dark:text-slate-500 font-extrabold uppercase tracking-widest block mb-2'>Account Status</span>
                                                    <div class='inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border {$badgeColorClasses}'>
                                                        {$statusIcon}
                                                        {$statusText}
                                                    </div>
                                                    <p class='text-[10px] text-slate-500 dark:text-slate-400 font-medium mt-2.5 leading-relaxed'>{$helperText}</p>
                                                </div>
                                            ");
                                        }),

                                    Select::make('verification_status')
                                        ->label('Update Status')
                                        ->options([
                                            'pending' => 'Pending Review',
                                            'verified' => 'Verified / Approved',
                                            'rejected' => 'Rejected',
                                        ])
                                        ->required()
                                        ->native(false),

                                    Select::make('user_id')
                                        ->label('Owner / User')
                                        ->relationship('user', 'name')
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->helperText('Select the user account linked to this merchant profile.'),
                                ])->columns(1),

                            /* ─────────────────────────────────────────────────────────────
                               SECTION 6 — Activity, History & Analytics
                            ───────────────────────────────────────────────────────────── */
                            Section::make('Zila Hat Merchant Analytics & Activity')
                                ->description('Overview of products, earnings, recent orders, and application logs.')
                                ->icon('heroicon-o-chart-bar-square')
                                ->schema([
                                    Placeholder::make('earnings_stats')
                                        ->label('Earnings & Statistics')
                                        ->content(function ($record) {
                                            if (!$record) return 'No merchant record selected.';
                                            
                                            $productIds = \App\Models\Product::where('user_id', $record->user_id)->pluck('id');
                                            $totalProducts = $productIds->count();
                                            
                                            $orderItems = \App\Models\OrderItem::whereIn('product_id', $productIds)
                                                 ->whereHas('order', fn($q) =>
                                                     $q->whereIn('payment_status', ['paid', 'completed'])
                                                       ->orWhereIn('status', ['delivered', 'completed'])
                                                 )->get();
                                            $totalOrders = $orderItems->pluck('order_id')->unique()->count();
                                            $totalEarnings = $orderItems->sum(fn($item) => $item->price * $item->quantity);
                                            
                                            return new \Illuminate\Support\HtmlString("
                                                <div class='flex flex-col gap-3 p-3 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800'>
                                                    <div class='flex items-center gap-3 p-3 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800/80 transition-all hover:scale-[1.01]'>
                                                        <div class='p-2 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 rounded-lg'>
                                                            <svg style='width: 20px; height: 20px;' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z' /></svg>
                                                        </div>
                                                        <div class='flex flex-col'>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider'>Total Products</span>
                                                            <span class='text-lg font-black text-slate-800 dark:text-slate-200 mt-0.5'>{$totalProducts}</span>
                                                        </div>
                                                    </div>
                                                    <div class='flex items-center gap-3 p-3 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800/80 transition-all hover:scale-[1.01]'>
                                                        <div class='p-2 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-lg'>
                                                            <svg style='width: 20px; height: 20px;' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z' /></svg>
                                                        </div>
                                                        <div class='flex flex-col'>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider'>Total Orders</span>
                                                            <span class='text-lg font-black text-slate-800 dark:text-slate-200 mt-0.5'>{$totalOrders}</span>
                                                        </div>
                                                    </div>
                                                    <div class='flex items-center gap-3 p-3 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800/80 transition-all hover:scale-[1.01]'>
                                                        <div class='p-2 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-lg'>
                                                            <svg style='width: 20px; height: 20px;' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5M10 9.75h4M12 21V9' /></svg>
                                                        </div>
                                                        <div class='flex flex-col'>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider'>Total Earnings</span>
                                                            <span class='text-lg font-black text-slate-800 dark:text-slate-200 mt-0.5'>৳ " . number_format($totalEarnings, 0) . "</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            ");
                                        }),

                                    Placeholder::make('recent_orders')
                                        ->label('Recent Orders')
                                        ->content(function ($record) {
                                            if (!$record) return 'No orders available.';
                                            
                                            $productIds = \App\Models\Product::where('user_id', $record->user_id)->pluck('id');
                                            $orderIds = \App\Models\OrderItem::whereIn('product_id', $productIds)->pluck('order_id')->unique();
                                            $orders = \App\Models\Order::whereIn('id', $orderIds)->latest()->take(5)->get();
                                            
                                            if ($orders->isEmpty()) {
                                                return 'No orders placed yet.';
                                            }
                                            
                                            $feedItems = '';
                                            foreach ($orders as $order) {
                                                $totalAmount = \App\Models\OrderItem::where('order_id', $order->id)
                                                    ->whereIn('product_id', $productIds)
                                                    ->get()
                                                    ->sum(fn($item) => $item->price * $item->quantity);
                                                
                                                $formattedAmount = number_format($totalAmount, 0);
                                                $statusBadge = match($order->status) {
                                                    'pending' => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-amber-500 text-white animate-pulse'>Pending</span>",
                                                    'confirmed' => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-blue-500 text-white'>Confirmed</span>",
                                                    'shipped' => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-indigo-500 text-white'>Shipped</span>",
                                                    'delivered' => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-emerald-500 text-white'>Delivered</span>",
                                                    'cancelled' => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-rose-500 text-white'>Cancelled</span>",
                                                    default => "<span class='px-2 py-0.5 text-[9px] uppercase tracking-wider font-extrabold rounded bg-slate-500 text-white'>{$order->status}</span>",
                                                };
                                                
                                                $feedItems .= "
                                                    <div class='flex items-center justify-between p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-100 dark:border-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shadow-sm'>
                                                        <div class='flex flex-col gap-1'>
                                                            <span class='font-black text-xs text-indigo-600 dark:text-indigo-400'>#ORD-{$order->id}</span>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-semibold'>{$order->created_at->diffForHumans()}</span>
                                                        </div>
                                                        <div class='flex flex-col items-end gap-1.5'>
                                                            <span class='font-extrabold text-xs text-slate-700 dark:text-slate-200'>৳ {$formattedAmount}</span>
                                                            {$statusBadge}
                                                        </div>
                                                    </div>
                                                ";
                                            }
                                            
                                            return new \Illuminate\Support\HtmlString("
                                                <div class='flex flex-col gap-2.5 p-1'>
                                                    {$feedItems}
                                                </div>
                                            ");
                                        }),

                                    Placeholder::make('application_history')
                                        ->label('Application History & Activity Timeline')
                                        ->content(function ($record) {
                                            if (!$record) return 'No application logs available.';
                                            
                                            $submittedTime = $record->created_at->format('M d, Y h:i A');
                                            $submittedHuman = $record->created_at->diffForHumans();
                                            
                                            $updatedTime = $record->updated_at->format('M d, Y h:i A');
                                            $updatedHuman = $record->updated_at->diffForHumans();
                                            
                                            return new \Illuminate\Support\HtmlString("
                                                <div class='relative pl-6 border-l-2 border-indigo-100 dark:border-indigo-950 flex flex-col gap-6 py-2 ml-3' style='font-family: Inter, system-ui, sans-serif;'>
                                                    <!-- Step 1: Created -->
                                                    <div class='relative'>
                                                        <div class='absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-white dark:bg-slate-900 border-2 border-indigo-500 flex items-center justify-center shadow-sm'>
                                                            <div class='w-1.5 h-1.5 rounded-full bg-indigo-500'></div>
                                                        </div>
                                                        <div class='flex flex-col'>
                                                            <span class='text-xs font-black text-slate-800 dark:text-slate-200'>Merchant Profile Created</span>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-bold mt-0.5'>{$submittedTime}</span>
                                                            <span class='text-[9px] bg-slate-50 dark:bg-slate-900/60 text-slate-500 px-2 py-0.5 rounded border border-slate-100 dark:border-slate-800 w-max mt-1 font-semibold'>{$submittedHuman}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Step 2: Last Update -->
                                                    <div class='relative'>
                                                        <div class='absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-white dark:bg-slate-900 border-2 border-emerald-500 flex items-center justify-center shadow-sm'>
                                                            <div class='w-1.5 h-1.5 rounded-full bg-emerald-500'></div>
                                                        </div>
                                                        <div class='flex flex-col'>
                                                            <span class='text-xs font-black text-slate-800 dark:text-slate-200'>Latest Database Update</span>
                                                            <span class='text-[10px] text-slate-400 dark:text-slate-500 font-bold mt-0.5'>{$updatedTime}</span>
                                                            <span class='text-[9px] bg-slate-50 dark:bg-slate-900/60 text-slate-500 px-2 py-0.5 rounded border border-slate-100 dark:border-slate-800 w-max mt-1 font-semibold'>{$updatedHuman}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            ");
                                        }),
                                ])->columns(1),
                        ])
        ]);
    }

    protected static function getDocumentPreviewHtml(?string $path, string $label, string $colorTheme = 'indigo'): string
    {
        if (!$path) {
            $iconColor = $colorTheme === 'rose' ? 'text-rose-450 dark:text-rose-500' : 'text-slate-400 dark:text-slate-500';
            $borderColor = $colorTheme === 'rose' ? 'border-rose-300 dark:border-rose-900/50' : 'border-slate-350 dark:border-slate-700';
            return "
                <div class='w-full h-[180px] rounded-2xl border-2 border-dashed {$borderColor} bg-slate-50 dark:bg-slate-900/40 flex flex-col items-center justify-center text-center gap-2 p-4'>
                    <svg style='width: 32px; height: 32px;' class='{$iconColor}' fill='none' stroke='currentColor' stroke-width='1.5' viewBox='0 0 24 24'>
                        <path stroke-linecap='round' stroke-linejoin='round' d='M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z' />
                    </svg>
                    <span class='text-xs font-bold text-slate-400 dark:text-slate-500 tracking-wide'>No {$label} Uploaded</span>
                </div>
            ";
        }

        $url = asset('storage/' . \ltrim($path, '/'));
        $isPdf = str_ends_with(strtolower($path), '.pdf');
        
        if ($isPdf) {
            $bgTheme = 'bg-rose-50/30 dark:bg-rose-950/20';
            $borderTheme = 'border-rose-200 dark:border-rose-900';
            return "
                <div class='relative w-full h-[180px] rounded-2xl overflow-hidden border {$borderTheme} {$bgTheme} flex flex-col items-center justify-center gap-2 p-4 shadow-sm'>
                    <svg style='width: 40px; height: 40px;' class='text-rose-500' fill='none' stroke='currentColor' stroke-width='1.5' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z' /></svg>
                    <span class='text-[10px] font-black text-rose-700 dark:text-rose-450 uppercase tracking-widest'>PDF Document</span>
                    <div class='absolute top-3 left-3 bg-rose-600/90 dark:bg-rose-900/80 backdrop-blur-md rounded-lg px-2.5 py-1'>
                        <span class='text-[9px] font-black text-white tracking-widest uppercase'>{$label}</span>
                    </div>
                    <a href='{$url}' target='_blank' class='absolute bottom-3 right-3 inline-flex items-center gap-1.5 bg-rose-600 dark:bg-rose-700 hover:bg-rose-500 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg shadow-md transition'>
                        <svg style='width: 12px; height: 12px; display: inline-block; vertical-align: middle;' fill='none' stroke='currentColor' stroke-width='2.5' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25' /></svg>
                        Open PDF
                    </a>
                </div>
            ";
        }

        $headerBg = $colorTheme === 'rose' ? 'bg-rose-600/90 dark:bg-rose-900/80' : 'bg-slate-900/80 dark:bg-slate-950/80';
        $btnBg = $colorTheme === 'rose' ? 'bg-rose-600/90 dark:bg-rose-700/90 hover:bg-rose-500' : 'bg-emerald-600/90 dark:bg-emerald-500/90 hover:bg-emerald-500';
        
        return "
            <div x-data='{ open: false }' class='w-full h-[180px]'>
                <!-- Image Card -->
                <div class='relative w-full h-full rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-900 shadow-sm transition-all duration-300 hover:shadow-md'>
                    <img src='{$url}' alt='{$label}' class='w-full h-full object-cover block cursor-pointer transition-transform duration-300 hover:scale-105' @click='open = true' onerror=\"this.style.objectFit='contain';this.style.background='#f8fafc';\" />
                    <div class='absolute top-3 left-3 {$headerBg} backdrop-blur-md rounded-lg px-2.5 py-1'>
                        <span class='text-[9px] font-black text-white tracking-widest uppercase'>{$label}</span>
                    </div>
                    <button type='button' @click='open = true' class='absolute bottom-3 right-3 inline-flex items-center gap-1.5 {$btnBg} backdrop-blur-md text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg shadow-md transition'>
                        <svg style='width: 12px; height: 12px; display: inline-block; vertical-align: middle;' fill='none' stroke='currentColor' stroke-width='2.5' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z' /><path stroke-linecap='round' stroke-linejoin='round' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /></svg>
                        View Full
                    </button>
                </div>

                <!-- Alpine Modal Lightbox Viewer (Teleported to body to avoid clipping) -->
                <template x-teleport='body'>
                    <div x-show='open' 
                         x-transition:enter='transition ease-out duration-300'
                         x-transition:enter-start='opacity-0'
                         x-transition:enter-end='opacity-100'
                         x-transition:leave='transition ease-in duration-200'
                         x-transition:leave-start='opacity-100'
                         x-transition:leave-end='opacity-0'
                         class='fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md'
                         @keydown.escape.window='open = false'
                         style='display: none;'>
                        
                        <!-- Modal Content -->
                        <div @click.away='open = false' 
                             x-transition:enter='transition ease-out duration-300 transform'
                             x-transition:enter-start='opacity-0 scale-95 translate-y-4'
                             x-transition:enter-end='opacity-100 scale-100 translate-y-0'
                             x-transition:leave='transition ease-in duration-200 transform'
                             x-transition:leave-start='opacity-100 scale-100 translate-y-0'
                             x-transition:leave-end='opacity-0 scale-95 translate-y-4'
                             class='relative max-w-4xl w-full bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-100 dark:border-slate-800 flex flex-col'
                             style='font-family: Inter, system-ui, sans-serif;'>
                            
                            <!-- Header -->
                            <div class='flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800'>
                                <span class='text-sm font-black text-slate-800 dark:text-slate-200 tracking-wider uppercase'>{$label} Preview</span>
                                <button type='button' @click='open = false' class='text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition'>
                                    <svg style='width: 24px; height: 24px;' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M6 18L18 6M6 6l12 12' /></svg>
                                </button>
                            </div>

                            <!-- Body -->
                            <div class='p-6 flex items-center justify-center bg-slate-50 dark:bg-slate-955/40 min-h-[300px] max-h-[70vh] overflow-y-auto'>
                                <img src='{$url}' alt='{$label}' class='max-w-full max-h-[60vh] object-contain rounded-xl shadow-lg border border-slate-250 dark:border-slate-800' />
                            </div>

                            <!-- Footer -->
                            <div class='flex justify-end gap-3 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50'>
                                <a href='{$url}' download target='_blank' class='inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition-colors'>
                                    <svg style='width: 16px; height: 16px; display: inline-block; vertical-align: middle;' fill='none' stroke='currentColor' stroke-width='2.5' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' d='M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3' /></svg>
                                    Download File
                                </a>
                                <button type='button' @click='open = false' class='bg-slate-200 dark:bg-slate-800 hover:bg-slate-250 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold px-4 py-2 rounded-xl transition'>
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        ";
    }
}