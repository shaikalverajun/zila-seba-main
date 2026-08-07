<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantGuidelineVersion extends Model
{
    protected $fillable = [
        'version',
        'changelog',
        'guidelines_snapshot',
        'require_reacceptance',
    ];

    protected $casts = [
        'guidelines_snapshot' => 'json',
        'require_reacceptance' => 'boolean',
        'version' => 'integer',
    ];

    /**
     * Get the latest published version.
     */
    public static function latestVersion()
    {
        return self::orderBy('version', 'desc')->first();
    }
}
