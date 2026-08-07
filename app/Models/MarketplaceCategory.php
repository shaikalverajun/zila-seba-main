<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceCategory extends Model
{
    protected $fillable = ['name', 'name_bn', 'icon', 'icon_image'];

    public function posts(): HasMany
    {
        return $this->hasMany(MarketplacePost::class, 'category_id');
    }
}
