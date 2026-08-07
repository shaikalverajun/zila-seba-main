<?php

namespace App\Filament\Resources\Merchants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MerchantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('shop_name')
                    ->label('Shop Info')
                    ->searchable()
                    ->formatStateUsing(function ($state, $record) {
                        $user = $record->user;
                        $logoUrl = null;
                        if ($user) {
                            if ($user->shop_logo) {
                                $logoUrl = asset('storage/' . $user->shop_logo);
                            } elseif ($user->profile_image) {
                                $logoUrl = asset('storage/' . $user->profile_image);
                            }
                        }
                        
                        $avatarHtml = '';
                        if ($logoUrl) {
                            $avatarHtml = "<img src='{$logoUrl}' class='w-10 h-10 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shadow-sm' onerror=\"this.style.display='none';\" />";
                        } else {
                            $initials = strtoupper(substr($state ?? 'M', 0, 2));
                            $gradient = match ($record->verification_status) {
                                'verified' => 'from-emerald-500 to-teal-500',
                                'pending' => 'from-amber-500 to-orange-500',
                                default => 'from-slate-400 to-slate-600',
                            };
                            $avatarHtml = "
                                <div class='w-10 h-10 rounded-xl bg-gradient-to-tr {$gradient} flex items-center justify-center text-white font-extrabold text-sm shadow-sm'>
                                    {$initials}
                                </div>
                            ";
                        }
                        
                        $statusBadge = '';
                        if ($record->verification_status === 'pending') {
                            $statusBadge = "<span class='inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-500 text-white animate-pulse'>New</span>";
                        } elseif ($record->verification_status === 'verified') {
                            $statusBadge = "<span class='inline-flex items-center text-emerald-500' title='Verified Merchant'>
                                <svg class='w-4 h-4' style='width: 16px; height: 16px; min-width: 16px; display: inline-block;' fill='currentColor' viewBox='0 0 20 20'>
                                    <path fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z' clip-rule='evenodd' />
                                </svg>
                            </span>";
                        }
                        
                        $escapedDesc = e(\Str::limit($record->shop_description ?? '', 60));
                        
                        return new \Illuminate\Support\HtmlString("
                            <div class='flex items-center gap-3 py-1'>
                                {$avatarHtml}
                                <div class='flex flex-col'>
                                    <div class='flex items-center gap-1.5'>
                                        <span class='font-black text-slate-800 dark:text-slate-200 text-sm'>{$state}</span>
                                        {$statusBadge}
                                    </div>
                                    <span class='text-[11px] text-slate-400 dark:text-slate-500 font-medium leading-relaxed max-w-[200px] truncate'>{$escapedDesc}</span>
                                </div>
                            </div>
                        ");
                    })
                    ->html(),

                TextColumn::make('user.name')
                    ->label('Owner')
                    ->searchable()
                    ->formatStateUsing(function ($state, $record) {
                        $user = $record->user;
                        if (!$user) return '—';
                        
                        $avatarUrl = $user->profile_image ? asset('storage/' . $user->profile_image) : null;
                        $avatarHtml = '';
                        if ($avatarUrl) {
                            $avatarHtml = "<img src='{$avatarUrl}' class='w-7 h-7 rounded-full object-cover border border-slate-100 dark:border-slate-800 shadow-sm' onerror=\"this.style.display='none';\" />";
                        } else {
                            $initials = strtoupper(substr($state ?? 'U', 0, 1));
                            $avatarHtml = "
                                <div class='w-7 h-7 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-350 text-[10px] font-black border border-slate-200/50 dark:border-slate-700/50 shadow-sm'>
                                    {$initials}
                                </div>
                            ";
                        }
                        
                        return new \Illuminate\Support\HtmlString("
                            <div class='flex items-center gap-2 py-0.5'>
                                {$avatarHtml}
                                <div class='flex flex-col'>
                                    <span class='font-bold text-slate-800 dark:text-slate-200 text-xs'>{$state}</span>
                                    <span class='text-[10px] text-slate-400 dark:text-slate-500 font-semibold'>{$user->email}</span>
                                </div>
                            </div>
                        ");
                    })
                    ->html(),

                TextColumn::make('shop_phone')
                    ->label('Contact')
                    ->searchable()
                    ->formatStateUsing(function ($state, $record) {
                        $phone = $state;
                        $email = $record->shop_email ?? 'No email';
                        $whatsapp = $record->whatsapp_number;
                        
                        $whatsappIcon = '';
                        if ($whatsapp) {
                            $whatsappUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $whatsapp);
                            $whatsappIcon = "
                                <a href='{$whatsappUrl}' target='_blank' class='inline-flex items-center justify-center p-0.5 rounded-md hover:bg-emerald-50 text-emerald-500 transition-colors' title='Chat on WhatsApp'>
                                    <svg class='w-3.5 h-3.5' style='width: 14px; height: 14px; min-width: 14px; display: inline-block;' fill='currentColor' viewBox='0 0 24 24'>
                                        <path d='M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.248 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.458L0 24zm6.262-4.25c1.62.96 3.208 1.488 4.743 1.489 5.485.002 9.948-4.46 9.95-9.95.002-2.66-1.033-5.161-2.91-7.04C16.229 2.37 13.73 1.336 12.007 1.336c-5.49 0-9.953 4.463-9.957 9.953-.002 1.77.472 3.498 1.373 5.06l-.996 3.635 3.63-1.022zm10.742-5.467c-.29-.145-1.716-.848-1.98-.942-.266-.096-.46-.145-.652.146-.192.29-.744.943-.912 1.135-.167.19-.336.217-.626.072-1.353-.678-2.28-1.196-3.21-2.788-.247-.425.247-.395.706-1.314.076-.153.038-.288-.018-.403-.056-.115-.46-1.11-.63-1.52-.167-.403-.336-.347-.46-.347h-.394c-.135 0-.356.05-.543.254-.187.203-.715.7-.715 1.7s.728 1.97 1.295 2.54c.567.57 2.342 3.58 5.674 5.016 2.02.87 2.875.96 3.86.758.55-.113 1.716-.7 1.958-1.378.24-.678.24-1.258.17-1.377-.07-.12-.26-.19-.55-.335z'/>
                                    </svg>
                                </a>
                            ";
                        }
                        
                        return new \Illuminate\Support\HtmlString("
                            <div class='flex flex-col py-0.5'>
                                <div class='flex items-center gap-1.5'>
                                    <span class='font-bold text-slate-800 dark:text-slate-200 text-xs'>{$phone}</span>
                                    {$whatsappIcon}
                                </div>
                                <span class='text-[10px] text-slate-400 dark:text-slate-500 font-semibold hover:text-indigo-500 transition-colors'>{$email}</span>
                            </div>
                        ");
                    })
                    ->html(),

                TextColumn::make('productCategory.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(function ($state, $record) {
                        if ($state) {
                            return new \Illuminate\Support\HtmlString("
                                <span class='inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-650 dark:bg-slate-800 dark:text-slate-350 border border-slate-200/50 dark:border-slate-700/50'>
                                    " . e($state) . "
                                </span>
                            ");
                        }
                        if ($record->suggested_category) {
                            return new \Illuminate\Support\HtmlString("
                                <span class='inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-500/10 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400 border border-amber-500/20 animate-pulse' title='Suggested Category'>
                                    New: " . e($record->suggested_category) . "
                                </span>
                            ");
                        }
                        return '—';
                    })
                    ->html(),

                TextColumn::make('shop_address')
                    ->label('Location')
                    ->searchable(query: function ($query, $search) {
                        $query->where('shop_address', 'like', "%{$search}%")
                            ->orWhereHas('division', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('district', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('upazila', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                    })
                    ->formatStateUsing(function ($state, $record) {
                        $upazila = $record->upazila?->name ?? 'Unknown Upazila';
                        $district = $record->district?->name ?? '';
                        $division = $record->division?->name ?? '';
                        
                        $districtBadge = '';
                        if ($district) {
                            $districtBadge = "
                                <span style='
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 4px;
                                    padding: 2px 8px;
                                    background: rgba(99, 102, 241, 0.08);
                                    color: #4f46e5;
                                    font-size: 10px;
                                    font-weight: 600;
                                    border-radius: 6px;
                                    border: 1px solid rgba(99, 102, 241, 0.15);
                                    backdrop-filter: blur(4px);
                                ' class='dark:text-indigo-400 dark:border-indigo-500/30 dark:bg-indigo-500/10'>
                                    <span style='width: 4px; height: 4px; border-radius: 50%; background-color: currentColor;'></span>
                                    {$district}
                                </span>
                            ";
                        }

                        $divisionBadge = '';
                        if ($division) {
                            $divisionBadge = "
                                <span style='
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 4px;
                                    padding: 2px 8px;
                                    background: rgba(16, 185, 129, 0.08);
                                    color: #059669;
                                    font-size: 10px;
                                    font-weight: 600;
                                    border-radius: 6px;
                                    border: 1px solid rgba(16, 185, 129, 0.15);
                                    backdrop-filter: blur(4px);
                                ' class='dark:text-emerald-400 dark:border-emerald-500/30 dark:bg-emerald-500/10'>
                                    <span style='width: 4px; height: 4px; border-radius: 50%; background-color: currentColor;'></span>
                                    {$division}
                                </span>
                            ";
                        }
                        
                        $fullAddr = e($record->shop_address ?? '');
                        
                        $iconContainer = "
                            <div style='
                                position: relative;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                width: 36px;
                                height: 36px;
                                min-width: 36px;
                                background: linear-gradient(135deg, #f43f5e, #f97316);
                                border-radius: 10px;
                                box-shadow: 0 4px 12px rgba(244, 63, 94, 0.25);
                                z-index: 1;
                            ' class='ring-2 ring-white dark:ring-slate-900'>
                                <svg style='width: 18px; height: 18px; color: white; fill: none; stroke: currentColor; stroke-width: 2;' viewBox='0 0 24 24'>
                                    <path stroke-linecap='round' stroke-linejoin='round' d='M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z' />
                                    <path stroke-linecap='round' stroke-linejoin='round' d='M15 11a3 3 0 11-6 0 3 3 0 016 0z' />
                                </svg>
                                <div style='
                                    position: absolute;
                                    bottom: -3px;
                                    right: -3px;
                                    width: 12px;
                                    height: 12px;
                                    background-color: #10b981;
                                    border-radius: 50%;
                                ' class='border-2 border-white dark:border-slate-900 shadow-sm'></div>
                            </div>
                        ";
                        
                        return new \Illuminate\Support\HtmlString("
                            <div class='group' style='display: flex; align-items: flex-start; gap: 12px; padding: 6px 0; font-family: Inter, system-ui, sans-serif;'>
                                {$iconContainer}
                                <div style='display: flex; flex-direction: column; min-width: 0;'>
                                    <div style='display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-bottom: 4px;'>
                                        <span class='text-slate-900 dark:text-white transition-colors group-hover:text-rose-500 dark:group-hover:text-rose-400' style='font-size: 14px; font-weight: 700; letter-spacing: -0.01em; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;'>{$upazila}</span>
                                        {$districtBadge}
                                        {$divisionBadge}
                                    </div>
                                    <div style='display: flex; align-items: center; gap: 6px; opacity: 0.85;'>
                                        <svg style='width: 14px; height: 14px; color: #64748b; flex-shrink: 0;' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' />
                                        </svg>
                                        <span class='text-slate-500 dark:text-slate-400' style='font-size: 12px; font-weight: 500; max-width: 240px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='{$fullAddr}'>{$fullAddr}</span>
                                    </div>
                                </div>
                            </div>
                        ");
                    })
                    ->html(),

                TextColumn::make('verification_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Request Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Processed Date')
                    ->formatStateUsing(fn ($state, $record) => ($record->verification_status !== 'pending' && $state) ? \Carbon\Carbon::parse($state)->format('d M Y, h:i A') : '—')
                    ->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('verification_status')
                    ->label('Verification Status')
                    ->options([
                        'pending' => 'Pending Review',
                        'verified' => 'Verified / Approved',
                        'rejected' => 'Rejected',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('product_category_id')
                    ->label('Category')
                    ->relationship('productCategory', 'name'),
                \Filament\Tables\Filters\SelectFilter::make('division_id')
                    ->label('Division')
                    ->relationship('division', 'name'),
                \Filament\Tables\Filters\SelectFilter::make('district_id')
                    ->label('District')
                    ->relationship('district', 'name'),
            ])
            ->recordActions([
                EditAction::make()
                    ->button()
                    ->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No merchants found')
            ->emptyStateDescription('Start by onboarding a new merchant or refining your search criteria.')
            ->emptyStateIcon('heroicon-o-building-storefront');
    }
}
