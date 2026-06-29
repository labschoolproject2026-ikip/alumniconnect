<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('broadcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->text('message');
            $table->string('filter_summary')->nullable();
            $table->integer('recipients_count')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('broadcasts'); }
};
