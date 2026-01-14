<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // kolom status kamu SUDAH ada, cuma kita pastikan default-nya 'baru'
            // (kalau kamu belum pakai doctrine/dbal, abaikan perubahan tipe/komentar)

            // Tambah kolom baru: kapan admin mengubah status (diterima / ditolak / dll)
            if (!Schema::hasColumn('pengaduans', 'status_admin_at')) {
                $table->timestamp('status_admin_at')
                      ->nullable()
                      ->after('status');
            }

            // Tambah kolom baru: kapan pengaduan berstatus "diterima"
            if (!Schema::hasColumn('pengaduans', 'waktu_diterima')) {
                $table->timestamp('waktu_diterima')
                      ->nullable()
                      ->after('status_admin_at');
            }
        });

        // OPTIONAL: kalau kamu mau tambahkan keterangan status termasuk "diterima"
        // dan kamu OK pakai raw SQL:
        //
        // DB::statement("
        //     ALTER TABLE pengaduans
        //     MODIFY status VARCHAR(255)
        //     DEFAULT 'baru'
        //     COMMENT 'baru, diterima, diproses, dikerjakan, ditunda, selesai, ditolak'
        // ");
    }

    public function down()
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'status_admin_at')) {
                $table->dropColumn('status_admin_at');
            }
            if (Schema::hasColumn('pengaduans', 'waktu_diterima')) {
                $table->dropColumn('waktu_diterima');
            }
        });

        // COMMENT kolom status kalau mau dikembalikan ke semula bisa kamu atur sendiri
        // pakai DB::statement lagi kalau diperlukan.
    }
};
