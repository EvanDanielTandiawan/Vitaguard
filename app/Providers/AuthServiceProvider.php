<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response; 

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    protected $policies = [
        'App\Models\Category' => 'App\Policies\CategoryPolicy',
        'App\Models\User' => 'App\Policies\UserPolicy',
        'App\Models\Article' => 'App\Policies\ArticlePolicy',
        'App\Models\Doctor' =>  'App\Policies\DoctorPolicy',
        'App\Models\Member'=> 'App\Policies\MemberPolicy',
    ];
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('delete-permission', function ($user) {
            return ($user->role == 'admin')
                ? Response::allow()
                : Response::deny('Only admins are allowed to perform this operation');
        });

    }
}