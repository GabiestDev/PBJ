<?php

namespace App\Providers;

use App\Models\Agent;
use App\Models\Community;
use App\Models\Event;
use App\Models\Post;
use App\Models\Photo;
use App\Models\User;
use App\Policies\AgentPolicy;
use App\Policies\CommunityPolicy;
use App\Policies\EventPolicy;
use App\Policies\PhotoPolicy;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Agent::class => AgentPolicy::class,
        Community::class => CommunityPolicy::class,
        Post::class => PostPolicy::class,
        Event::class => EventPolicy::class,
        Photo::class => PhotoPolicy::class,
        User::class => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}