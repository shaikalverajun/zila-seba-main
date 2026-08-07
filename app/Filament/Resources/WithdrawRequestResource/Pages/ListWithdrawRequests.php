<?php

namespace App\Filament\Resources\WithdrawRequestResource\Pages;

use App\Filament\Resources\WithdrawRequestResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListWithdrawRequests extends ListRecords
{
    protected static string $resource = WithdrawRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make()
                ->label('Submit Withdrawal Request')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->size('lg')
                ->extraAttributes([
                    'class' => 'bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white shadow-lg rounded-full px-8 py-2 font-bold tracking-wide transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl ring-2 ring-offset-2 ring-emerald-500 ring-offset-slate-50 dark:ring-offset-slate-900',
                ])
                ->createAnother(false)
                ->modalHeading('New Withdrawal Request')
                ->modalDescription('Please fill out the form below to request a withdrawal from your available balance. Minimum withdrawal is 500৳.')
                ->modalSubmitActionLabel('Confirm & Submit')
                ->visible(fn() => auth()->user() && auth()->user()->user_type === 'merchant')
                ->mutateFormDataUsing(function (array $data): array {
                    $merchant = auth()->user()->merchant;
                    $data['merchant_id'] = $merchant->id;
                    $data['status'] = 'pending';
                    return $data;
                })
                ->form([
                    \Filament\Schemas\Components\Section::make('Withdrawal Details')
                        ->description('Enter the amount you wish to withdraw.')
                        ->icon('heroicon-o-banknotes')
                        ->schema([
                            \Filament\Forms\Components\TextInput::make('amount')
                                ->required()
                                ->numeric()
                                ->minValue(500)
                                ->label('Withdrawal Amount (৳)')
                                ->helperText(function () {
                                    $merchant = auth()->user()->merchant;
                                    $balance = $merchant ? $merchant->available_balance : 0;
                                    return new \Illuminate\Support\HtmlString("<span class='text-primary-600 font-medium'>Available Balance: ৳" . number_format($balance, 2) . "</span>");
                                })
                                ->rules([
                                    function () {
                                        return function (string $attribute, $value, \Closure $fail) {
                                            $merchant = auth()->user()->merchant;
                                            if ($merchant && $value > $merchant->available_balance) {
                                                $fail("You cannot withdraw more than your available balance (৳" . number_format($merchant->available_balance, 2) . ").");
                                            }
                                        };
                                    },
                                ]),
                        ]),
                    
                    \Filament\Schemas\Components\Section::make('Payout Destination')
                        ->description('Where should we send your funds?')
                        ->icon('heroicon-o-credit-card')
                        ->schema([
                            \Filament\Forms\Components\Select::make('payment_method')
                                ->required()
                                ->options([
                                    'bkash' => 'bKash',
                                    'nagad' => 'Nagad',
                                    'rocket' => 'Rocket',
                                    'upay' => 'Upay',
                                    'bank' => 'Bank Account',
                                ])
                                ->label('Receiving Method')
                                ->native(false),
                            \Filament\Forms\Components\TextInput::make('payment_details')
                                ->required()
                                ->label('Account Details')
                                ->placeholder('e.g. +8801XXXXXXXXX or Bank Name, A/C No'),
                            \Filament\Forms\Components\Textarea::make('notes')
                                ->label('Additional Notes (Optional)')
                                ->placeholder('Any extra information for the admin...')
                                ->rows(2)
                                ->columnSpanFull(),
                        ])->columns(2),
                ])
                ->successNotificationTitle('Withdraw request submitted successfully!')
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Resources\WithdrawRequestResource\Widgets\WithdrawStatsWidget::class,
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),

            'pending' => Tab::make('Pending')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->badge(function() {
                    $q = \App\Models\WithdrawRequest::where('status', 'pending');
                    if(auth()->user() && auth()->user()->user_type === 'merchant') {
                        $q->whereHas('merchant', fn($sq) => $sq->where('user_id', auth()->id()));
                    }
                    return $q->count();
                })
                ->badgeColor('warning'),

            'approved' => Tab::make('Approved')
                ->modifyQueryUsing(fn(Builder $query) => $query->whereIn('status', ['approved', 'completed']))
                ->badge(function() {
                    $q = \App\Models\WithdrawRequest::whereIn('status', ['approved', 'completed']);
                    if(auth()->user() && auth()->user()->user_type === 'merchant') {
                        $q->whereHas('merchant', fn($sq) => $sq->where('user_id', auth()->id()));
                    }
                    return $q->count();
                })
                ->badgeColor('success'),

            'rejected' => Tab::make('Rejected')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'rejected'))
                ->badge(function() {
                    $q = \App\Models\WithdrawRequest::where('status', 'rejected');
                    if(auth()->user() && auth()->user()->user_type === 'merchant') {
                        $q->whereHas('merchant', fn($sq) => $sq->where('user_id', auth()->id()));
                    }
                    return $q->count();
                })
                ->badgeColor('danger'),
        ];
    }
}
