<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduan_photos', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pengaduan
            $table->foreignId('pengaduan_id')
                  ->constrained()          // otomatis ke tabel "pengaduans"
                  ->cascadeOnDelete();     // hapus foto jika pengaduan dihapus

            // Path file foto di storage
            $table->string('path');

            // Jenis foto: pelanggan (saat membuat), sebelum (oleh petugas), sesudah (setelah dikerjakan)
            $table->enum('tipe', ['pelanggan', 'sebelum', 'sesudah'])
                  ->default('pelanggan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan_photos');
    }
};
