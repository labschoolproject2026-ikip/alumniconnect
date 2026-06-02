<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    public function index()
    {
        $questionnaires = Questionnaire::with('questions.options')
            ->where('is_active', true)->get();

        // Cek pertanyaan mana yang sudah dijawab
        $answeredQuestionIds = QuestionnaireAnswer::where('user_id', auth()->id())
            ->pluck('question_id')->unique()->toArray();

        return view('student.questionnaire', compact('questionnaires', 'answeredQuestionIds'));
    }

    public function answer(Request $r, $id)
    {
        $q    = Questionnaire::with('questions')->findOrFail($id);
        $user = auth()->user();

        foreach ($q->questions as $question) {
            // Skip jika sudah dijawab
            $alreadyAnswered = QuestionnaireAnswer::where('user_id', $user->id)
                ->where('question_id', $question->id)->exists();
            if ($alreadyAnswered) continue;

            if ($question->type === 'text') {
                // Essay - satu record tanpa option_id
                QuestionnaireAnswer::create([
                    'user_id'     => $user->id,
                    'question_id' => $question->id,
                    'option_id'   => null,
                    'answer_text' => $r->input("text_{$question->id}"),
                ]);
            } elseif ($question->type === 'multiple_choice') {
                // Multiple choice - bisa pilih banyak, satu record per opsi
                $selectedOptions = $r->input("q_{$question->id}", []);
                if (!is_array($selectedOptions)) $selectedOptions = [$selectedOptions];
                foreach ($selectedOptions as $optId) {
                    if (!$optId) continue;
                    QuestionnaireAnswer::create([
                        'user_id'     => $user->id,
                        'question_id' => $question->id,
                        'option_id'   => (int) $optId,
                        'answer_text' => null,
                    ]);
                }
            } else {
                // single_choice - satu record
                $optId = $r->input("q_{$question->id}");
                if (!$optId) continue;
                QuestionnaireAnswer::create([
                    'user_id'     => $user->id,
                    'question_id' => $question->id,
                    'option_id'   => (int) $optId,
                    'answer_text' => null,
                ]);
            }
        }

        // Notifikasi ke guru pembuat kuesioner
        $guru = User::find($q->created_by);
        if ($guru) {
            Notification::create([
                'user_id' => $guru->id,
                'title'   => 'Kuesioner Diisi',
                'message' => auth()->user()->name . ' telah mengisi kuesioner "' . $q->title . '".',
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Kuesioner berhasil disimpan! Terima kasih.');
    }
}
