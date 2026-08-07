<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class DistrictScope implements Scope
{
    protected static bool $isApplying = false;

    public function apply(Builder $builder, Model $model)
    {
        // Prevent infinite recursion when Laravel queries the User model during authentication checks
        if (static::$isApplying) {
            return;
        }

        static::$isApplying = true;

        try {
            if (auth()->check()) {
                $user = auth()->user();
                
                // Only scope if the logged-in user is a Moderator
                if ($user && ($user->user_type === 'moderator' || $user->hasRole('moderator')) && $user->district_id) {
                    // If it is the User model, allow the moderator to view users of the same district OR their own record
                    if ($model instanceof \App\Models\User) {
                        $builder->where(function ($query) use ($user) {
                            $query->where('users.district_id', $user->district_id)
                                  ->orWhere('users.id', $user->id);
                        });
                    } else {
                        $builder->where($model->getTable() . '.district_id', $user->district_id);
                    }
                }
            }
        } finally {
            static::$isApplying = false;
        }
    }
}
