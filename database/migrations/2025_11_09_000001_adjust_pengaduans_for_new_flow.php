<?php

// database/migrations/2025_11_09_000001_adjust_pengaduans_for_new_flow.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pengaduans', function (Blueprint $t) {
            // 1) Tambah nilai 'diproses' ke enum status (butuh doctrine/dbal)
            $t->enum('status', ['baru','diproses','dikerjakan','ditunda','selesai'])
              ->default('baru')->change();

            // 2) Foto terpisah
            if (!Schema::hasColumn('pengaduans', 'foto_sebelum_path')) {
                $t->string('foto_sebelum_path')->nullable()->after('foto_bukti');
            }
            if (!Schema::hasColumn('pengaduans', 'foto_sesudah_path')) {
                $t->string('foto_sesudah_path')->nullable()->after('foto_sebelum_path');
            }

            // 3) Waktu-waktu tambahan
            if (!Schema::hasColumn('pengaduans', 'waktu_ditunda')) {
                $t->timestamp('waktu_ditunda')->nullable()->after('status');
            }
            if (!Schema::hasColumn('pengaduans', 'eta_berikutnya')) {
                $t->timestamp('eta_berikutnya')->nullable()->after('eta_berangkat');
            }
            if (!Schema::hasColumn('pengaduans', 'waktu_selesai')) {
                $t->timestamp('waktu_selesai')->nullable()->after('jadwal_kerja');
            }
        });
    }

    public function down(): void {
        Schema::table('pengaduans', function (Blueprint $t) {
            // optional: drop kolom baru, dan kembalikan enum lama bila perlu
            if (Schema::hasColumn('pengaduans', 'foto_sebelum_path')) $t->dropColumn('foto_sebelum_path');
            if (Schema::hasColumn('pengaduans', 'foto_sesudah_path')) $t->dropColumn('foto_sesudah_path');
            if (Schema::hasColumn('pengaduans', 'waktu_ditunda')) $t->dropColumn('waktu_ditunda');
            if (Schema::hasColumn('pengaduans', 'eta_berikutnya')) $t->dropColumn('eta_berikutnya');
            if (Schema::hasColumn('pengaduans', 'waktu_selesai')) $t->dropColumn('waktu_selesai');
            // enum rollback di-skip agar aman
        });
    }
};
