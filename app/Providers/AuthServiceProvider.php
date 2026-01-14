<?php

namespace App\Providers;

use App\Models\Pengaduan;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Daftarkan policy di sini
        \App\Models\Pengaduan::class => \App\Policies\PengaduanPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Daftarkan semua policy yang dideklarasikan di atas
        $this->registerPolicies();

        /**
         * Gate tambahan manual (khusus pengaduan)
         * Pakai di controller dengan:
         *   $this->authorize('pengaduan-update', $pengaduan);
         */
        Gate::define('pengaduan-update', function ($user, Pengaduan $pengaduan) {
            return $user->hasAnyRole(['Admin', 'Trandis']);
        });
    }
}
