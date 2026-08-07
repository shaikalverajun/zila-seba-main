<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class Banner extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'division_id', 'district_id', 'upazila_id', 
        'image_path', 'link_url', 'expires_at', 'starts_at',
        'title', 'subtitle', 'button_text', 'is_active', 'sort_order', 'slide_duration',
        'page', 'placement'
    ];

    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function upazila() { return $this->belongsTo(Upazila::class); }
}
