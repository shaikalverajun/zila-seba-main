<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\HasDistrictScope;

class WithdrawRequest extends Model
{
    use HasDistrictScope;
    protected static function booted()
    {
        static::saving(function ($model) {
            if ($model->isDirty('status')) {
                if (in_array($model->status, ['approved', 'completed']) && !$model->approved_at) {
                    $model->approved_at = now();
                }
                if ($model->status === 'rejected' && !$model->rejected_at) {
                    $model->rejected_at = now();
                }
            }
        });
    }

    protected $fillable = [
        'merchant_id',
        'amount',
        'payment_method',
        'payment_details',
        'status',
        'notes',
        'transaction_id',
        'admin_note',
        'processing_until',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'processing_until' => 'datetime',
        'approved_at'      => 'datetime',
        'rejected_at'      => 'datetime',
        'amount'           => 'decimal:2',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function isProcessing(): bool
    {
        return $this->processing_until && $this->processing_until->isFuture()
            && in_array($this->status, ['pending']);
    }

    public function processingSecondsRemaining(): int
    {
        if (!$this->processing_until || $this->processing_until->isPast()) {
            return 0;
        }
        return (int) now()->diffInSeconds($this->processing_until, false);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Pending',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            'completed' => 'Completed',
            default     => ucfirst($this->status),
        };
    }
}
