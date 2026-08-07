<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasDistrictScope;

class Order extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id', 'total_amount', 'status', 'payment_status', 
        'payment_method', 'shipping_address', 'phone', 'notes',
        'division_id', 'district_id', 'upazila_id',
        'division_name', 'district_name', 'upazila_name'
    ];

    protected $casts = [
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }

    protected static function booted()
    {
        static::updated(function ($order) {
            if ($order->wasChanged('status')) {
                try {
                    $order->loadMissing('items.product');

                    // Notify Customer
                    if ($order->user) {
                        $order->user->notify(new \App\Notifications\OrderStatusUpdatedNotification($order));
                    }

                    // Notify Merchants
                    $merchantUserIds = $order->items->pluck('product.user_id')->filter()->unique();
                    $merchants = \App\Models\User::whereIn('id', $merchantUserIds)->get();
                    foreach ($merchants as $merchant) {
                        $merchant->notify(new \App\Notifications\OrderStatusUpdatedNotification($order));
                    }

                    // Notify Admins
                    $admins = \App\Models\User::where('user_type', 'admin')
                        ->orWhereHas('roles', fn($q) => $q->where('name', 'super_admin'))
                        ->orWhere('email', 'like', '%@admin.com')
                        ->get();
                    foreach ($admins as $admin) {
                        $admin->notify(new \App\Notifications\OrderStatusUpdatedNotification($order));
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Order status updated notification error: ' . $e->getMessage());
                }
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
