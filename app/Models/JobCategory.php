<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobCategory extends Model
{
    protected $fillable = ['name', 'bn_name', 'slug', 'icon', 'image'];

    public function jobs(): HasMany
    {
        return $this->hasMany(JobPost::class);
    }
}
