<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            try {
                if (config('database.default') === 'sqlite') {
                    $dbPath = config('database.connections.sqlite.database');
                    if ($dbPath && $dbPath !== ':memory:' && ! file_exists($dbPath)) {
                        @touch($dbPath);
                    }
                }

                if (! Schema::hasTable('photos')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Artisan::call('db:seed', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                // Ignore if database is not yet reachable during build/CLI
            }
        }
    }
}
