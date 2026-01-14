<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->enum('status', [
                'baru',
                'diterima',
                'diproses',
                'dikerjakan',
                'ditunda',
                'selesai',
                'ditolak',
            ])->default('baru')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // enum lama (kalau mau rollback)
            $table->enum('status', [
                'baru',
                'diproses',
                'dikerjakan',
                'ditunda',
                'selesai',
                'ditolak',
            ])->default('baru')->change();
        });
    }
};
