<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    protected $fillable = [
        'email',
        'code',
        'attempts',
        'expires_at',
        'last_sent_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'attempts' => 'integer',
    ];

    /**
     * Scope to find active and valid OTPs.
     */
    public function scopeValid($query, $email, $code)
    {
        return $query->where('email', $email)
            ->where('code', $code)
            ->where('expires_at', '>', now());
    }

    /**
     * Delete expired OTP records.
     */
    public static function cleanExpired(): int
    {
        return static::where('expires_at', '<', now())->delete();
    }
}
