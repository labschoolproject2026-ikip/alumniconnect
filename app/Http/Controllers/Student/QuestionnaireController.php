<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireSubmission;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionnaireController extends Controller
{
    public function index()
    {
        // Kuesioner penilaian hanya untuk alumni
        if (auth()->user()->student_status !== 'graduated') {
            return redirect('/dashboard')->with('error', 'Fitur kuesioner hanya untuk alumni.');
        }

        $questionnaires = Questionnaire::with('questions.options')
            ->where('is_active', true)->whereNull('archived_at')->get();

        // Cek pertanyaan mana yang sudah dijawab
        $answeredQuestionIds = QuestionnaireAnswer::where('user_id', auth()->id())
            ->pluck('question_id')->unique()->toArray();

        return view('student.questionnaire', compact('questionnaires', 'answeredQuestionIds'));
    }

    public function answer(Request $r, $id)
    {
        $q    = Questionnaire::with('questions.options')->findOrFail($id);
        $user = auth()->user();

        // Kuesioner penilaian hanya untuk alumni
        if ($user->student_status !== 'graduated') {
            return redirect('/dashboard')->with('error', 'Fitur kuesioner hanya untuk alumni.');
        }

        // 1) Kuesioner yang sudah dinonaktifkan atau diarsipkan tidak boleh dijawab lagi
        if (! $q->is_active || $q->archived_at) {
            return back()->with('error', 'Kuesioner ini sudah ditutup dan tidak dapat diisi.');
        }

        // Pertanyaan yang sudah pernah dijawab dilewati (mencegah data ganda)
        $answeredIds = QuestionnaireAnswer::where('user_id', $user->id)
            ->whereIn('question_id', $q->questions->pluck('id'))
            ->pluck('question_id')->unique()->all();
        $pending = $q->questions->reject(fn ($qs) => in_array($qs->id, $answeredIds));

        if ($pending->isEmpty()) {
            return back()->with('error', 'Kamu sudah mengisi kuesioner ini.');
        }

        // 2) Semua pertanyaan yang belum dijawab wajib diisi
        foreach ($q->questions->values() as $i => $question) {
            if (in_array($question->id, $answeredIds)) continue;
            $nomor    = $i + 1;
            $validIds = $question->options->pluck('id')->all();

            if ($question->type === 'text') {
                if (trim((string) $r->input("text_{$question->id}")) === '') {
                    return back()->withInput()
                        ->withErrors(["text_{$question->id}" => "Pertanyaan nomor {$nomor} wajib diisi."]);
                }
            } else {
                $pilihan = array_filter((array) $r->input("q_{$question->id}", []));
                $sah     = array_intersect(array_map('intval', $pilihan), $validIds);
                if (empty($sah)) {
                    return back()->withInput()
                        ->withErrors(["q_{$question->id}" => "Pertanyaan nomor {$nomor} wajib dipilih."]);
                }
            }
        }

        // 3) Simpan jawaban + submission dalam satu transaksi (gagal satu, batal semua)
        $tersimpan = DB::transaction(function () use ($q, $r, $user) {
            // Kunci baris user supaya klik "Kirim" dua kali tidak membuat jawaban ganda
            User::whereKey($user->id)->lockForUpdate()->first();

            $answeredIds = QuestionnaireAnswer::where('user_id', $user->id)
                ->whereIn('question_id', $q->questions->pluck('id'))
                ->pluck('question_id')->unique()->all();
            $pending = $q->questions->reject(fn ($qs) => in_array($qs->id, $answeredIds));

            if ($pending->isEmpty()) {
                return false;
            }

            foreach ($pending as $question) {
                $validIds = $question->options->pluck('id')->all();

                if ($question->type === 'text') {
                    // Esai - satu record tanpa option_id
                    QuestionnaireAnswer::create([
                        'user_id'     => $user->id,
                        'question_id' => $question->id,
                        'option_id'   => null,
                        'answer_text' => trim($r->input("text_{$question->id}")),
                    ]);
                } else {
                    // Pilihan tunggal: satu record; pilihan ganda: satu record per opsi
                    $pilihan = array_map('intval', array_filter((array) $r->input("q_{$question->id}", [])));
                    $pilihan = array_values(array_intersect($pilihan, $validIds));
                    if ($question->type === 'single_choice') {
                        $pilihan = array_slice($pilihan, 0, 1);
                    }
                    foreach ($pilihan as $optId) {
                        QuestionnaireAnswer::create([
                            'user_id'     => $user->id,
                            'question_id' => $question->id,
                            'option_id'   => $optId,
                            'answer_text' => null,
                        ]);
                    }
                }
            }

            QuestionnaireSubmission::firstOrCreate(
                ['user_id' => $user->id, 'questionnaire_id' => $q->id],
                ['submitted_at' => now()]
            );

            return true;
        });

        if (! $tersimpan) {
            return back()->with('error', 'Kamu sudah mengisi kuesioner ini.');
        }

        // Notifikasi ke guru pembuat kuesioner
        $guru = User::find($q->created_by);
        if ($guru) {
            Notification::create([
                'user_id' => $guru->id,
                'title'   => 'Kuesioner Diisi',
                'message' => $user->name . ' telah mengisi kuesioner "' . $q->title . '".',
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Kuesioner berhasil disimpan! Terima kasih.');
    }
}
