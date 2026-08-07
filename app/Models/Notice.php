<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class Notice extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'division_id', 'district_id', 'upazila_id', 'title', 'notice_category_id', 'content', 'banner_image', 'is_important'
    ];

    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function upazila() { return $this->belongsTo(Upazila::class); }
    public function noticeCategory() { return $this->belongsTo(NoticeCategory::class); }
}
