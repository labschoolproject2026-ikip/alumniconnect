<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Forum;
use App\Models\Notification;
use App\Models\ForumComment;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $forums = Forum::with('user','jurusan')->withCount('comments')
            ->when(request('jurusan_id'), fn($q) => $q->where('jurusan_id',request('jurusan_id')))
            ->latest()->paginate(10);
        $jurusanList = Jurusan::all();
        return view('student.forum', compact('forums','jurusanList'));
    }

    public function create() { return view('student.forum_create',['jurusanList'=>Jurusan::all()]); }

    public function store(Request $r)
    {
        $r->validate(['title'=>'required|max:255','content'=>'required','jurusan_id'=>'nullable|exists:jurusan,id'],
        [
            'title.required' => 'Judul forum wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'content.required' => 'Isi forum wajib diisi.',
            'comment.required' => 'Komentar tidak boleh kosong.',
            'comment.max' => 'Komentar maksimal 1000 karakter.',
        ]);
        Forum::create(['user_id'=>auth()->id(),'title'=>$r->title,'content'=>$r->content,'jurusan_id'=>$r->jurusan_id]);
        return redirect('/forum')->with('success','Post berhasil dibuat.');
    }

    public function show(Forum $forum)
    {
        $forum->load(['user','jurusan','comments'=>fn($q)=>$q->whereNull('parent_id')->with(['user','replies.user'])->latest()]);
        return view('student.forum_show', compact('forum'));
    }

    public function destroy(Forum $forum)
    {
        if ($forum->user_id !== auth()->id()) abort(403);
        $forum->delete();
        return redirect('/forum')->with('success','Post dihapus.');
    }

    public function comment(Request $r, $id)
    {
        $r->validate(['comment'=>'required|max:1000'],
        [
            'title.required' => 'Judul forum wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'content.required' => 'Isi forum wajib diisi.',
            'comment.required' => 'Komentar tidak boleh kosong.',
            'comment.max' => 'Komentar maksimal 1000 karakter.',
        ]);
        $parentId = $r->parent_id;
        if ($parentId) {
            $parent = ForumComment::find($parentId);
            if ($parent && $parent->parent_id) $parentId = $parent->parent_id;
        }
        ForumComment::create(['forum_id'=>$id,'user_id'=>auth()->id(),'comment'=>$r->comment,'parent_id'=>$parentId]);

        $forum = Forum::find($id);

        // Notif ke pemilik forum (bukan diri sendiri)
        if ($forum && $forum->user_id !== auth()->id()) {
            Notification::create([
                'user_id' => $forum->user_id,
                'title'   => 'Komentar Baru',
                'message' => auth()->user()->name . ' mengomentari forum kamu: "' . $forum->title . '"',
                'is_read' => false,
            ]);
        }

        // Notif ke pemilik komentar induk jika reply
        if ($parentId) {
            $parentComment = ForumComment::find($parentId);
            if ($parentComment && $parentComment->user_id !== auth()->id()
                && $parentComment->user_id !== ($forum->user_id ?? null)) {
                Notification::create([
                    'user_id' => $parentComment->user_id,
                    'title'   => 'Balasan Komentar',
                    'message' => auth()->user()->name . ' membalas komentar kamu di forum "' . ($forum->title ?? '') . '"',
                    'is_read' => false,
                ]);
            }
        }

        return back()->with('success','Komentar ditambahkan.');
    }

    public function editComment(Forum $forum, ForumComment $comment)
    {
        // Hanya pemilik komentar yang boleh edit
        if ($comment->user_id !== auth()->id()) {
            return back()->with('error','Kamu tidak bisa mengedit komentar orang lain.');
        }
        $forum->load(['user','jurusan','comments'=>fn($q)=>$q->whereNull('parent_id')->with(['user','replies.user'])->latest()]);
        return view('student.forum_show', compact('forum', 'comment'));
    }

    public function updateComment(Request $r, Forum $forum, ForumComment $comment)
    {
        if ($comment->user_id !== auth()->id()) abort(403);
        $r->validate(['comment' => 'required|max:1000'],
        [
            'title.required' => 'Judul forum wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'content.required' => 'Isi forum wajib diisi.',
            'comment.required' => 'Komentar tidak boleh kosong.',
            'comment.max' => 'Komentar maksimal 1000 karakter.',
        ]);
        $comment->update(['comment' => $r->comment]);
        return redirect("/forum/{$forum->id}")->with('success','Komentar berhasil diperbarui.');
    }

    public function destroyComment(Forum $forum, ForumComment $comment)
    {
        if ($comment->user_id !== auth()->id()) abort(403);
        // Hapus semua reply juga
        $comment->replies()->delete();
        $comment->delete();
        return back()->with('success','Komentar dihapus.');
    }
}
