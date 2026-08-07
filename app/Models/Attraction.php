<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasDistrictScope;

class Attraction extends Model
{
    use SoftDeletes, HasDistrictScope;

    protected $fillable = [
        'district_id',
        'name',
        'bn_name',
        'description',
        'latitude',
        'longitude',
        'image',
        'location',
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
