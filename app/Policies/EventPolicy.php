<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSocialMedia();
    }

    public function view(User $user, Event $event): bool
    {
        return $user->isAdmin() || $user->isSocialMedia();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSocialMedia();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isAdmin() || $user->isSocialMedia();
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->isAdmin() || $user->isSocialMedia();
    }

    public function restore(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }
}