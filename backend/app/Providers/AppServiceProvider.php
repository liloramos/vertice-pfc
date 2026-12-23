<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('import-customers', fn (User $user) =>
            in_array($user->role, [UserRole::Admin, UserRole::Manager], true)
        );
    }
}
