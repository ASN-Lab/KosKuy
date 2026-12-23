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
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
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

        $this->app->booted(fn () => $this->provisionProductionDatabase());
    }

    private function provisionProductionDatabase(): void
    {
        static $attempted = false;

        if ($attempted || ! $this->app->environment('production') || $this->app->runningInConsole()) {
            return;
        }

        $attempted = true;

        try {
            if (Cache::get('koskuy:provisioned')) {
                return;
            }
        } catch (\Throwable) {
            // Tabel cache belum ada sebelum migrasi pertama dijalankan.
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
            Cache::forever('koskuy:provisioned', true);
        } catch (\Throwable $e) {
            Log::error('KosKuy auto provisioning gagal: '.$e->getMessage());
        }
    }
}
