<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $t) {
            $t->id(); // id pengaduan
            $t->foreignId('pelanggan_id')->constrained('users'); // user dengan role Pelanggan
            $t->string('nama_pelanggan');
            $t->string('no_pelanggan')->nullable();   // id pelanggan (opsional)
            $t->string('no_telepon')->nullable();
            $t->string('alamat');                     // lokasi pengaduan

            // 🟢 kolom baru kode kategori
            $t->string('kategori_kode')->nullable();  // kode kategori
            // (hapus kolom lama jika kamu tidak mau pakai enum lagi)
            // $t->enum('kategori', ['air_mati', 'pipa_bocor', 'meteran_rusak', 'tagihan', 'lainnya'])->nullable();

            $t->text('deskripsi')->nullable();
            $t->string('foto_bukti')->nullable();     // path file
            $t->enum('status', [
                'diajukan',       // dibuat pelanggan
                'diverifikasi',   // dicek admin
                'ditugaskan',     // assign ke trandis
                'dikerjakan',     // on progress
                'selesai',        // selesai lapangan
                'ditolak'         // opsional
            ])->default('diajukan');
            $t->timestamp('waktu_pengaduan')->useCurrent();
            $t->foreignId('petugas_id')->nullable()->constrained('users'); // trandis yg ditugaskan
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
