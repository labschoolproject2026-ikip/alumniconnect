<?php
namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    // Tampilkan semua berita (baca semua, tapi aksi hanya milik sendiri)
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->latest()
            ->paginate(10);

        return view('teacher.announcement', compact('announcements'));
    }

    public function create()
    {
        return view('teacher.announcement_form', ['announcement' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'category' => 'required|in:Akademik,Prestasi,Kegiatan,Umum',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        $data['created_by'] = auth()->id();

        Announcement::create($data);

        // Notifikasi ke semua siswa/alumni
        $announcement = Announcement::latest()->first();
        User::where('role','student')->each(function($u) use ($announcement) {
            Notification::create([
                'user_id' => $u->id,
                'title'   => 'Berita Baru',
                'message' => 'Ada berita baru: "' . $announcement->title . '".',
                'is_read' => false,
            ]);
        });

        return redirect('/teacher/announcements')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit($id)
    {
        // Hanya bisa edit berita milik sendiri
        $announcement = Announcement::where('id', $id)
            ->where('created_by', auth()->id())
            ->firstOrFail();

        return view('teacher.announcement_form', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        // Hanya bisa update berita milik sendiri
        $announcement = Announcement::where('id', $id)
            ->where('created_by', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'category' => 'required|in:Akademik,Prestasi,Kegiatan,Umum',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($data);

        return redirect('/teacher/announcements')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // Hanya bisa hapus berita milik sendiri
        $announcement = Announcement::where('id', $id)
            ->where('created_by', auth()->id())
            ->firstOrFail();

        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
