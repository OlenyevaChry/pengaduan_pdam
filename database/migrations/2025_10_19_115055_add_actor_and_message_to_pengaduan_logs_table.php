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
        Schema::table('pengaduan_logs', function (Blueprint $table) {
            // 🟢 Tambahkan kolom baru
            $table->string('actor_name')->nullable()->after('user_id');
            $table->text('message')->nullable()->after('ke_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan_logs', function (Blueprint $table) {
            // 🔴 Hapus kolom jika rollback
            $table->dropColumn(['actor_name', 'message']);
        });
    }
};
