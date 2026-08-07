<?php

namespace App\Filament\Resources;

use App\Models\Order;
use App\Models\OrderItem;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;

class OrderResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'MARKETPLACE & COMMERCE';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        $count = auth()->user() ? auth()->user()->unreadNotifications()
            ->where('type', \App\Notifications\OrderPlacedNotification::class)
            ->count() : 0;
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
                // Left Column (Main Content)
                \Filament\Schemas\Components\Grid::make(['default' => 1])->columnSpan(1)->schema([
                    /* ─────────────────────────────────────────────────────────────
                       SECTION 1 — Order Info & Customer Details
                     ───────────────────────────────────────────────────────────── */
                    Section::make('Order Overview')
                        ->icon('heroicon-o-information-circle')
                        ->description('Core details about the customer and order amounts.')
                        ->schema([
                            Placeholder::make('order_id')
                                ->label('Order ID')
                                ->content(function ($record) {
                                    if (!$record) return 'New Order';
                                    $id = '#ORD-' . str_pad($record->id, 5, '0', STR_PAD_LEFT);
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='display: flex; align-items: center; gap: 8px;'>
                                            <span style='font-size: 1.15rem; font-weight: 800; color: #4f46e5; background-color: #eef2ff; border: 1px solid #e0e7ff; padding: 6px 14px; border-radius: 8px;'>{$id}</span>
                                        </div>
                                    ");
                                }),

                            Placeholder::make('total_amount')
                                ->label('Total Amount')
                                ->content(function ($record) {
                                    if (!$record) return '৳ 0.00';
                                    $amount = number_format($record->total_amount, 2);
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='display: flex; align-items: center; gap: 8px;'>
                                            <span style='font-size: 1.35rem; font-weight: 900; background-color: #f0fdf4; border: 1px solid #dcfce7; padding: 4px 14px; border-radius: 8px; color: #166534;'>৳ {$amount}</span>
                                        </div>
                                    ");
                                }),

                            Placeholder::make('customer_details')
                                ->label('Customer Profile')
                                ->columnSpanFull()
                                ->content(function ($record) {
                                    if (!$record || !$record->user) return 'No customer associated.';
                                    $name = $record->user->name;
                                    $email = $record->user->email ?? 'No email address';
                                    $phone = $record->phone ?? 'No phone number';
                                    $avatarLetter = strtoupper(substr($name, 0, 1));
                                    
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='display: flex; align-items: center; gap: 16px; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-top: 4px;'>
                                            <div style='width: 48px; height: 48px; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #ffffff; font-weight: 800; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);'>
                                                {$avatarLetter}
                                            </div>
                                            <div style='flex-grow: 1;'>
                                                <div style='font-weight: 700; color: #0f172a; font-size: 15px; line-height: 1.2;'>{$name}</div>
                                                <div style='font-size: 12px; color: #64748b; margin-top: 3px; display: flex; align-items: center; gap: 4px;'>
                                                    <svg style='width: 13px; height: 13px; color: #94a3b8;' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'/></svg>
                                                    {$email}
                                                </div>
                                                <div style='font-size: 12px; color: #64748b; margin-top: 2px; display: flex; align-items: center; gap: 4px;'>
                                                    <svg style='width: 13px; height: 13px; color: #94a3b8;' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'/></svg>
                                                    Phone: <span style='font-weight: 600; color: #334155;'>{$phone}</span>
                                                </div>
                                            </div>
                                        </div>
                                    ");
                                }),
                        ])->columns(2),

                    /* ─────────────────────────────────────────────────────────────
                       SECTION 4 — Order Items
                     ───────────────────────────────────────────────────────────── */
                    Section::make('Ordered Items')
                        ->icon('heroicon-o-list-bullet')
                        ->description('Line items included in this order.')
                        ->schema([
                            Placeholder::make('items_table')
                                ->label('')
                                ->content(function ($record) {
                                    if (!$record) return 'No items found.';
                                    
                                    $items = OrderItem::with(['product', 'variant'])->where('order_id', $record->id)->get();
                                    if ($items->isEmpty()) return 'No items associated with this order.';
                                    
                                    $rows = '';
                                    foreach ($items as $item) {
                                        $productName = optional($item->product)->name ?? 'Deleted Product';
                                        $variantSku = optional($item->variant)->sku ?? 'N/A';
                                        $price = number_format($item->price, 2);
                                        $subtotal = number_format($item->price * $item->quantity, 2);
                                        $merchantName = optional(optional($item->product)->owner)->shop_name ?? 'System Store';
                                        
                                        $rows .= "
                                            <tr style='border-b: 1px solid #f1f5f9;'>
                                                <td style='padding: 12px 16px; text-align: left; vertical-align: middle;'>
                                                    <div style='font-weight: 700; color: #1e293b; font-size: 14px;'>{$productName}</div>
                                                    <div style='font-size: 11px; color: #64748b; margin-top: 2px;'>SKU: <span style='font-family: monospace; font-weight: bold;'>{$variantSku}</span></div>
                                                </td>
                                                <td style='padding: 12px 16px; text-align: left; color: #475569; font-size: 13px; font-weight: 600; vertical-align: middle;'>
                                                    {$merchantName}
                                                </td>
                                                <td style='padding: 12px 16px; text-align: center; color: #0f172a; font-weight: 700; font-size: 14px; vertical-align: middle;'>
                                                    {$item->quantity}
                                                </td>
                                                <td style='padding: 12px 16px; text-align: right; color: #475569; font-weight: 600; font-size: 13px; vertical-align: middle;'>
                                                    ৳ {$price}
                                                </td>
                                                <td style='padding: 12px 16px; text-align: right; color: #0f172a; font-weight: 800; font-size: 14px; vertical-align: middle;'>
                                                    ৳ {$subtotal}
                                                </td>
                                            </tr>
                                        ";
                                    }
                                    
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; background-color: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);'>
                                            <table style='width: 100%; border-collapse: collapse; text-align: left;'>
                                                <thead>
                                                    <tr style='background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;'>
                                                        <th style='padding: 10px 16px; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; tracking-wider: 0.05em;'>Product & Variant</th>
                                                        <th style='padding: 10px 16px; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; tracking-wider: 0.05em;'>Merchant</th>
                                                        <th style='padding: 10px 16px; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; tracking-wider: 0.05em; text-align: center;'>Qty</th>
                                                        <th style='padding: 10px 16px; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; tracking-wider: 0.05em; text-align: right;'>Price</th>
                                                        <th style='padding: 10px 16px; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; tracking-wider: 0.05em; text-align: right;'>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {$rows}
                                                </tbody>
                                            </table>
                                        </div>
                                    ");
                                })
                        ])->columns(1),
                ]),

                // Right Column (Sidebar)
                \Filament\Schemas\Components\Grid::make(['default' => 1])->columnSpan(1)->schema([
                    /* ─────────────────────────────────────────────────────────────
                       SECTION 3 — Payments & Status
                     ───────────────────────────────────────────────────────────── */
                    Section::make('Status Updates')
                        ->icon('heroicon-o-arrow-path')
                        ->description('Manage payment and fulfillment status.')
                        ->schema([
                            Select::make('status')
                                ->label('Order Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'confirmed' => 'Confirmed',
                                    'shipped' => 'Shipped',
                                    'delivered' => 'Delivered',
                                    'cancelled' => 'Cancelled',
                                ])
                                ->required()
                                ->native(false)
                                ->helperText('Triggers real-time and email notifications.'),

                            Select::make('payment_status')
                                ->label('Payment Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'unpaid' => 'Unpaid',
                                    'failed' => 'Failed',
                                ])
                                ->native(false)
                                ->required(),

                            Placeholder::make('payment_method_display')
                                ->label('Payment Method')
                                ->content(function ($record) {
                                    if (!$record || !$record->payment_method) return 'N/A';
                                    $method = strtoupper($record->payment_method);
                                    return new \Illuminate\Support\HtmlString("
                                        <span style='display: inline-block; font-weight: 700; color: #475569; background-color: #f1f5f9; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-transform: uppercase;'>{$method}</span>
                                    ");
                                }),
                        ]),

                    /* ─────────────────────────────────────────────────────────────
                       SECTION 2 — Shipping & Notes
                     ───────────────────────────────────────────────────────────── */
                    Section::make('Shipping Info')
                        ->icon('heroicon-o-truck')
                        ->schema([
                            Placeholder::make('shipping_address_display')
                                ->label('Shipping Address')
                                ->content(function ($record) {
                                    if (!$record || !$record->shipping_address) return 'No shipping address provided.';
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='padding: 12px 14px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #334155; line-height: 1.5; white-space: pre-wrap;'>{$record->shipping_address}</div>
                                    ");
                                }),

                            Placeholder::make('notes_display')
                                ->label('Customer Notes')
                                ->content(function ($record) {
                                    if (!$record || !$record->notes) {
                                        return new \Illuminate\Support\HtmlString("
                                            <div style='font-style: italic; color: #94a3b8; font-size: 13px;'>No notes from customer.</div>
                                        ");
                                    }
                                    return new \Illuminate\Support\HtmlString("
                                        <div style='padding: 10px 12px; background-color: #fffbeb; border: 1px solid #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px; font-size: 13px; color: #78350f; line-height: 1.4;'>{$record->notes}</div>
                                    ");
                                }),
                        ]),
                ]),

            /* ─────────────────────────────────────────────────────────────
               SECTION 5 — Involved Merchants Information
            ───────────────────────────────────────────────────────────── */
            Section::make('Involved Merchants Information')
                ->icon('heroicon-o-user-group')
                ->schema([
                    Placeholder::make('merchants_details')
                        ->label('')
                        ->content(function ($record) {
                            if (!$record) return 'No merchants found.';
                            
                            $items = OrderItem::with(['product.owner.merchant.district', 'product.owner.merchant.upazila'])->where('order_id', $record->id)->get();
                            
                            $merchants = $items->map(function ($item) {
                                return optional(optional($item->product)->owner)->merchant;
                            })->filter()->unique('id');
                            
                            if ($merchants->isEmpty()) {
                                return 'No merchants associated with this order.';
                            }
                            
                            $html = '';
                            foreach ($merchants as $merchant) {
                                $ownerName = optional($merchant->user)->name ?? 'N/A';
                                $ownerEmail = optional($merchant->user)->email ?? 'N/A';
                                $ownerPhone = optional($merchant->user)->phone ?? 'N/A';
                                $district = optional($merchant->district)->name ?? 'N/A';
                                $upazila = optional($merchant->upazila)->name ?? 'N/A';
                                
                                $tradeLicenseUrl = $merchant->trade_license_path ? asset('storage/' . $merchant->trade_license_path) : null;
                                $tradeLicenseLink = $tradeLicenseUrl 
                                    ? "<a href='{$tradeLicenseUrl}' target='_blank' class='text-primary-600 hover:underline font-semibold flex items-center gap-1'><svg class='w-4 h-4' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14'/></svg> View Trade License</a>" 
                                    : "<span class='text-gray-400 italic'>No document uploaded</span>";
                                
                                $statusBadgeClass = match($merchant->verification_status) {
                                    'verified', 'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200'
                                };
                                
                                $html .= "
                                    <div class='mb-6 last:mb-0 p-6 border border-gray-100 rounded-2xl bg-slate-50/50 shadow-sm hover:shadow-md transition duration-300'>
                                        <div class='flex flex-wrap items-center justify-between border-b border-gray-200/60 pb-4 mb-4 gap-4'>
                                            <div>
                                                <h4 class='text-lg font-bold text-slate-800 flex items-center gap-2'>
                                                    <span class='px-2.5 py-0.5 text-[10px] bg-indigo-50 border border-indigo-150 text-indigo-700 font-bold rounded-lg uppercase tracking-wider'>Shop</span>
                                                    {$merchant->shop_name}
                                                </h4>
                                                <p class='text-sm text-slate-500 mt-1 flex items-center gap-1.5'>
                                                    <svg class='w-4 h-4 text-slate-400' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'/><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 11a3 3 0 11-6 0 3 3 0 016 0z'/></svg>
                                                    {$merchant->shop_address}
                                                </p>
                                            </div>
                                            <div>
                                                <span class='px-3 py-1 text-xs font-black rounded-full capitalize border {$statusBadgeClass}'>
                                                    {$merchant->verification_status}
                                                </span>
                                            </div>
                                        </div>
                                        <div class='grid grid-cols-1 md:grid-cols-3 gap-6 text-sm'>
                                            <div class='bg-white p-4 rounded-xl border border-gray-100 shadow-sm'>
                                                <h5 class='text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 border-b border-gray-50 pb-1.5'>Merchant Owner</h5>
                                                <div class='space-y-2.5'>
                                                    <p class='text-slate-800 font-semibold flex items-center gap-2'>
                                                        <svg class='w-4 h-4 text-slate-400' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'/></svg>
                                                        {$ownerName}
                                                    </p>
                                                    <p class='text-xs text-slate-600 flex items-center gap-2'>
                                                        <svg class='w-4 h-4 text-slate-400' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'/></svg>
                                                        {$ownerEmail}
                                                    </p>
                                                    <p class='text-xs text-slate-600 flex items-center gap-2'>
                                                        <svg class='w-4 h-4 text-slate-400' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'/></svg>
                                                        {$ownerPhone}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class='bg-white p-4 rounded-xl border border-gray-100 shadow-sm'>
                                                <h5 class='text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 border-b border-gray-50 pb-1.5'>Verification Info</h5>
                                                <div class='space-y-2.5'>
                                                    <p class='text-slate-700 flex items-center gap-2 text-xs'>
                                                        <span class='text-slate-400 font-bold min-w-[50px]'>NID:</span>
                                                        <span class='font-mono font-bold text-slate-800'>{$merchant->nid_number}</span>
                                                    </p>
                                                    <p class='text-slate-700 flex items-center gap-2 text-xs'>
                                                        <span class='text-slate-400 font-bold min-w-[50px]'>Region:</span>
                                                        <span class='font-medium text-slate-800'>{$upazila}, {$district}</span>
                                                    </p>
                                                    <p class='text-slate-700 flex items-center gap-2 text-xs'>
                                                        <span class='text-slate-400 font-bold min-w-[50px]'>License:</span>
                                                        <span>{$tradeLicenseLink}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class='bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between'>
                                                <div>
                                                    <h5 class='text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 border-b border-gray-50 pb-1.5'>Bank Information</h5>
                                                    <div class='p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-700 whitespace-pre-line font-medium min-h-[60px]'>
                                                        " . (trim($merchant->bank_details) ?: 'No bank details configured.') . "
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                ";
                            }
                            return new \Illuminate\Support\HtmlString($html);
                        })
                ])
                ->columns(1)
                ->visible(fn () => \Filament\Facades\Filament::getCurrentPanel()?->getId() === 'admin'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Order ID')
                    ->html()
                    ->formatStateUsing(function ($state, $record) {
                        $formattedId = '#ORD-' . str_pad($state, 5, '0', STR_PAD_LEFT);
                        
                        static $unreadOrderIds = null;
                        if ($unreadOrderIds === null) {
                            if (auth()->check()) {
                                $unreadOrderIds = auth()->user()->unreadNotifications()
                                    ->where('type', \App\Notifications\OrderPlacedNotification::class)
                                    ->get()
                                    ->pluck('data.order_id')
                                    ->toArray();
                            } else {
                                $unreadOrderIds = [];
                            }
                        }
                        
                        $hasUnread = in_array($record->id, $unreadOrderIds);
                        
                        if ($hasUnread && $record->status === 'pending') {
                            return new \Illuminate\Support\HtmlString("
                                <div style='display: flex; align-items: center; gap: 8px;'>
                                    <span style='font-weight: 800; color: #00a859;'>{$formattedId}</span>
                                    <span style='background-color: #ff3b30; color: #ffffff; font-size: 10px; font-weight: 900; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; line-height: 1.2; box-shadow: 0 1px 3px rgba(255, 59, 48, 0.3);'>NEW</span>
                                </div>
                            ");
                        }
                        return new \Illuminate\Support\HtmlString("
                            <span style='font-weight: 700; color: #334155;'>{$formattedId}</span>
                        ");
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->user?->email),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                TextColumn::make('total_amount')
                    ->label('Amount')
                    ->money('BDT')
                    ->sortable()
                    ->weight('extrabold'),

                TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'unpaid' => 'danger',
                        'failed' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'delivered' => 'success',
                        'shipped' => 'info',
                        'confirmed' => 'primary',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                 TextColumn::make('created_at')
                    ->label('Request Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                 TextColumn::make('updated_at')
                    ->label('Processed Date')
                    ->formatStateUsing(fn ($state, $record) => ($record->status !== 'pending' && $state) ? \Carbon\Carbon::parse($state)->format('d M Y, h:i A') : '—')
                    ->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'unpaid' => 'Unpaid',
                        'failed' => 'Failed',
                    ]),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('print')
                    ->label('Print Invoice')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn (Order $record): string => route('orders.invoice', $record))
                    ->openUrlInNewTab(),
                EditAction::make()
                    ->button()
                    ->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No orders found')
            ->emptyStateDescription('When customers place orders, they will appear here.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        
        $user = auth()->user();
        if ($user && $user->hasRole('super_admin')) {
            return $query;
        }

        $panelId = \Filament\Facades\Filament::getCurrentPanel()?->getId();
        if ($panelId === 'merchant') {
            return $query->whereHas('items.product', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }
        
        return $query;
    }
}
