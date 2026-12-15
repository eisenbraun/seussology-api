<?php

namespace App\Providers;

use App\Support\Sandbox;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(Sandbox::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('sandbox-create', fn (Request $request): Limit => Limit::perHour(10)->by($request->ip()));

        RateLimiter::for('sandbox-writes', fn (Request $request): Limit => Limit::perMinute(60)
            ->by($request->header(Sandbox::HEADER) ?: $request->ip()));
    }
}
