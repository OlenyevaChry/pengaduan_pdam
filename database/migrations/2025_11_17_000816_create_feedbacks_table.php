<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();

            // Pengaduan yang dinilai
            $table->unsignedBigInteger('pengaduan_id');

            // User yang memberi feedback (pelanggan)
            $table->unsignedBigInteger('user_id');

            // Trandis yang dinilai
            $table->unsignedBigInteger('trandis_id')->nullable();

            // Rating 1–5
            $table->tinyInteger('rating_trandis')->nullable();   // rating ke petugas
            $table->tinyInteger('rating_website')->nullable();   // rating ke sistem/website

            // Komentar
            $table->text('komentar_trandis')->nullable();
            $table->text('komentar_website')->nullable();

            $table->timestamps();

            // Satu pengaduan hanya boleh 1 feedback per user
            $table->unique(['pengaduan_id', 'user_id']);

            // Relasi
            $table->foreign('pengaduan_id')
                  ->references('id')->on('pengaduans')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');

            $table->foreign('trandis_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
