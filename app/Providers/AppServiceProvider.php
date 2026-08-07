<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ─── Dynamic Resend API & Mail Config ──────────────────────────────
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $resendKey = \App\Models\Setting::get('resend_api_key', env('RESEND_API_KEY'));
                $mailDriver = \App\Models\Setting::get('mail_mailer', env('MAIL_MAILER', 'resend'));
                $fromAddress = \App\Models\Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'info@zilaseba.com'));
                $fromName = \App\Models\Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'Zila Seba BD'));

                if ($resendKey) {
                    config([
                        'services.resend.key' => $resendKey,
                        'mail.mailers.smtp.transport' => 'smtp',
                        'mail.mailers.smtp.host' => 'smtp.resend.com',
                        'mail.mailers.smtp.port' => 465,
                        'mail.mailers.smtp.encryption' => 'ssl',
                        'mail.mailers.smtp.username' => 'resend',
                        'mail.mailers.smtp.password' => $resendKey,
                    ]);
                }
                if ($mailDriver) {
                    config(['mail.default' => $mailDriver]);
                }
                if ($fromAddress) {
                    config(['mail.from.address' => $fromAddress]);
                }
                if ($fromName) {
                    config(['mail.from.name' => $fromName]);
                }
            }
        } catch (\Throwable $e) {}

        // Register custom trigger for Database Notifications (plays sound when count increases)
        \Filament\Notifications\Livewire\DatabaseNotifications::trigger('filament.notifications.database-notifications-trigger');

        // ─── Admin Real-Time Notification Observers ───────────────────────
        \App\Models\Order::created(fn ($m) => \App\Observers\AdminNotificationObserver::orderCreated($m));
        \App\Models\MarketplacePost::created(fn ($m) => \App\Observers\AdminNotificationObserver::marketplacePostCreated($m));
        \App\Models\Event::created(fn ($m) => \App\Observers\AdminNotificationObserver::eventCreated($m));
        \App\Models\ServiceEntry::created(fn ($m) => \App\Observers\AdminNotificationObserver::serviceEntryCreated($m));
        \App\Models\JobPost::created(fn ($m) => \App\Observers\AdminNotificationObserver::jobPostCreated($m));
        \App\Models\User::created(fn ($m) => \App\Observers\AdminNotificationObserver::userCreated($m));
        \App\Models\Merchant::created(fn ($m) => \App\Observers\AdminNotificationObserver::merchantCreated($m));
        \App\Models\HelicopterBooking::created(fn ($m) => \App\Observers\AdminNotificationObserver::helicopterBookingCreated($m));


        \Illuminate\Support\Facades\Gate::before(function ($user, $ability, $arguments) {
            // 1. Admins have absolute access
            if ($user->hasRole('super_admin') || $user->hasRole('Super Admin') || $user->hasRole('admin') || $user->hasRole('Admin') || $user->user_type === 'admin') {
                return true;
            }

            // 2. Identify the target model class
            $modelClass = null;
            $modelInstance = null;
            if (!empty($arguments)) {
                $firstArg = $arguments[0];
                if (is_string($firstArg)) {
                    $modelClass = $firstArg;
                } elseif (is_object($firstArg)) {
                    $modelClass = get_class($firstArg);
                    $modelInstance = $firstArg;
                }
            }

            if (!$modelClass) {
                return null;
            }

            // 3. Moderator Access Rules
            if ($user->hasRole('moderator') || $user->user_type === 'moderator') {
                $allowedModeratorModels = [
                    \App\Models\MarketplacePost::class,
                    \App\Models\Donor::class,
                    \App\Models\BloodRequest::class,
                    \App\Models\Notice::class,
                    \App\Models\JobPost::class,
                    \App\Models\Merchant::class,
                    \App\Models\Banner::class,
                    \App\Models\Upazila::class,
                    \App\Models\ServiceEntry::class,
                    \App\Models\Product::class,
                    \App\Models\Order::class,
                    \App\Models\WithdrawRequest::class,
                    \App\Models\Event::class,
                    \App\Models\Attraction::class,
                    \App\Models\BlogPost::class,
                    \App\Models\User::class,
                    // Reference and support models
                    \App\Models\ProductReview::class,
                    \App\Models\JobReport::class,
                    \App\Models\District::class,
                    \App\Models\Division::class,
                    \App\Models\ProductCategory::class,
                    \App\Models\MarketplaceCategory::class,
                    \App\Models\ServiceCategory::class,
                    \App\Models\EventCategory::class,
                    \App\Models\BlogCategory::class,
                    \App\Models\Faq::class,
                ];

                if (in_array($modelClass, $allowedModeratorModels)) {
                    // Check if the user has the permission (via role or direct permission)
                    $abilityMap = [
                        'viewAny' => 'view_any',
                        'view' => 'view',
                        'create' => 'create',
                        'update' => 'update',
                        'delete' => 'delete',
                    ];

                    $permissionName = isset($abilityMap[$ability])
                        ? $abilityMap[$ability] . '_' . \Illuminate\Support\Str::snake(class_basename($modelClass))
                        : $ability;

                    // If Spatie permission exists in database and user doesn't have it, deny access
                    if (\Spatie\Permission\Models\Permission::where('name', $permissionName)->exists()) {
                        if (!$user->hasPermissionTo($permissionName)) {
                            return false;
                        }
                    }

                    // Scope record-level updates/deletions and detail views to their district
                    if ($modelInstance && in_array($ability, ['update', 'delete', 'view'])) {
                        // Allow moderator to always view/edit their own profile
                        if ($modelClass === \App\Models\User::class && $modelInstance->id === $user->id) {
                            return true;
                        }
                        if (isset($modelInstance->district_id) && $user->district_id) {
                            return $modelInstance->district_id === $user->district_id;
                        }
                    }
                    return true;
                }

                return false;
            }

            // 4. Merchant Access Rules
            if ($user->user_type === 'merchant') {
                $allowedMerchantModels = [
                    \App\Models\Product::class,
                    \App\Models\Order::class,
                    \App\Models\WithdrawRequest::class,
                    \App\Models\Attribute::class,
                    \App\Models\ProductCategory::class,
                ];

                if (in_array($modelClass, $allowedMerchantModels)) {
                    // Restrict modification of categories to admin only
                    if ($modelClass === \App\Models\ProductCategory::class && in_array($ability, ['create', 'update', 'delete'])) {
                        return false;
                    }

                    // Ownership check on instances for update and delete
                    if ($modelInstance && in_array($ability, ['update', 'delete'])) {
                        if ($modelClass === \App\Models\Product::class) {
                            return $modelInstance->user_id === $user->id;
                        }
                        if ($modelClass === \App\Models\WithdrawRequest::class) {
                            return $modelInstance->merchant && $modelInstance->merchant->user_id === $user->id;
                        }
                        if ($modelClass === \App\Models\Order::class) {
                            return $modelInstance->items()->whereHas('product', function ($q) use ($user) {
                                $q->where('user_id', $user->id);
                            })->exists();
                        }
                    }

                    return true;
                }

                return false;
            }

            return null;
        });

        // ─── Global Filament Field & Filter Scoping for Moderators ───────
        \Filament\Forms\Components\Select::configureUsing(function (\Filament\Forms\Components\Select $select) {
            if (auth()->check()) {
                $user = auth()->user();
                if (($user->user_type === 'moderator' || $user->hasRole('moderator')) && $user->district_id) {
                    // Lock District to Moderator's District
                    if ($select->getName() === 'district_id') {
                        $select->default($user->district_id)
                               ->disabled()
                               ->dehydrated();
                    }

                    // Lock Division to Moderator's Division
                    if ($select->getName() === 'division_id') {
                        $select->default($user->division_id)
                               ->disabled()
                               ->dehydrated();
                    }
                }
                
                // Prevent non-admins from assigning roles, permissions or changing user type
                if (in_array($select->getName(), ['user_type', 'roles', 'permissions'])) {
                    $isSuperAdmin = $user->user_type === 'admin' || $user->hasRole('super_admin') || $user->hasRole('Super Admin');
                    if (!$isSuperAdmin) {
                        $select->disabled();
                    }
                }
            }
        });

        \Filament\Tables\Filters\SelectFilter::configureUsing(function (\Filament\Tables\Filters\SelectFilter $filter) {
            if (auth()->check()) {
                $user = auth()->user();
                if (($user->user_type === 'moderator' || $user->hasRole('moderator')) && $user->district_id) {
                    // Hide District and Division filters from table index for moderator
                    if ($filter->getName() === 'district_id' || $filter->getName() === 'division_id') {
                        $filter->hidden();
                    }
                }
            }
        });
    }
}
