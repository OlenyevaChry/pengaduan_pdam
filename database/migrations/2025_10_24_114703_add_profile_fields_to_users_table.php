<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('photo_path')->nullable()->after('password');
            $t->string('no_pelanggan')->nullable()->after('photo_path');
            $t->string('no_telepon')->nullable()->after('no_pelanggan');
            $t->string('alamat')->nullable()->after('no_telepon');
            $t->decimal('lat', 10, 7)->nullable()->after('alamat');
            $t->decimal('lng', 10, 7)->nullable()->after('lat');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['photo_path','no_pelanggan','no_telepon','alamat','lat','lng']);
        });
    }
};
