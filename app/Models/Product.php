<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasDistrictScope;

class Product extends Model
{
    use HasDistrictScope;
    protected $fillable = [
        'name', 'slug', 'description', 'base_price', 'discount_price', 
        'category_id', 'featured_image', 'is_active', 'is_featured',
        'user_id', 'in_stock', 'fast_delivery', 'delivery_time', 'free_delivery', 'delivery_days', 'delivery_fee',
        'division_id', 'district_id', 'upazila_id', 'unit_value', 'unit_type'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'in_stock' => 'boolean',
        'fast_delivery' => 'boolean',
        'free_delivery' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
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
