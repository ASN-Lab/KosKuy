<?php

namespace App\Providers;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use App\Http\Responses\FilamentLogoutResponse;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use App\Policies\KosListingPolicy;
use App\Policies\ThriftProductPolicy;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('production')) {
            $storagePath = '/tmp/storage';
            foreach ([
                $storagePath . '/framework/sessions',
                $storagePath . '/framework/views',
                $storagePath . '/framework/cache/data',
                $storagePath . '/logs',
            ] as $dir) {
                if (! is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }
            }
            $this->app->useStoragePath($storagePath);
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

        if (! $this->app->runningInConsole() && $this->app->environment('production')) {
            try {
                if (! Schema::hasTable('migrations')) {
                    Artisan::call('migrate', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}