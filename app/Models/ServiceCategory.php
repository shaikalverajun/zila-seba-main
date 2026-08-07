<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'icon_image'];

    public function entries(): HasMany
    {
        return $this->hasMany(ServiceEntry::class, 'category_id');
    }
}
