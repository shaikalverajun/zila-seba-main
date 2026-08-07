<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantGuidelineAcceptance extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'version',
        'accepted_date',
        'accepted_time',
        'ip_address',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'version' => 'integer',
        'accepted_date' => 'date',
    ];

    /**
     * Relationship with user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
