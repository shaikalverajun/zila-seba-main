<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelicopterBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_type',
        'pickup_location',
        'destination',
        'current_location',
        'travel_date',
        'travel_time',
        'passengers',
        'helicopter_type',
        'purpose',
        'name',
        'email',
        'mobile',
        'special_request',
        'status',
    ];

    protected $casts = [
        'passengers' => 'integer',
    ];

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'confirmed'  => 'success',
            'cancelled'  => 'danger',
            'completed'  => 'info',
            default      => 'warning',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'confirmed'  => 'নিশ্চিত',
            'cancelled'  => 'বাতিল',
            'completed'  => 'সম্পন্ন',
            default      => 'মুলতবি',
        };
    }
}
