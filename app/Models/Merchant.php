<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasDistrictScope;

class Merchant extends Model
{
    use HasDistrictScope;
    protected static function booted()
    {
        static::saved(function ($merchant) {
            $user = $merchant->user;
            if ($user) {
                if ($merchant->verification_status === 'verified') {
                    // Send approval email only when status first changes to verified
                    $wasVerifiedBefore = $merchant->getOriginal('verification_status') === 'verified';
                    if (!$wasVerifiedBefore) {
                        $recipientEmail = $merchant->shop_email ?: $merchant->owner_email ?: $user->email;
                        try {
                            \Illuminate\Support\Facades\Mail::to($recipientEmail)->send(new \App\Mail\MerchantApprovedMail($merchant));
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::error('MerchantApprovedMail failed: ' . $e->getMessage(), [
                                'merchant_id' => $merchant->id,
                                'email' => $recipientEmail,
                            ]);
                        }
                    }

                    $updatePayload = [];

                    // Auto-approve suggested category if present
                    if ($merchant->suggested_category) {
                        $categoryName = trim($merchant->suggested_category);
                        $slug = \Illuminate\Support\Str::slug($categoryName);

                        $category = \App\Models\ProductCategory::firstOrCreate(
                            ['slug' => $slug],
                            ['name' => $categoryName]
                        );

                        $updatePayload['product_category_id'] = $category->id;
                        $updatePayload['suggested_category'] = null;
                    }

                    // Sync application payment details to standard profile columns if not already set
                    if ($merchant->payment_method) {
                        if ($merchant->payment_method === 'Bkash' && !$merchant->bkash_number) {
                            $updatePayload['bkash_number'] = $merchant->payment_account_number;
                        } elseif ($merchant->payment_method === 'Nagad' && !$merchant->nagad_number) {
                            $updatePayload['nagad_number'] = $merchant->payment_account_number;
                        } elseif ($merchant->payment_method === 'Bank' && !$merchant->bank_details) {
                            $updatePayload['bank_details'] = "Account Name: " . $merchant->payment_account_name . "\nAccount/Card Number: " . $merchant->payment_account_number;
                        }
                    }

                    if (!empty($updatePayload)) {
                        $merchant->updateQuietly($updatePayload);
                    }

                    $user->update([
                        'user_type' => 'merchant',
                        'is_verified_merchant' => true,
                        'shop_name' => $merchant->shop_name,
                        'shop_description' => $merchant->shop_description,
                    ]);
                } else {
                    if ($user->user_type === 'merchant') {
                        $user->update([
                            'user_type' => 'customer',
                            'is_verified_merchant' => false,
                        ]);
                    }
                }
            }
        });
    }

    protected $fillable = [
        'user_id',
        'division_id',
        'district_id',
        'upazila_id',
        'shop_name',
        'shop_email',
        'shop_phone',
        'whatsapp_number',
        'shop_description',
        'shop_address',
        'nid_number',
        'nid_front_image',
        'nid_back_image',
        'trade_license_path',
        'payment_method',
        'payment_account_name',
        'payment_account_number',
        'bkash_number',
        'nagad_number',
        'notification_enabled',
        'product_category_id',
        'suggested_category',
        'owner_name',
        'owner_email',
        'bank_details',
        'verification_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function withdrawRequests(): HasMany
    {
        return $this->hasMany(WithdrawRequest::class);
    }

    public function getTotalEarnedAttribute(): float
    {
        return (float) \App\Models\OrderItem::whereHas('product', function ($query) {
            $query->where('user_id', $this->user_id);
        })->whereHas('order', function ($query) {
            $query->whereIn('status', ['completed', 'delivered']);
        })->sum(\Illuminate\Support\Facades\DB::raw('price * quantity'));
    }

    public function getTotalWithdrawnAttribute(): float
    {
        return (float) $this->withdrawRequests()
            ->whereIn('status', ['approved', 'completed'])
            ->sum('amount');
    }

    public function getPendingWithdrawalsAttribute(): float
    {
        return (float) $this->withdrawRequests()
            ->where('status', 'pending')
            ->sum('amount');
    }

    public function getAvailableBalanceAttribute(): float
    {
        return max(0, $this->total_earned - $this->total_withdrawn - $this->pending_withdrawals);
    }
}
