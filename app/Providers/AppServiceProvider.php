<?php

namespace App\Providers;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use App\Http\Responses\FilamentLogoutResponse;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use App\Policies\KosListingPolicy;
use App\Policies\ThriftProductPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (
            $this->app->runningInConsole() &&
            isset($_SERVER['argv'][1]) &&
            $_SERVER['argv'][1] === 'migrate' &&
            !in_array('--force', $_SERVER['argv'], true)
        ) {
            $_SERVER['argv'][] = '--force';
        }

        $this->app->bind(LogoutResponse::class, FilamentLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(KosListing::class, KosListingPolicy::class);
        Gate::policy(ThriftProduct::class, ThriftProductPolicy::class);
    }
}