<?php

namespace App\Providers;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use App\Http\Responses\FilamentLogoutResponse;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use App\Policies\KosListingPolicy;
use App\Policies\ThriftProductPolicy;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponse::class, FilamentLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(KosListing::class, KosListingPolicy::class);
        Gate::policy(ThriftProduct::class, ThriftProductPolicy::class);

        RedirectIfAuthenticated::redirectUsing(fn () => dashboardUrl());

        Relation::morphMap([
            'kos' => KosListing::class,
            'thrift' => ThriftProduct::class,
        ]);
    }
}
