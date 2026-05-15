<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Users\Repositories\InMemoryUserRepository;
use App\Modules\Users\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(UserRepository::class, InMemoryUserRepository::class);
    }

    public function boot(): void
    {
        // Register app-wide policies, macros, or observers here.
    }
}
