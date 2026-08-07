<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoticeCategory extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'color'];

    public function notices()
    {
        return $this->hasMany(Notice::class);
    }
}
