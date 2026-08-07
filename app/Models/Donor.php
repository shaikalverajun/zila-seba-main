<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDistrictScope;

class Donor extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id', 'division_id', 'district_id', 'upazila_id', 
        'blood_group', 'gender', 'age', 'last_donation_date', 
        'status', 'is_phone_hidden', 'secondary_phone', 'address'
    ];

    protected $casts = [
        'last_donation_date' => 'date',
        'is_phone_hidden' => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function upazila() { return $this->belongsTo(Upazila::class); }
}
