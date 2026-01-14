<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pengaduans', function (Blueprint $t) {
            if (!Schema::hasColumn('pengaduans', 'rejection_note')) {
                $t->text('rejection_note')->nullable();
            }
        });
    }
    public function down(): void {
        Schema::table('pengaduans', function (Blueprint $t) {
            $t->dropColumn('rejection_note');
        });
    }
};
