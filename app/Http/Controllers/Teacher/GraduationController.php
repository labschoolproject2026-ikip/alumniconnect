<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Angkatan;
use App\Models\Notification;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class GraduationController extends Controller
{
    public function index()
    {
        $angkatanList = Angkatan::orderBy('tahun','desc')->get();
        $jurusanList  = Jurusan::all();
        $students     = collect();

        if (request('angkatan_id')) {
            $students = User::where('role','student')
                                ->whereHas('class', function($q) {
                    $q->where('angkatan_id', request('angkatan_id'));
                    if (request('jurusan_id')) {
                        $q->where('jurusan_id', request('jurusan_id'));
                    }
                })
                ->with('class.jurusan','class.angkatan','profile')
                ->get();
        }

        return view('teacher.graduation', compact('angkatanList','jurusanList','students'));
    }

    public function update(Request $r)
    {
        $r->validate(['students' => 'required|array']);
        foreach ($r->students as $data) {
            $student = User::find($data['id']);
            if (!$student) continue;
            $oldStatus = $student->student_status;
            $student->update([
                'student_status' => $data['status'],
                'graduated_at'   => $data['status'] === 'graduated' ? now() : null,
            ]);
            // Kirim notifikasi saat status berubah
            if ($oldStatus !== $data['status']) {
                $messages = [
                    'graduated'     => '🎓 Selamat! Kamu dinyatakan Lulus. Menu Alumni sekarang sudah aktif.',
                    'not_graduated' => 'Status kelulusanmu ditetapkan sebagai Tidak Lulus.',
                    'dropout'       => 'Status kamu diperbarui menjadi Dropout.',
                    'transferred'   => 'Status kamu diperbarui menjadi Transfer.',
                    'active'        => 'Status kamu diperbarui menjadi Siswa Aktif.',
                ];
                $titles = [
                    'graduated'     => '🎓 Status Kelulusan',
                    'not_graduated' => 'Status Kelulusan',
                    'dropout'       => 'Status Diperbarui',
                    'transferred'   => 'Status Diperbarui',
                    'active'        => 'Status Diperbarui',
                ];
                Notification::create([
                    'user_id' => $student->id,
                    'title'   => $titles[$data['status']] ?? 'Status Diperbarui',
                    'message' => $messages[$data['status']] ?? 'Status kamu telah diperbarui.',
                    'is_read' => false,
                ]);
            }
        }
        return back()->with('success', 'Status kelulusan berhasil disimpan.');
    }
}
