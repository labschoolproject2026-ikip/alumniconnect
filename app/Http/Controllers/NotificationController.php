<?php
namespace App\Http\Controllers;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Support\BackgroundTasks;

class NotificationController extends Controller
{
    // Halaman notifikasi - otomatis tandai semua dibaca
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        auth()->user()->notifications()->where('is_read',false)->update(['is_read'=>true]);
        return view('notifications', compact('notifications'));
    }

    // Polling: ambil notifikasi belum dibaca TANPA menandai read (untuk toast/pop-up)
    public function poll()
    {
        $user = auth()->user();

        $unread = $user->notifications()
            ->where('is_read', false)
            ->latest('id')
            ->take(15)
            ->get(['id', 'title', 'message', 'created_at']);

        $count = $user->notifications()->where('is_read', false)->count();

        // Setelah respons terkirim, proses antrean broadcast email (pengganti cron job)
        app()->terminating(fn () => BackgroundTasks::runIfDue());

        $items = $unread->map(fn ($n) => [
            'id'      => $n->id,
            'title'   => $n->title,
            'message' => $n->message,
            'time'    => optional($n->created_at)->diffForHumans(),
        ])->values();

        return response()->json([
            // key untuk toast baru
            'unread_count'  => $count,
            'notifications' => $items,
            // alias lama (kompatibilitas dengan kode sebelumnya)
            'count'         => $count,
            'items'         => $items,
        ]);
    }

    // Tandai satu notif dibaca
    public function markRead($id)
    {
        Notification::where('id',$id)->where('user_id',auth()->id())->update(['is_read'=>true]);
        return back();
    }

    // Tandai semua dibaca
    public function markAllRead()
    {
        auth()->user()->notifications()->update(['is_read'=>true]);
        return back()->with('success','Semua notifikasi ditandai telah dibaca.');
    }

    // Hapus satu notifikasi
    public function destroy($id)
    {
        Notification::where('id',$id)->where('user_id',auth()->id())->delete();
        return back()->with('success','Notifikasi dihapus.');
    }

    // Hapus semua yang sudah dibaca
    public function destroyRead()
    {
        auth()->user()->notifications()->where('is_read',true)->delete();
        return back()->with('success','Semua notifikasi yang sudah dibaca dihapus.');
    }

    // Hapus semua notifikasi
    public function destroyAll()
    {
        auth()->user()->notifications()->delete();
        return back()->with('success','Semua notifikasi dihapus.');
    }
}