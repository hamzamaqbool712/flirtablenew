<?php

namespace App\Policies;

use App\Models\Story;
use App\Models\User;
use App\Models\UserPurchase;

class StoryPolicy
{
    public function update(User $user, Story $story): bool
    {
        return $user->id === $story->user_id;
    }

    public function read(?User $user, Story $story): bool
    {
        return $story->status === 'published' && (! $story->premium || $user?->id === $story->user_id || UserPurchase::current($user?->id) !== null);
    }
}
