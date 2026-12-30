<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\QuestionnaireQuestion;
use App\Models\QuestionnaireOption;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireSubmission;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class QuestionnaireManagementController extends Controller
{
    public function index()
    {
        $questionnaires = Questionnaire::withCount('questions')
            ->where('created_by', auth()->id())
            ->latest()->paginate(10);
        return view('teacher.questionnaire', compact('questionnaires'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'title'       => 'required|max:255',
            'description' => 'nullable',
        ],[
            'title.required' => 'Judul kuesioner wajib diisi.',
            'title.max'      => 'Judul maksimal 255 karakter.',
        ]);
        $questionnaire = Questionnaire::create([
            'title'       => $r->title,
            'description' => $r->description,
            'created_by'  => auth()->id(),
            // Dibuat nonaktif dulu; baru tampil ke alumni setelah Guru mengaktifkannya
            'is_active'   => false,
        ]);

        return back()->with('success','Kuesioner berhasil dibuat. Tambahkan pertanyaan, lalu tekan Aktifkan agar tampil ke alumni.');
    }

    /**
     * Kirim notifikasi (bulk) ke semua user dengan role student/alumni.
     * Pakai insert() agar efisien walau penerimanya banyak.
     */
    private function notifyStudents(string $title, string $message): void
    {
        $now = now();
        $rows = User::where('role', 'student')
            ->where('student_status', 'graduated') // hanya alumni
            ->pluck('id')
            ->map(fn ($uid) => [
                'user_id'    => $uid,
                'title'      => $title,
                'message'    => $message,
                'is_read'    => false,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

        if (!empty($rows)) {
            Notification::insert($rows);
        }
    }

    public function questions($id)
    {
        $q = Questionnaire::where('id',$id)
            ->where('created_by',auth()->id())
            ->with('questions.options')
            ->firstOrFail();
        return view('teacher.questionnaire_questions', compact('q'));
    }

    public function storeQuestion(Request $r, $id)
    {
        $q = Questionnaire::where('id',$id)->where('created_by',auth()->id())->firstOrFail();
        $r->validate([
            'question' => 'required',
            'type'     => 'required|in:single_choice,multiple_choice,text',
            'options'  => 'nullable|array',
        ]);
        $question = QuestionnaireQuestion::create([
            'questionnaire_id' => $q->id,
            'question'         => $r->question,
            'type'             => $r->type,
            'max_answer'       => $r->max_answer ?? 1,
        ]);
        if ($r->options) {
            foreach (array_filter($r->options) as $opt) {
                QuestionnaireOption::create([
                    'question_id' => $question->id,
                    'option_text' => $opt,
                ]);
            }
        }
        return back()->with('success','Pertanyaan ditambahkan.');
    }

    public function results($id)
    {
        $q = Questionnaire::where('id',$id)
            ->where('created_by', auth()->id())
            ->with(['questions.options','questions.answers.user'])
            ->firstOrFail();

        $responderIds = QuestionnaireSubmission::where('questionnaire_id', $q->id)->pluck('user_id');

        $responders = User::with('profile','class.jurusan')
            ->whereIn('id', $responderIds)->get();

        // Tingkat respons = alumni sasaran yang sudah mengisi / seluruh alumni sasaran
        $sasaran       = User::where('role', 'student')->where('student_status', 'graduated');
        $targetCount   = (clone $sasaran)->count();
        $respondedCount = (clone $sasaran)->whereIn('id', $responderIds)->count();
        $responseRate  = $targetCount > 0 ? round($respondedCount / $targetCount * 100) : 0;

        $stats = [];
        foreach ($q->questions as $question) {
            if ($question->type !== 'text') {
                // Pembagi = jumlah orang yang menjawab, bukan jumlah pilihan
                $answers          = $question->answers->whereIn('user_id', $responders->modelKeys());
                $totalAnswers     = $answers->count();
                $totalRespondents = $answers->unique('user_id')->count();
                $optionCounts = [];
                foreach ($question->options as $opt) {
                    $count = $answers->where('option_id', $opt->id)->unique('user_id')->count();
                    $optionCounts[] = [
                        'label'   => $opt->option_text,
                        'count'   => $count,
                        'percent' => $totalRespondents > 0 ? round($count / $totalRespondents * 100) : 0,
                    ];
                }
                $stats[$question->id] = ['type'=>'choice','options'=>$optionCounts,'total'=>$totalAnswers,'respondents'=>$totalRespondents];
            } else {
                $textAnswers = $question->answers->whereNotNull('answer_text')->pluck('answer_text')->toArray();
                $stats[$question->id] = ['type'=>'text','answers'=>$textAnswers,'total'=>count($textAnswers)];
            }
        }

        return view('teacher.questionnaire_results', compact('q','responders','stats','targetCount','respondedCount','responseRate'));
    }

    public function toggleActive($id)
    {
        $q = Questionnaire::where('id',$id)->where('created_by',auth()->id())->firstOrFail();

        // Menonaktifkan
        if ($q->is_active) {
            $q->update(['is_active' => false]);
            return back()->with('success','Kuesioner dinonaktifkan dan tidak lagi tampil ke alumni.');
        }

        // Mengaktifkan: kuesioner harus punya pertanyaan dan tidak sedang diarsipkan
        if ($q->archived_at) {
            return back()->with('error','Pulihkan kuesioner dari arsip terlebih dahulu.');
        }
        if ($q->questions()->count() === 0) {
            return back()->with('error','Tambahkan minimal satu pertanyaan sebelum mengaktifkan kuesioner.');
        }

        $q->update(['is_active' => true]);

        // Notifikasi ke alumni bahwa kuesioner sudah bisa diisi
        $this->notifyStudents(
            'Kuesioner Baru',
            'Kuesioner "' . $q->title . '" telah tersedia. Mohon untuk mengisinya.'
        );

        return back()->with('success','Kuesioner diaktifkan dan notifikasi dikirim ke alumni.');
    }

    // ── ARSIPKAN: sembunyikan dari alumni tapi data tetap aman ──
    public function archive($id)
    {
        $q = Questionnaire::where('id',$id)->where('created_by',auth()->id())->firstOrFail();
        $q->update([
            'archived_at' => now(),
            'is_active'   => false,
        ]);
        return back()->with('success','Kuesioner berhasil diarsipkan. Data jawaban tetap tersimpan.');
    }

    // ── PULIHKAN dari arsip ──
    public function unarchive($id)
    {
        $q = Questionnaire::where('id',$id)->where('created_by',auth()->id())->firstOrFail();
        $q->update(['archived_at' => null]);
        return back()->with('success','Kuesioner berhasil dipulihkan dari arsip.');
    }

    // ── HAPUS PERMANEN: hanya jika yakin ──
    public function destroy($id)
    {
        $q = Questionnaire::where('id',$id)->where('created_by',auth()->id())->firstOrFail();
        $questionIds = $q->questions()->pluck('id');
        $answerCount = QuestionnaireAnswer::whereIn('question_id', $questionIds)->count();
        $q->delete();
        $msg = $answerCount > 0
            ? "Kuesioner dan {$answerCount} jawaban alumni dihapus permanen."
            : 'Kuesioner berhasil dihapus.';
        return back()->with('success', $msg);
    }
}
