<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index() { return view('admin.announcements', ['announcements' => Announcement::with('creator')->latest()->paginate(10)]); }
    public function create() { return view('admin.announcement_form', ['announcement' => null]); }
    public function store(Request $r) {
        $data = $r->validate(['title'=>'required','content'=>'required','category'=>'required','image'=>'nullable|image|max:2048']);
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('announcements','public');
        $ann = Announcement::create(array_merge($data,['created_by'=>auth()->id()]));
        // Notifikasi ke semua siswa/alumni
        User::where('role','student')->each(function($u) use ($ann) {
            Notification::create([
                'user_id' => $u->id,
                'title'   => 'Berita Baru',
                'message' => 'Ada berita baru: "' . $ann->title . '".',
                'is_read' => false,
            ]);
        });
        return redirect('/admin/announcements')->with('success','Berita berhasil dibuat.');
    }
    public function edit(Announcement $announcement) { return view('admin.announcement_form', compact('announcement')); }
    public function update(Request $r, Announcement $announcement) {
        $data = $r->validate(['title'=>'required','content'=>'required','category'=>'required','image'=>'nullable|image|max:2048']);
        if ($r->hasFile('image')) { if($announcement->image) Storage::disk('public')->delete($announcement->image); $data['image'] = $r->file('image')->store('announcements','public'); }
        $announcement->update($data);
        return redirect('/admin/announcements')->with('success','Berita diperbarui.');
    }
    public function destroy(Announcement $announcement) { if($announcement->image) Storage::disk('public')->delete($announcement->image); $announcement->delete(); return back()->with('success','Berita dihapus.'); }
}
