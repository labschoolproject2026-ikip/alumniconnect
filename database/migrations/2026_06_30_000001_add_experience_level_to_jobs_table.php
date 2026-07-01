<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('jobs', function (Blueprint $table) {
            // Tingkat syarat pengalaman:
            // fresh = fresh graduate boleh melamar; exp = berpengalaman (bebas tahun);
            // 1/3/5 = minimal sekian tahun.
            $table->string('experience_level')->default('fresh')->after('jurusan_id');
        });
    }
    public function down(): void {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('experience_level');
        });
    }
};
