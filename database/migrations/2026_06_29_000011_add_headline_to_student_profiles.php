<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('student_profiles', function (Blueprint $table) {
            // Headline/profesi yang tampil di bawah nama pada CV (diisi alumni; opsional)
            $table->string('headline', 100)->nullable()->after('summary');
        });
    }
    public function down(): void {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn('headline');
        });
    }
};
