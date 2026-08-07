<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class BloodRequest extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id', 'division_id', 'district_id', 'upazila_id', 
        'blood_group', 'hospital_name', 'required_date', 'required_time', 
        'urgency', 'contact_phone', 'status', 'blood_image'
    ];

    protected $casts = [
        'required_date' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function upazila() { return $this->belongsTo(Upazila::class); }
}
