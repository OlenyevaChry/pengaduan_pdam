<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('cover_home_path')->nullable()->after('cover_path');
            $table->string('cover_list_path')->nullable()->after('cover_home_path');
            $table->string('cover_detail_path')->nullable()->after('cover_list_path');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['cover_home_path', 'cover_list_path', 'cover_detail_path']);
        });
    }
};
