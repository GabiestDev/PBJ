<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\User;

class CommunityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Community $community): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Community $community): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Community $community): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Community $community): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Community $community): bool
    {
        return $user->isAdmin();
    }
}
