<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Keep SHA256 hasher for backward compatibility with existing passwords
        // New passwords will use bcrypt (default)
        Hash::extend('sha256', function () {
            return new \App\Extensions\Sha256Hasher;
        });
    }
}
