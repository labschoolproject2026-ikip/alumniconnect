<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionnaire_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('questionnaire_id')->constrained()->cascadeOnDelete();
            $table->timestamp('submitted_at')->nullable();

            $table->unique(['user_id', 'questionnaire_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionnaire_submissions');
    }
};
