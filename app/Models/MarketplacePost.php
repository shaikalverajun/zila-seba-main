<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class MarketplacePost extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id', 'category_id', 'division_id', 'district_id', 'upazila_id', 
        'title', 'description', 'price', 'condition', 'status', 'is_featured', 'type'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(MarketplaceCategory::class, 'category_id'); }
    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function upazila() { return $this->belongsTo(Upazila::class); }
    public function images() { return $this->hasMany(MarketplaceImage::class); }
    public function primaryImage() { return $this->hasOne(MarketplaceImage::class)->where('is_primary', true); }
}
