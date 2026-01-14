<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom lokasi (lat/lng) dan jadwal kerja ke tabel pengaduans.
     */
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // Lokasi (opsional)
            $table->decimal('lat', 10, 7)->nullable()->after('alamat');
            $table->decimal('lng', 10, 7)->nullable()->after('lat');

            // Estimasi & jadwal kerja trandis (opsional)
            $table->timestamp('eta_berangkat')->nullable()->after('petugas_id');
            $table->timestamp('jadwal_kerja')->nullable()->after('eta_berangkat');

            // Alasan penundaan pengaduan
            $table->text('alasan_penundaan')->nullable()->after('deskripsi');

            // Update status enum (tambah "ditunda")
            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'ditugaskan',
                'dikerjakan',
                'selesai',
                'ditolak',
                'ditunda'
            ])->change();
        });
    }

    /**
     * Hapus kolom tambahan jika rollback.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropColumn([
                'lat',
                'lng',
                'eta_berangkat',
                'jadwal_kerja',
                'alasan_penundaan',
            ]);

            // Kembalikan enum status ke semula
            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'ditugaskan',
                'dikerjakan',
                'selesai',
                'ditolak',
            ])->change();
        });
    }
};
