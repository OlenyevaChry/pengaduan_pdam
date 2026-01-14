<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            // ===== Penilaian Petugas =====
            $table->tinyInteger('petugas_keramahan')
                ->unsigned()->nullable()->after('rating_website');
            $table->tinyInteger('petugas_kecepatan')
                ->unsigned()->nullable()->after('petugas_keramahan');
            $table->tinyInteger('petugas_kecakapan')
                ->unsigned()->nullable()->after('petugas_kecepatan');
            $table->tinyInteger('petugas_profesionalitas')
                ->unsigned()->nullable()->after('petugas_kecakapan');

            // ===== Penilaian Website =====
            $table->tinyInteger('web_kemudahan')
                ->unsigned()->nullable()->after('petugas_profesionalitas');
            $table->tinyInteger('web_kecepatan')
                ->unsigned()->nullable()->after('web_kemudahan');
            $table->tinyInteger('web_stabilitas')
                ->unsigned()->nullable()->after('web_kecepatan');
            $table->tinyInteger('web_kejelasan')
                ->unsigned()->nullable()->after('web_stabilitas');
        });
    }

    public function down(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn([
                'petugas_keramahan',
                'petugas_kecepatan',
                'petugas_kecakapan',
                'petugas_profesionalitas',
                'web_kemudahan',
                'web_kecepatan',
                'web_stabilitas',
                'web_kejelasan',
            ]);
        });
    }
};
