<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pengaduan_logs untuk mencatat histori pengaduan.
     */
    public function up(): void
    {
        Schema::create('pengaduan_logs', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengaduan (hapus log saat pengaduan dihapus)
            $table->foreignId('pengaduan_id')
                  ->constrained('pengaduans')
                  ->cascadeOnDelete();

            // Relasi ke user (nullable, bisa null kalau dihapus)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Detail aktivitas log
            $table->string('aksi')->nullable();          // contoh: create, update_status, assign_trandis, tunda, dst
            $table->string('dari_status')->nullable();   // status sebelumnya
            $table->string('ke_status')->nullable();     // status setelah diubah
            $table->text('catatan')->nullable();         // alasan/keterangan tambahan

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel jika rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan_logs');
    }
};
