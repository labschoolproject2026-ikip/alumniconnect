<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\AlumniStatus;
use App\Models\MasterStatus;
use Illuminate\Http\Request;

class AlumniStatusController extends Controller
{
    public function index()
    {
        $user          = auth()->user();
        if ($user->student_status !== 'graduated')
            return redirect('/dashboard')->with('error','Fitur ini hanya untuk alumni.');
        $masterStatuses = MasterStatus::all();
        $activeStatuses = $user->alumniStatuses()->where('is_active',true)->pluck('status_id')->toArray();
        $customStatus   = $user->alumniStatuses()->where('is_active',true)
                              ->whereHas('status', fn($q) => $q->where('name','Lainnya'))
                              ->value('custom_status');
        return view('student.alumni_status', compact('masterStatuses','activeStatuses','customStatus'));
    }

    public function update(Request $r)
    {
        $r->validate([
            'status_ids'    => 'nullable|array|max:2',
            'status_ids.*'  => 'exists:master_status,id',
            'custom_status' => 'nullable|string|max:50',
        ]);
        $user = auth()->user();
        AlumniStatus::where('user_id',$user->id)->update(['is_active'=>false]);
        $lainnyaId = MasterStatus::where('name','Lainnya')->value('id');
        foreach ($r->status_ids ?? [] as $sid) {
            $custom = ($sid == $lainnyaId) ? $r->custom_status : null;
            AlumniStatus::updateOrCreate(
                ['user_id' => $user->id, 'status_id' => $sid],
                ['is_active' => true, 'custom_status' => $custom]
            );
        }
        return back()->with('success','Status alumni berhasil disimpan.');
    }
}
