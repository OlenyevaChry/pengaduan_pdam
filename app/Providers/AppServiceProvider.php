<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // ✅ Daftarkan komponen Blade manual (opsional)
        // Biasanya Laravel versi baru sudah auto-register
        // Blade::component('status-badge', \Illuminate\View\Component::class);
    }
}
