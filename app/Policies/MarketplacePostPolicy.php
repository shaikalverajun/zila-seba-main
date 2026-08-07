<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MarketplacePost;

class MarketplacePostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_marketplace_post');
    }

    public function view(User $user, MarketplacePost $marketplacePost): bool
    {
        return $user->can('view_marketplace_post');
    }

    public function create(User $user): bool
    {
        return $user->can('create_marketplace_post');
    }

    public function update(User $user, MarketplacePost $marketplacePost): bool
    {
        return $user->can('update_marketplace_post');
    }

    public function delete(User $user, MarketplacePost $marketplacePost): bool
    {
        return $user->can('delete_marketplace_post');
    }
}
