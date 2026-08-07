<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasDistrictScope;

class Event extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'banner_image',
        'event_date',
        'event_time',
        'division_id',
        'district_id',
        'upazila_id',
        'location_address',
        'map_embed_code',
        'organizer_name',
        'organizer_phone',
        'organizer_email',
        'ticket_registration_link',
        'gallery',
        'status',
        'event_id_code',
        'qr_code_path',
        'schedule',
    ];

    protected $casts = [
        'event_date' => 'date',
        'gallery' => 'array',
        'schedule' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }
}
