<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketplaceImage extends Model
{
    protected $fillable = ['marketplace_post_id', 'image_path', 'is_primary'];
}
