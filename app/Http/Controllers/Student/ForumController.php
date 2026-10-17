<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Forum;
use App\Models\Notification;
use App\Models\ForumComment;
use App\Models\Jurusan;
use Illuminate\Http\Request;

/**
 * Forum dipakai bersama oleh siswa, alumni, guru, dan admin.
 * Guru & admin berperan sebagai moderator: boleh menghapus postingan/komentar siapa pun,
 * tetapi tetap hanya boleh mengedit komentar miliknya sendiri.
 */
class ForumController extends Controller
{
    private const COMMENT_MESSAGES = [
        'comment.required' => 'Komentar tidak boleh kosong.',
        'comment.max'      => 'Komentar maksimal 1000 karakter.',
    ];

    public function index()
    {
        $forums = Forum::with('user.profile','jurusan')->withCount('comments')
            ->when(request('jurusan_id'), fn($q) => $q->where('jurusan_id',request('jurusan_id')))
            ->latest()->paginate(10)->withQueryString();
        $jurusanList = Jurusan::all();
        return view('student.forum', compact('forums','jurusanList'));
    }

    public function create() { return view('student.forum_create',['jurusanList'=>Jurusan::all()]); }

    public function store(Request $r)
    {
        $r->validate(['title'=>'required|max:255','content'=>'required','jurusan_id'=>'nullable|exists:jurusan,id'],
        [
            'title.required'   => 'Judul forum wajib diisi.',
            'title.max'        => 'Judul maksimal 255 karakter.',
            'content.required' => 'Isi forum wajib diisi.',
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
        $user = auth()->user();
        if (! $forum->canDelete($user)) abort(403);

        // Dihapus moderator (bukan pemiliknya): beri tahu pemilik agar tidak bingung
        if (! $forum->isOwnedBy($user)) {
            $this->notifyModeration(
                $forum->user_id,
                'Postingan Dihapus',
                'Postingan kamu "' . $forum->title . '" di forum dihapus oleh ' . Forum::roleLabel($user) . '.'
            );
        }

        $forum->delete(); // komentar ikut terhapus (cascade di database)
        return redirect('/forum')->with('success','Post dihapus.');
    }

    public function comment(Request $r, $id)
    {
        // 404 jika forum tidak ada (sebelumnya error 500 karena foreign key)
        $forum = Forum::findOrFail($id);
        $r->validate(['comment'=>'required|max:1000'], self::COMMENT_MESSAGES);

        // Balasan selalu menempel ke komentar induk (maks. 1 tingkat),
        // dan induknya wajib berada di forum yang sama.
        $parentId = null;
        if ($r->parent_id) {
            $parent = ForumComment::where('forum_id', $forum->id)->find($r->parent_id);
            if ($parent) $parentId = $parent->parent_id ?: $parent->id;
        }

        ForumComment::create(['forum_id'=>$forum->id,'user_id'=>auth()->id(),'comment'=>$r->comment,'parent_id'=>$parentId]);

        // Notif ke pemilik forum (bukan diri sendiri)
        if ((int) $forum->user_id !== (int) auth()->id()) {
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
            if ($parentComment && (int) $parentComment->user_id !== (int) auth()->id()
                && (int) $parentComment->user_id !== (int) $forum->user_id) {
                Notification::create([
                    'user_id' => $parentComment->user_id,
                    'title'   => 'Balasan Komentar',
                    'message' => auth()->user()->name . ' membalas komentar kamu di forum "' . $forum->title . '"',
                    'is_read' => false,
                ]);
            }
        }

        return back()->with('success','Komentar ditambahkan.');
    }

    public function editComment(Forum $forum, ForumComment $comment)
    {
        $this->ensureBelongsToForum($forum, $comment);
        if (! $comment->canEdit(auth()->user())) {
            return back()->with('error','Kamu tidak bisa mengedit komentar orang lain.');
        }
        $forum->load(['user','jurusan','comments'=>fn($q)=>$q->whereNull('parent_id')->with(['user','replies.user'])->latest()]);
        return view('student.forum_show', compact('forum', 'comment'));
    }

    public function updateComment(Request $r, Forum $forum, ForumComment $comment)
    {
        $this->ensureBelongsToForum($forum, $comment);
        if (! $comment->canEdit(auth()->user())) abort(403);
        $r->validate(['comment' => 'required|max:1000'], self::COMMENT_MESSAGES);
        $comment->update(['comment' => $r->comment]);
        return redirect("/forum/{$forum->id}")->with('success','Komentar berhasil diperbarui.');
    }

    public function destroyComment(Forum $forum, ForumComment $comment)
    {
        $this->ensureBelongsToForum($forum, $comment);
        $user = auth()->user();
        if (! $comment->canDelete($user)) abort(403);

        if (! $comment->isOwnedBy($user)) {
            $this->notifyModeration(
                $comment->user_id,
                'Komentar Dihapus',
                'Komentar kamu di forum "' . $forum->title . '" dihapus oleh ' . Forum::roleLabel($user) . '.'
            );
        }

        // Hapus semua reply juga
        $comment->replies()->delete();
        $comment->delete();
        return back()->with('success','Komentar dihapus.');
    }

    /** Cegah manipulasi URL: komentar harus milik forum yang ada di URL. */
    private function ensureBelongsToForum(Forum $forum, ForumComment $comment): void
    {
        if ((int) $comment->forum_id !== (int) $forum->id) abort(404);
    }

    private function notifyModeration(int $userId, string $title, string $message): void
    {
        Notification::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'is_read' => false,
        ]);
    }
}
