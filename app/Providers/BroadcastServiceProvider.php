<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('admin', function (User $user) {
            return (int) $user->role->code === (int) Role::ADMIN_CODE;
        });

        Gate::define('manager', function (User $user) {
            return in_array((int) $user->role->code, [
                (int) Role::ADMIN_CODE,
                (int) Role::MANAGER_CODE,
            ]);
        });
    }
}