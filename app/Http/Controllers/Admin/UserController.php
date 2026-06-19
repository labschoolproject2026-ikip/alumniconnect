<?php
namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Jurusan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AkunGuruMail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('profile','class.jurusan')
            ->when(request('q'), fn($query) => $query->where('name','like','%'.request('q').'%')
                                                      ->orWhere('email','like','%'.request('q').'%'))
            ->when(request('role'), fn($query) => $query->where('role',request('role')))
            ->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:6',
            'role'           => 'required|in:teacher,admin,student',
            'class_id'       => 'nullable|exists:classes,id',
            'student_status' => 'nullable|in:active,graduated,not_graduated,transferred,dropout',
            'graduated_at'   => 'nullable|date',
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email ini sudah terdaftar.',
            'password.required'=> 'Password wajib diisi.',
            'password.min'     => 'Password minimal 6 karakter.',
            'role.required'    => 'Role wajib dipilih.',
        ]);

        User::create([
            'name'                => $r->name,
            'email'               => $r->email,
            'password'            => Hash::make($r->password),
            'email_verified_at'   => now(),
            'role'                => $r->role,
            'class_id'            => $r->class_id,
            'verification_status' => $r->verification_status ?? 'approved',
            'student_status'      => $r->student_status ?? 'active',
            'graduated_at'        => $r->graduated_at,
        ]);

        try {
            Mail::to($r->email)->send(new AkunGuruMail(
                nama:     $r->name,
                email:    $r->email,
                password: $r->password,
                role:     $r->role,
            ));
            return back()->with('success', 'User berhasil ditambahkan. Kredensial login telah dikirim ke email ' . $r->email . '.');
        } catch (\Exception $e) {
            return back()->with('success', 'User berhasil ditambahkan. (Email gagal terkirim — sampaikan kredensial secara manual)');
        }
    }

    public function update(Request $r, User $user)
    {
        $r->validate([
            'name' => 'required',
            'role' => 'required|in:student,teacher,admin',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
        ]);

        $data = $r->only(['name','role']);
        if ($r->password) $data['password'] = Hash::make($r->password);
        $user->update($data);
        return back()->with('success','User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error','Tidak bisa hapus akun sendiri.');
        }
        $user->forceDelete(); // hapus permanen dari database
        return back()->with('success','User berhasil dihapus permanen.');
    }

    // ══════════════════════════════════════════════════════════
    // METHOD BARU: Bulk Action (graduate / delete banyak user)
    // Route: POST /admin/users/bulk-action
    // ══════════════════════════════════════════════════════════
    public function bulkAction(Request $r)
    {
        $r->validate([
            'action'   => 'required|in:graduate,delete',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        $ids  = $r->user_ids;
        $self = auth()->id();

        // Jangan proses diri sendiri
        $ids = array_filter($ids, fn($id) => $id != $self);

        if (empty($ids)) {
            return back()->with('error', 'Tidak ada user yang bisa diproses (tidak bisa proses akun sendiri).');
        }

        if ($r->action === 'graduate') {
            User::whereIn('id', $ids)->update([
                'student_status' => 'graduated',
                'graduated_at'   => now(),
            ]);
            return back()->with('success', count($ids) . ' siswa berhasil ditandai lulus.');
        }

        if ($r->action === 'delete') {
            User::whereIn('id', $ids)->forceDelete(); // hapus permanen dari database
            return back()->with('success', count($ids) . ' user berhasil dihapus permanen.');
        }
    }
}
