<?php
 
namespace App\Filament\Resources\Users\Schemas;
 
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
 
class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $isSuperAdmin = auth()->check() && (auth()->user()->user_type === 'admin' || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Super Admin'));

        return $schema
            ->columns(2)
            ->components([
                // ─── LEFT COLUMN (main details) ───────────────────
                Section::make('Basic Information')
                    ->icon('heroicon-o-identification')
                    ->description('Personal details and system credentials.')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-user'),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(table: User::class, column: 'email', ignoreRecord: true)
                            ->validationMessages(['unique' => 'This email address is already registered.'])
                            ->prefixIcon('heroicon-o-envelope'),
                        TextInput::make('password')
                            ->password()
                            ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                            ->dehydrated(fn ($state) => filled($state))
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-lock-closed')
                            ->revealable(),
                        TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->unique(table: User::class, column: 'phone', ignoreRecord: true)
                            ->validationMessages(['unique' => 'This phone number is already registered.'])
                            ->prefixIcon('heroicon-o-phone'),
                    ])
                    ->columns(2)
                    ->columnSpan(1),

                // ─── RIGHT COLUMN (access & media) ────────────────
                Section::make('Access & Roles')
                    ->icon('heroicon-o-shield-check')
                    ->schema([
                        Select::make('user_type')
                            ->options([
                                'admin'     => 'Admin',
                                'moderator' => 'Moderator',
                                'merchant'  => 'Merchant',
                                'user'      => 'User',
                            ])
                            ->required()
                            ->native(false)
                            ->prefixIcon('heroicon-o-briefcase'),
                        Toggle::make('is_verified_merchant')
                            ->label('Verified Merchant')
                            ->helperText('Enable this to allow the user to sell products.')
                            ->onColor('success')
                            ->offColor('danger'),
                        Select::make('roles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->label('Roles (ভূমিকা)'),
                        Select::make('permissions')
                            ->multiple()
                            ->relationship('permissions', 'name')
                            ->preload()
                            ->label('Direct Permissions (সরাসরি অনুমতি)'),
                    ])
                    ->columnSpan(1),

                // ─── FULL WIDTH — Location Details ────────────────
                Section::make('Location Details')
                    ->icon('heroicon-o-map-pin')
                    ->description('Geographic assignment for localized content access.')
                    ->schema([
                        Select::make('district_id')
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Assigned District')
                            ->prefixIcon('heroicon-o-map'),
                        Select::make('upazila_id')
                            ->relationship('upazila', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Assigned Upazila')
                            ->prefixIcon('heroicon-o-building-office-2'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ─── FULL WIDTH — Merchant Details ────────────────
                Section::make('Merchant Details')
                    ->icon('heroicon-o-building-storefront')
                    ->description('Verification and shop settings for marketplace vendors.')
                    ->schema([
                        TextInput::make('shop_name')
                            ->prefixIcon('heroicon-o-shopping-bag'),
                        Textarea::make('shop_description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ─── FULL WIDTH — Media ───────────────────────────
                Section::make('Media')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('profile_image')
                            ->label('Avatar')
                            ->image()
                            ->imageEditor()
                            ->directory('users')
                            ->avatar(),
                        FileUpload::make('shop_logo')
                            ->label('Shop Logo')
                            ->image()
                            ->imageEditor()
                            ->directory('shops'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ─── FULL WIDTH — Active Sessions ─────────────────
                Section::make('Active Devices & Logged-in Sessions')
                    ->icon('heroicon-o-computer-desktop')
                    ->description('Currently active browser sessions and devices logged into this account.')
                    ->schema([
                        Placeholder::make('active_sessions')
                            ->label('')
                            ->content(function ($record) {
                                if (!$record) return 'No sessions available (unsaved user).';

                                $sessions = \Illuminate\Support\Facades\DB::table('sessions')
                                    ->where('user_id', $record->id)
                                    ->orderBy('last_activity', 'desc')
                                    ->get();

                                if ($sessions->isEmpty()) {
                                    return 'No active sessions found in database.';
                                }

                                $html = '<div style="display:flex; flex-direction:column; gap:10px; width:100%;">';
                                foreach ($sessions as $session) {
                                    $ua = $session->user_agent;
                                    $browser = 'Unknown Browser';
                                    $os = 'Unknown OS';

                                    if (preg_match('/MSIE/i', $ua) && !preg_match('/Opera/i', $ua)) { $browser = 'Internet Explorer'; }
                                    elseif (preg_match('/Firefox/i', $ua)) { $browser = 'Firefox'; }
                                    elseif (preg_match('/Chrome/i', $ua)) { $browser = 'Chrome'; }
                                    elseif (preg_match('/Safari/i', $ua)) { $browser = 'Safari'; }
                                    elseif (preg_match('/Opera/i', $ua)) { $browser = 'Opera'; }

                                    if (preg_match('/windows|win32/i', $ua)) { $os = 'Windows'; }
                                    elseif (preg_match('/macintosh|mac os x/i', $ua)) { $os = 'macOS'; }
                                    elseif (preg_match('/linux/i', $ua)) { $os = 'Linux'; }
                                    elseif (preg_match('/iphone|ipad/i', $ua)) { $os = 'iOS'; }
                                    elseif (preg_match('/android/i', $ua)) { $os = 'Android'; }

                                    $lastActive = date('Y-m-d H:i A', $session->last_activity);
                                    $isCurrent = (session()->getId() === $session->id)
                                        ? ' <span style="background:#10b981; color:#fff; font-size:9px; font-weight:800; padding:2px 8px; border-radius:100px; margin-left:8px; text-transform:uppercase; letter-spacing:0.05em;">CURRENT SESSION</span>'
                                        : '';

                                    $html .= "
                                        <div style='padding:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 2px rgba(0,0,0,0.02);'>
                                            <div>
                                                <strong style='font-size:13px; color:#1e293b;'>{$os} — {$browser}</strong>{$isCurrent}
                                                <div style='font-size:11px; color:#64748b; margin-top:3px;'>IP Address: <span style='font-family:monospace;'>{$session->ip_address}</span></div>
                                            </div>
                                            <div style='font-size:11px; color:#94a3b8; text-align:right; font-weight:500;'>
                                                Last Active: {$lastActive}
                                            </div>
                                        </div>
                                    ";
                                }
                                $html .= '</div>';

                                return new \Illuminate\Support\HtmlString($html);
                            })
                    ])
                    ->columnSpanFull()
                    ->visible($isSuperAdmin),
            ]);
    }
}
