<?php

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CustomAvatarProvider implements AvatarProvider
{
    public function get(Model $user): string
    {
        if (!empty($user->profile_image)) {
            return Storage::url($user->profile_image);
        }
        if (!empty($user->shop_logo)) {
            return Storage::url($user->shop_logo);
        }

        $name = urlencode($user->name ?? 'User');
        // Rich Emerald gradient UI Avatar instead of plain black circle!
        return "https://ui-avatars.com/api/?name={$name}&color=ffffff&background=059669&bold=true";
    }
}
