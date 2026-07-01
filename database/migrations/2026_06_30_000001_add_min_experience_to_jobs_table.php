<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('jobs', function (Blueprint $table) {
            // 0 = fresh graduate boleh; 1/3/5 = minimal pengalaman (tahun)
            $table->unsignedTinyInteger('min_experience')->default(0)->after('jurusan_id');
        });
    }
    public function down(): void {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('min_experience');
        });
    }
};
