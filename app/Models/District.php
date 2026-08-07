<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\Attraction;

class District extends Model
{
    protected $fillable = [
        'division_id', 'name', 'bn_name', 'lat', 'lon', 'url',
        'description', 'area', 'population', 'zip', 'established', 'dc',
        'dc_phone', 'sp_phone', 'cs_phone', 'fire_phone', 'culture_text', 'culture_image',
        'images', 'foods', 'unions_count'
    ];

    protected $casts = [
        'images' => 'array',
        'foods' => 'array',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function upazilas()
    {
        return $this->hasMany(Upazila::class);
    }

    public function attractions()
    {
        return $this->hasMany(Attraction::class);
    }

}
