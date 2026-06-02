<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->when(request('category'), fn($q) => $q->where('category', request('category')))
            ->when(request('q'), fn($q) => $q->where('title','like','%'.request('q').'%'))
            ->latest()->paginate(10);
        return view('student.announcement', compact('announcements'));
    }

    public function show($id)
    {
        $ann = Announcement::with('creator')->findOrFail($id);
        $related = Announcement::where('id','!=',$id)
            ->where('category',$ann->category)
            ->latest()->limit(3)->get();
        return view('student.announcement_detail', compact('ann','related'));
    }
}
