<?php
namespace App\Http\Controllers;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Halaman notifikasi - otomatis tandai semua dibaca
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        auth()->user()->notifications()->where('is_read',false)->update(['is_read'=>true]);
        return view('notifications', compact('notifications'));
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
