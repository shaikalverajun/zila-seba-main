<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class Upazila extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'district_id', 'name', 'bn_name', 'url'
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
