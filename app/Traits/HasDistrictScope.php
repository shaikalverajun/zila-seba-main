<?php

namespace App\Traits;

use App\Scopes\DistrictScope;
use Illuminate\Database\Eloquent\Model;

trait HasDistrictScope
{
    public static function bootHasDistrictScope()
    {
        static::addGlobalScope(new DistrictScope);

        static::creating(function (Model $model) {
            if (auth()->check()) {
                $user = auth()->user();
                if (($user->user_type === 'moderator' || $user->hasRole('moderator')) && $user->district_id) {
                    // Set district_id if empty and model has the column
                    if (empty($model->district_id)) {
                        $model->district_id = $user->district_id;
                    }
                    
                    // Set division_id if empty and user has division_id
                    if (empty($model->division_id)) {
                        if ($user->division_id) {
                            $model->division_id = $user->division_id;
                        } else {
                            // Find division from the assigned district
                            $district = \App\Models\District::find($user->district_id);
                            if ($district) {
                                $model->division_id = $district->division_id;
                            }
                        }
                    }
                }
            }
        });
    }
}
