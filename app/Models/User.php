<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use App\Traits\HasDistrictScope;

#[Fillable(['name', 'email', 'password', 'phone', 'address', 'division_id', 'district_id', 'upazila_id', 'user_type', 'profile_image', 'is_verified_merchant', 'shop_name', 'shop_description', 'shop_logo', 'blood_group', 'is_available_for_donation'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles, HasDistrictScope;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_available_for_donation' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::deleting(function ($user) {
            // 1. Delete associated Merchant (and its withdraw requests / notifications)
            $merchant = \App\Models\Merchant::where('user_id', $user->id)->first();
            if ($merchant) {
                \App\Models\WithdrawRequest::where('merchant_id', $merchant->id)->delete();
                if (\Illuminate\Support\Facades\Schema::hasTable('merchant_notifications')) {
                    \App\Models\MerchantNotification::where('merchant_id', $merchant->id)->delete();
                }
                $merchant->delete();
            }

            // 2. Delete products
            \App\Models\Product::where('user_id', $user->id)->delete();

            // 3. Delete orders
            \App\Models\Order::where('user_id', $user->id)->delete();

            // 4. Delete marketplace posts
            \App\Models\MarketplacePost::where('user_id', $user->id)->delete();

            // 5. Delete donor profile
            \App\Models\Donor::where('user_id', $user->id)->delete();

            // 6. Delete blood requests
            \App\Models\BloodRequest::where('user_id', $user->id)->delete();

            // 7. Delete job posts (and their applications)
            $jobPostIds = \App\Models\JobPost::where('user_id', $user->id)->pluck('id');
            if ($jobPostIds->isNotEmpty()) {
                \App\Models\JobApplication::whereIn('job_post_id', $jobPostIds)->delete();
                \App\Models\JobReport::whereIn('job_post_id', $jobPostIds)->delete();
                \App\Models\JobPost::whereIn('id', $jobPostIds)->delete();
            }

            // 8. Delete job applications submitted by the user
            \App\Models\JobApplication::where('user_id', $user->id)->delete();

            // 9. Delete events
            \App\Models\Event::where('user_id', $user->id)->delete();

            // 10. Delete blog posts
            \App\Models\BlogPost::where('user_id', $user->id)->delete();

            // 11. Delete reviews
            \App\Models\ProductReview::where('user_id', $user->id)->delete();

            // 12. Delete helicopter bookings
            \App\Models\HelicopterBooking::where('user_id', $user->id)->delete();

            // 13. Delete service entries
            \App\Models\ServiceEntry::where('user_id', $user->id)->delete();

            // 14. Delete pivots & guideline acceptances
            \Illuminate\Support\Facades\DB::table('saved_products')->where('user_id', $user->id)->delete();
            \Illuminate\Support\Facades\DB::table('saved_jobs')->where('user_id', $user->id)->delete();
            if (\Illuminate\Support\Facades\Schema::hasTable('merchant_guideline_acceptances')) {
                \Illuminate\Support\Facades\DB::table('merchant_guideline_acceptances')->where('user_id', $user->id)->delete();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('merchant_notifications')) {
                \App\Models\MerchantNotification::where('user_id', $user->id)->delete();
            }

            // 15. Delete notifications
            $user->notifications()->delete();
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        $panelId = $panel->getId();

        if ($panelId === 'admin') {
            return $this->user_type === 'admin' || $this->hasAnyRole(['super_admin', 'admin', 'Super Admin', 'Admin', 'panel_user']);
        }

        if ($panelId === 'moderator') {
            return $this->user_type === 'moderator' || $this->hasAnyRole(['moderator', 'Moderator', 'super_admin', 'admin', 'Super Admin']);
        }

        if ($panelId === 'merchant') {
            return $this->user_type === 'merchant' || $this->hasAnyRole(['merchant', 'Merchant', 'martchen']);
        }

        return false;
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }

    public function merchant()
    {
        return $this->hasOne(Merchant::class);
    }

    public function savedProducts()
    {
        return $this->belongsToMany(Product::class, 'saved_products')->withTimestamps();
    }

    public function savedJobs()
    {
        return $this->belongsToMany(JobPost::class, 'saved_jobs')->withTimestamps();
    }

    public function serviceEntries()
    {
        return $this->hasMany(ServiceEntry::class);
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->profile_image) {
            return \Illuminate\Support\Facades\Storage::url($this->profile_image);
        }
        if ($this->shop_logo) {
            return \Illuminate\Support\Facades\Storage::url($this->shop_logo);
        }
        $name = urlencode($this->name ?? 'User');
        return "https://ui-avatars.com/api/?name={$name}&background=10b981&color=ffffff&bold=true&rounded=true";
    }
}
