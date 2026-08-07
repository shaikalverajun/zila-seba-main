<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasDistrictScope;

class JobPost extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'user_id', 'job_category_id', 'division_id', 'district_id', 'upazila_id',
        'company_name', 'company_logo', 'company_website',
        'title', 'slug', 'description', 'requirements', 'benefits',
        'employment_status', 'salary_range', 'experience_required',
        'education_required', 'application_deadline', 'status',
        'is_featured', 'views_count', 'apply_link', 'requires_cv', 
        'contact_email', 'contact_phone', 'is_urgent'
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_post_id');
    }
}
