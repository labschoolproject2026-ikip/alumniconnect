<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('jobs', function (Blueprint $table) {
            // posted_by: siapa yang posting (teacher, admin, atau alumni)
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete()->after('jurusan_id');
            // source: 'internal' (guru/admin/alumni) atau 'external'
            $table->string('source')->default('internal')->after('posted_by');
        });
    }
    public function down(): void {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['posted_by']);
            $table->dropColumn(['posted_by','source']);
        });
    }
};
