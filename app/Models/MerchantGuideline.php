<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class MerchantGuideline extends Model
{
    protected $fillable = [
        'title',
        'content',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to only include active guidelines.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to sort by sort order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    protected static function booted()
    {
        if (!app()->runningUnitTests()) {
            static::saved(function ($guideline) {
                static::syncToLatestVersion();
            });

            static::deleted(function ($guideline) {
                static::syncToLatestVersion();
            });
        }
    }

    public static function syncToLatestVersion()
    {
        $activeGuidelines = static::active()->ordered()->get([
            'title', 'content', 'icon', 'sort_order'
        ])->toArray();

        $latest = \App\Models\MerchantGuidelineVersion::orderBy('version', 'desc')->first();

        if ($latest) {
            $latest->update([
                'guidelines_snapshot' => $activeGuidelines,
            ]);
        } else {
            \App\Models\MerchantGuidelineVersion::create([
                'version' => 1,
                'changelog' => 'Initial auto-published version',
                'guidelines_snapshot' => $activeGuidelines,
                'require_reacceptance' => false,
            ]);
        }
    }
}
