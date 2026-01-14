<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // user_id (relasi user login)
            if (!Schema::hasColumn('pengaduans', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            }

            // pelanggan_id (opsional, untuk masa depan)
            if (!Schema::hasColumn('pengaduans', 'pelanggan_id')) {
                $table->unsignedBigInteger('pelanggan_id')->nullable()->after('user_id');
            }

            // identitas pelanggan
            if (!Schema::hasColumn('pengaduans', 'no_pelanggan')) {
                $table->string('no_pelanggan', 100)->nullable()->after('pelanggan_id');
            }
            if (!Schema::hasColumn('pengaduans', 'nama_pelanggan')) {
                $table->string('nama_pelanggan', 150)->nullable()->after('no_pelanggan');
            }
            if (!Schema::hasColumn('pengaduans', 'no_telepon')) {
                $table->string('no_telepon', 50)->nullable()->after('nama_pelanggan');
            }

            if (!Schema::hasColumn('pengaduans', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_telepon');
            }

            // koordinat lat/lng
            if (!Schema::hasColumn('pengaduans', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('pengaduans', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }

            // bidang inti pengaduan
            if (!Schema::hasColumn('pengaduans', 'kategori_kode')) {
                $table->string('kategori_kode', 20)->nullable()->index()->after('lng');
            }
            if (!Schema::hasColumn('pengaduans', 'judul')) {
                $table->string('judul', 255)->nullable()->after('kategori_kode');
            }
            if (!Schema::hasColumn('pengaduans', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('judul');
            }

            // file dan nomor tiket
            if (!Schema::hasColumn('pengaduans', 'foto_bukti')) {
                $table->string('foto_bukti', 255)->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('pengaduans', 'nomor_tiket')) {
                $table->string('nomor_tiket', 50)->unique()->nullable()->after('foto_bukti');
            }
        });

        // ENUM status: baru, dikerjakan, ditunda, selesai
        // Aman untuk MySQL: gunakan raw alter (menghindari masalah ->change() pada beberapa versi)
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            // Cek apakah kolom status ada; jika belum ada, tambahkan baru
            if (!Schema::hasColumn('pengaduans', 'status')) {
                Schema::table('pengaduans', function (Blueprint $table) {
                    $table->enum('status', ['baru','dikerjakan','ditunda','selesai'])
                          ->default('baru')
                          ->after('nomor_tiket')
                          ->index();
                });
            } else {
                DB::statement("ALTER TABLE `pengaduans` MODIFY `status` ENUM('baru','dikerjakan','ditunda','selesai') NOT NULL DEFAULT 'baru'");
            }
        } else {
            // fallback non-MySQL: jika tidak mendukung enum, pakai string indexed
            if (!Schema::hasColumn('pengaduans', 'status')) {
                Schema::table('pengaduans', function (Blueprint $table) {
                    $table->string('status', 32)->default('baru')->index()->after('nomor_tiket');
                });
            }
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom demi keamanan data
    }
};
