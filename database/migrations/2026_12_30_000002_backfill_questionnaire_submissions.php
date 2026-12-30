<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Isi tabel baru dari jawaban lama. Hanya menambah data, tidak mengubah/menghapus.
    public function up(): void
    {
        $lama = DB::table('questionnaire_answers as a')
            ->join('questionnaire_questions as q', 'q.id', '=', 'a.question_id')
            ->groupBy('a.user_id', 'q.questionnaire_id')
            ->select('a.user_id', 'q.questionnaire_id', DB::raw('MIN(a.created_at)'));

        DB::table('questionnaire_submissions')
            ->insertOrIgnoreUsing(['user_id', 'questionnaire_id', 'submitted_at'], $lama);
    }

    public function down(): void
    {
        // Sengaja kosong: tabel dihapus oleh migration sebelumnya.
    }
};
