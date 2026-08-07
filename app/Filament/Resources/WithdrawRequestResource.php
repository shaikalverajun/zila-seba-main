<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawRequestResource\Pages;
use App\Models\WithdrawRequest;
use App\Notifications\WithdrawApprovedNotification;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WithdrawRequestResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'MARKETPLACE & COMMERCE';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?int $navigationSort = 6;

                    
    

    public static function getNavigationBadge(): ?string
    {
        $query = WithdrawRequest::where('status', 'pending');
        if (auth()->user() && auth()->user()->user_type === 'merchant') {
            $query->whereHas('merchant', fn($q) => $q->where('user_id', auth()->id()));
        }
        $count = $query->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Schemas\Components\Grid::make(1)
                ->schema([
                    Section::make('Payout Information & Audit')
                        ->description('Invoice details, receiving account, and live financial audit context.')
                        ->icon('heroicon-o-banknotes')
                        ->schema([
                            \Filament\Forms\Components\Placeholder::make('payout_card')
                                ->label('')
                                ->content(function ($record) {
                                    if (!$record) return null;

                                    // Calculate finance stats for the merchant
                                    $merchant = $record->merchant;
                                    $earningsStr = '—';
                                    $paidStr = '—';
                                    $balanceStr = '—';

                                    if ($merchant) {
                                        $user = $merchant->user;
                                        if ($user) {
                                            $productIds = \App\Models\Product::where('user_id', $user->id)->pluck('id');
                                            $totalEarned = (float) \App\Models\OrderItem::whereIn('product_id', $productIds)
                                                ->whereHas('order', fn($q) =>
                                                    $q->whereIn('payment_status', ['paid', 'completed'])
                                                      ->orWhereIn('status', ['delivered', 'completed'])
                                                )
                                                ->selectRaw('SUM(price * quantity) as total')
                                                ->value('total') ?? 0;

                                            $totalApproved = (float) $merchant->withdrawRequests()->whereIn('status', ['approved', 'completed'])->sum('amount');
                                            $totalPending = (float) $merchant->withdrawRequests()->where('status', 'pending')->sum('amount');
                                            $availableBalance = max(0.0, $totalEarned - $totalApproved - $totalPending);

                                            $earningsStr = '৳' . number_format($totalEarned, 2);
                                            $paidStr = '৳' . number_format($totalApproved, 2);
                                            $balanceStr = '৳' . number_format($availableBalance, 2);
                                        }
                                    }

                                    $statusColors = match ($record->status) {
                                        'approved', 'completed' => ['bg' => 'rgba(52, 211, 153, 0.1)', 'text' => '#34d399', 'border' => 'rgba(52, 211, 153, 0.2)'],
                                        'pending' => ['bg' => 'rgba(245, 158, 11, 0.1)', 'text' => '#f59e0b', 'border' => 'rgba(245, 158, 11, 0.2)'],
                                        'rejected' => ['bg' => 'rgba(244, 63, 94, 0.1)', 'text' => '#f43f5e', 'border' => 'rgba(244, 63, 94, 0.2)'],
                                        default => ['bg' => 'rgba(107, 114, 128, 0.1)', 'text' => '#9ca3af', 'border' => 'rgba(107, 114, 128, 0.2)'],
                                    };

                                    $channelColor = match (strtolower($record->payment_method)) {
                                        'bkash' => ['bg' => 'rgba(219, 39, 119, 0.15)', 'text' => '#f472b6', 'border' => 'rgba(219, 39, 119, 0.3)'],
                                        'nagad' => ['bg' => 'rgba(217, 119, 6, 0.15)', 'text' => '#fbbf24', 'border' => 'rgba(217, 119, 6, 0.3)'],
                                        'rocket' => ['bg' => 'rgba(147, 51, 234, 0.15)', 'text' => '#c084fc', 'border' => 'rgba(147, 51, 234, 0.3)'],
                                        'upay' => ['bg' => 'rgba(2, 132, 199, 0.15)', 'text' => '#38bdf8', 'border' => 'rgba(2, 132, 199, 0.3)'],
                                        'bank' => ['bg' => 'rgba(5, 150, 105, 0.15)', 'text' => '#34d399', 'border' => 'rgba(5, 150, 105, 0.3)'],
                                        default => ['bg' => 'rgba(71, 85, 105, 0.15)', 'text' => '#94a3b8', 'border' => 'rgba(71, 85, 105, 0.3)'],
                                    };

                                    $shopName = $record->merchant?->shop_name ?? 'No Shop Name';
                                    $ownerName = $record->merchant?->user?->name ?? 'No Owner Name';
                                    $ownerEmail = $record->merchant?->user?->email ?? 'No Email';
                                    $method = strtoupper($record->payment_method);
                                    $amount = number_format($record->amount, 2);

                                    $profileLink = '';
                                    if (auth()->user() && auth()->user()->user_type !== 'merchant') {
                                        $profileLink = "<div style='margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.08);'>
                                            <a href='/admin/zila-hat/{$record->merchant_id}/edit' style='display: inline-flex; align-items: center; font-size: 12px; color: #818cf8; text-decoration: none; font-weight: 600;'>
                                                <svg style='width: 12px; height: 12px; display: inline-block; vertical-align: middle; margin-right: 4px;' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                    <path stroke-linecap='round' stroke-linejoin='round' d='M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25' />
                                                </svg>
                                                View Merchant Profile
                                            </a>
                                        </div>";
                                    }

                                    return new \Illuminate\Support\HtmlString("
                                        <div style='background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px; color: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); position: relative; overflow: hidden; font-family: sans-serif; box-sizing: border-box; width: 100%;'>
                                            <!-- Decorative back glow -->
                                            <div style='position: absolute; right: 0; top: 0; margin-right: -64px; margin-top: -64px; width: 160px; height: 160px; border-radius: 9999px; background: rgba(16, 185, 129, 0.08); filter: blur(40px); pointer-events: none;'></div>
                                            <div style='position: absolute; left: 0; bottom: 0; margin-left: -64px; margin-mb: -64px; width: 160px; height: 160px; border-radius: 9999px; background: rgba(99, 102, 241, 0.08); filter: blur(40px); pointer-events: none;'></div>

                                            <div style='display: flex; flex-direction: row; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; flex-wrap: wrap; gap: 16px; position: relative; z-index: 2;'>
                                                <div>
                                                    <p style='font-size: 11px; text-transform: uppercase; letter-spacing: 0.1em; color: #94a3b8; font-weight: 600; margin: 0;'>Withdrawal Payout Details</p>
                                                    <div style='display: flex; align-items: baseline; gap: 8px; margin-top: 4px; flex-wrap: wrap;'>
                                                        <span style='font-size: 28px; font-weight: 800; color: #34d399; letter-spacing: -0.025em; line-height: 1;'>৳{$amount}</span>
                                                        <span style='display: inline-flex; align-items: center; border-radius: 9999px; padding: 2px 10px; font-size: 11px; font-weight: 600; border: 1px solid {$statusColors['border']}; background: {$statusColors['bg']}; color: {$statusColors['text']}; line-height: 1.25; margin-left: 4px;'>
                                                            " . ucfirst($record->status) . "
                                                        </span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span style='display: inline-flex; align-items: center; border-radius: 12px; padding: 6px 14px; font-size: 11px; font-weight: 700; border: 1px solid {$channelColor['border']}; background: {$channelColor['bg']}; color: {$channelColor['text']}; text-transform: uppercase; line-height: 1.25;'>
                                                        <svg style='width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 6px;' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                            <path stroke-linecap='round' stroke-linejoin='round' d='M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z' />
                                                        </svg>
                                                        {$method} Channel
                                                    </span>
                                                </div>
                                            </div>

                                            <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; padding-top: 20px; position: relative; z-index: 2;'>
                                                <div style='box-sizing: border-box;'>
                                                    <p style='font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600; margin: 0 0 8px 0;'>Recipient & Shop</p>
                                                    <div style='background: rgba(15, 23, 42, 0.4); border-radius: 12px; padding: 16px; border: 1px solid rgba(255,255,255,0.05); min-height: 130px; display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box;'>
                                                        <div>
                                                            <p style='font-weight: 700; color: #f8fafc; font-size: 16px; margin: 0 0 4px 0;'>{$shopName}</p>
                                                            <p style='color: #cbd5e1; margin: 0 0 2px 0; font-size: 13px;'>Owner: <span style='font-weight: 600;'>{$ownerName}</span></p>
                                                            <p style='font-size: 12px; color: #94a3b8; margin: 0;'>{$ownerEmail}</p>
                                                        </div>
                                                        {$profileLink}
                                                    </div>
                                                </div>

                                                <div style='box-sizing: border-box;'>
                                                    <p style='font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600; margin: 0 0 8px 0;'>Receiving Account Info</p>
                                                    <div style='background: rgba(15, 23, 42, 0.4); border-radius: 12px; padding: 16px; border: 1px solid rgba(255,255,255,0.05); min-height: 130px; display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box;'>
                                                        <div>
                                                            <p style='font-family: monospace; font-weight: 700; color: #f8fafc; font-size: 15px; margin: 0 0 4px 0; letter-spacing: 0.05em; word-break: break-all;'>{$record->payment_details}</p>
                                                            <p style='font-size: 12px; color: #94a3b8; margin: 0; line-height: 1.4;'>Please verify this account details before sending payments.</p>
                                                        </div>
                                                        <div style='margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.08); font-size: 12px; color: #94a3b8;'>
                                                            Status: <span style='font-weight: 600; color: #e2e8f0;'>" . ($record->approved_at ? 'Processed' : 'Awaiting Payment') . "</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div style='margin-top: 24px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; position: relative; z-index: 2;'>
                                                <p style='font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600; margin: 0 0 12px 0;'>Merchant Financial Context</p>
                                                <div style='display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;'>
                                                    <div style='background: rgba(15, 23, 42, 0.2); border-radius: 12px; padding: 12px; border: 1px solid rgba(255,255,255,0.05); text-align: center; box-sizing: border-box;'>
                                                        <p style='font-size: 11px; color: #94a3b8; font-weight: 500; margin: 0 0 4px 0;'>Total Sales</p>
                                                        <p style='font-weight: 700; color: #e2e8f0; font-size: 14px; margin: 0;'>{$earningsStr}</p>
                                                    </div>
                                                    <div style='background: rgba(15, 23, 42, 0.2); border-radius: 12px; padding: 12px; border: 1px solid rgba(255,255,255,0.05); text-align: center; box-sizing: border-box;'>
                                                        <p style='font-size: 11px; color: #94a3b8; font-weight: 500; margin: 0 0 4px 0;'>Paid Payouts</p>
                                                        <p style='font-weight: 700; color: #e2e8f0; font-size: 14px; margin: 0;'>{$paidStr}</p>
                                                    </div>
                                                    <div style='background: rgba(52, 211, 153, 0.05); border-radius: 12px; padding: 12px; border: 1px solid rgba(52, 211, 153, 0.15); text-align: center; box-sizing: border-box;'>
                                                        <p style='font-size: 11px; color: #a7f3d0; font-weight: 600; margin: 0 0 4px 0;'>Available Balance</p>
                                                        <p style='font-weight: 800; color: #6ee7b7; font-size: 14px; margin: 0;'>{$balanceStr}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ");
                                }),
                        ]),

                    Section::make('Moderation & Status')
                        ->description('Process this withdrawal request.')
                        ->icon('heroicon-o-cog-8-tooth')
                        ->schema([
                            Select::make('status')
                                ->label('Request Status')
                                ->options([
                                    'pending'   => 'Pending',
                                    'approved'  => 'Approved / Paid',
                                    'rejected'  => 'Rejected',
                                    'completed' => 'Completed',
                                ])
                                ->required(),
                            TextInput::make('transaction_id')
                                ->label('Transaction ID')
                                ->placeholder('e.g. TXN1234567890')
                                ->helperText('Enter the digital receipt number for the payment transfer.'),
                            Textarea::make('admin_note')
                                ->label('Internal / Rejection Note')
                                ->rows(3)
                                ->placeholder('Write verification notes or rejection reasons here...')
                                ->columnSpanFull(),
                        ])->columns(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('merchant.shop_name')
                    ->label('Merchant / Shop')
                    ->searchable(query: function ($query, $search) {
                        return $query->whereHas('merchant', fn ($q) => $q->where('shop_name', 'like', "%{$search}%"))
                            ->orWhereHas('merchant.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                    })
                    ->sortable()
                    ->visible(fn() => auth()->user() && auth()->user()->user_type !== 'merchant')
                    ->formatStateUsing(function ($state, $record) {
                        $shopName = $record->merchant?->shop_name ?? 'No Shop Name';
                        if ($record->status === 'pending') {
                            return new \Illuminate\Support\HtmlString("
                                <div class='flex items-center gap-2'>
                                    <span class='font-bold text-gray-900 dark:text-white'>{$shopName}</span>
                                    <span class='px-1.5 py-0.5 text-[9px] bg-amber-500 text-white rounded font-black tracking-wider uppercase animate-pulse'>New</span>
                                </div>
                            ");
                        }
                        return new \Illuminate\Support\HtmlString("<span class='font-bold text-gray-900 dark:text-white'>{$shopName}</span>");
                    })
                    ->description(fn ($record) => ($record->merchant?->user?->name ?? '—') . ' (' . ($record->merchant?->shop_phone ?? $record->merchant?->user?->phone ?? 'No Phone') . ')'),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Payout Channel')
                    ->badge()
                    ->icon(fn (string $state): string => match (strtolower($state)) {
                        'bank' => 'heroicon-m-building-library',
                        default => 'heroicon-m-device-phone-mobile',
                    })
                    ->color(fn(string $state): string => match(strtolower($state)) {
                        'bkash'  => 'danger',
                        'nagad'  => 'warning',
                        'rocket' => 'purple',
                        'upay'   => 'info',
                        'bank'   => 'success',
                        default  => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => strtoupper($state))
                    ->description(fn ($record) => $record->payment_details)
                    ->searchable(query: function ($query, $search) {
                        return $query->where('payment_details', 'like', "%{$search}%")
                            ->orWhere('payment_method', 'like', "%{$search}%");
                    }),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->formatStateUsing(fn($state) => '৳' . number_format($state, 2))
                    ->weight('bold')
                    ->size('lg')
                    ->color(fn ($record) => match ($record->status) {
                        'approved', 'completed' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->icon(fn(string $state): string => match($state) {
                        'pending'   => 'heroicon-m-clock',
                        'approved'  => 'heroicon-m-check-circle',
                        'completed' => 'heroicon-m-check-badge',
                        'rejected'  => 'heroicon-m-x-circle',
                        default     => 'heroicon-m-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match($state) {
                        'pending'   => 'warning',
                        'approved'  => 'success',
                        'completed' => 'success',
                        'rejected'  => 'danger',
                        default     => 'gray',
                    })
                    ->extraAttributes(fn ($record) => $record->status === 'pending' ? ['class' => 'animate-pulse'] : [])
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->description(function ($record) {
                        if ($record->transaction_id) {
                            return "Txn ID: " . $record->transaction_id;
                        }
                        if ($record->status === 'rejected' && $record->admin_note) {
                            return \Illuminate\Support\Str::limit($record->admin_note, 25);
                        }
                        return null;
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Timeline')
                    ->formatStateUsing(fn ($state) => $state->diffForHumans())
                    ->sortable()
                    ->description(function ($record) {
                        $created = $record->created_at->format('d M Y, h:i A');
                        if (in_array($record->status, ['approved', 'completed'])) {
                            $date = $record->approved_at ?? $record->updated_at;
                            return 'Req: ' . $created . ' | Paid: ' . \Carbon\Carbon::parse($date)->format('d M Y, h:i A');
                        }
                        if ($record->status === 'rejected') {
                            $date = $record->rejected_at ?? $record->updated_at;
                            return 'Req: ' . $created . ' | Rej: ' . \Carbon\Carbon::parse($date)->format('d M Y, h:i A');
                        }
                        return 'Requested: ' . $created;
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'approved'  => 'Approved',
                        'rejected'  => 'Rejected',
                        'completed' => 'Completed',
                    ])
                    ->attribute('status'),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->options([
                        'bkash'  => 'bKash',
                        'nagad'  => 'Nagad',
                        'rocket' => 'Rocket',
                        'upay'   => 'Upay',
                        'bank'   => 'Bank',
                    ])
                    ->attribute('payment_method'),
                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn(Builder $q) => $q->whereDate('created_at', today())),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->form([
                        TextInput::make('transaction_id')
                            ->label('Transaction ID')
                            ->required()
                            ->placeholder('e.g. TXN8AB3C21F'),
                        Textarea::make('admin_note')
                            ->label('Note (optional)')
                            ->rows(2),
                    ])
                    ->visible(fn(WithdrawRequest $r) => $r->status === 'pending' && auth()->user() && auth()->user()->user_type !== 'merchant')
                    ->action(function (WithdrawRequest $record, array $data) {
                        $record->update([
                            'status'           => 'approved',
                            'transaction_id'   => $data['transaction_id'],
                            'admin_note'       => $data['admin_note'] ?? null,
                            'approved_at'      => now(),
                            'processing_until' => null,
                        ]);

                        try {
                            $user = $record->merchant?->user;
                            if ($user) {
                                $user->notify(new WithdrawApprovedNotification($record));
                            }
                        } catch (\Exception $e) {}

                        FilamentNotification::make()
                            ->title('Withdraw Approved')
                            ->body('Payment approved. Txn ID: ' . $data['transaction_id'])
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        Textarea::make('admin_note')
                            ->label('Rejection Reason')
                            ->required()
                            ->rows(3),
                    ])
                    ->visible(fn(WithdrawRequest $r) => $r->status === 'pending' && auth()->user() && auth()->user()->user_type !== 'merchant')
                    ->action(function (WithdrawRequest $record, array $data) {
                        $record->update([
                            'status'           => 'rejected',
                            'admin_note'       => $data['admin_note'],
                            'rejected_at'      => now(),
                            'processing_until' => null,
                        ]);

                        FilamentNotification::make()
                            ->title('Withdraw Rejected')
                            ->body('Request has been rejected.')
                            ->warning()
                            ->send();
                    }),

                ViewAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWithdrawRequests::route('/'),
            'view'  => Pages\ViewWithdrawRequest::route('/{record}'),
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
            return $query->whereHas('merchant', fn($q) => $q->where('user_id', auth()->id()));
        }
        
        return $query;
    }
}
