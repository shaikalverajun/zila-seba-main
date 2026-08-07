<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasDistrictScope;

class ServiceEntry extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'category_id',
        'name',
        'contact_person',
        'phone',
        'alt_phone',
        'address',
        'district_id',
        'upazila_id',
        'description',
        'image',
        'is_verified',
        'division_id',
        'email',
        'experience_years',
        'covered_districts',
        'nid_number',
        'has_emergency_service',
        'is_24_7',
        'status',
        'user_id',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'covered_districts' => 'array',
        'has_emergency_service' => 'boolean',
        'is_24_7' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function category(): BelongsTo { return $this->belongsTo(ServiceCategory::class, 'category_id'); }
    public function division(): BelongsTo { return $this->belongsTo(Division::class); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function upazila(): BelongsTo { return $this->belongsTo(Upazila::class); }
}
