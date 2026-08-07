<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasDistrictScope;

class BlogPost extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'title', 
        'slug', 
        'content', 
        'featured_image', 
        'category_id', 
        'user_id', 
        'district_id', 
        'status'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
