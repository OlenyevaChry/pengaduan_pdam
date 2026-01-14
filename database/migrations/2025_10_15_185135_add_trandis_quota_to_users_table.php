<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom trandis_quota ke tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom kuota tugas untuk role Trandis
            $table->unsignedInteger('trandis_quota')
                  ->default(5)
                  ->after('password'); // diletakkan setelah kolom password
        });
    }

    /**
     * Hapus kolom trandis_quota jika rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('trandis_quota');
        });
    }
};
