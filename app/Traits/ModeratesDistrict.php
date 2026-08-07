<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait ModeratesDistrict
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            // Check if the model has a district_id directly or via upazila
            $model = static::getModel();
            $instance = new $model;

            if (in_array('district_id', $instance->getFillable()) || SchemaHasColumn($instance->getTable(), 'district_id')) {
                $query->where('district_id', $user->district_id);
            } elseif (in_array('upazila_id', $instance->getFillable()) || SchemaHasColumn($instance->getTable(), 'upazila_id')) {
                $query->whereHas('upazila', function ($q) use ($user) {
                    $q->where('district_id', $user->district_id);
                });
            }
        }

        return $query;
    }
}

function SchemaHasColumn($table, $column) {
    return \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
}
