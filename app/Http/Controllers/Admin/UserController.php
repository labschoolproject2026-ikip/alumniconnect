<?php
namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Jurusan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\AkunGuruMail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('profile','class.jurusan')
            ->when(request('q'),    fn($q) => $q->where('name','like','%'.request('q').'%')
                                                 ->orWhere('email','like','%'.request('q').'%'))
            ->when(request('role'), fn($q) => $q->where('role', request('role')))
            ->latest()
            ->paginate(15)
            ->withQueryString(); // ← agar filter q & role ikut ke halaman Next/Prev
        return view('admin.users', compact('users'));
    }

    public function store(Request $r)
    {
        // ── Validasi (pakai Validator manual agar pesan error bisa tampil di banner & modal bisa dibuka ulang) ──
        $validator = Validator::make($r->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:teacher,admin,student',
            'class_id' => 'nullable|exists:classes,id',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'name.max'          => 'Nama maksimal 255 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role tidak valid.',
            'class_id.exists'   => 'Kelas yang dipilih tidak valid.',
        ]);

        if ($validator->fails()) {
            // Kembalikan error + input lama; 'error' flash dipakai banner, 'open_modal' untuk membuka kembali modal.
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', $validator->errors()->first())
                ->with('open_modal', 'tambah');
        }

        // ── Buat user (dibungkus try/catch agar error DB tampil jelas, bukan layar putih 500) ──
        try {
            $user = User::create([
                'name'                => $r->name,
                'email'               => $r->email,
                'password'            => Hash::make($r->password),
                'email_verified_at'   => now(),
                'role'                => $r->role,
                'class_id'            => $r->class_id,
                'verification_status' => 'approved',
                'student_status'      => 'active',
            ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat user: ' . $e->getMessage())
                ->with('open_modal', 'tambah');
        }

        // ── Kirim email kredensial (tidak boleh menggagalkan/menutupi pembuatan user) ──
        // Pakai \Throwable agar SMTP yang lambat/gagal tidak mem-block atau melempar fatal.
        try {
            Mail::to($user->email)->send(new AkunGuruMail(
                nama:     $user->name,
                email:    $user->email,
                password: $r->password,
                role:     $user->role,
            ));
            return back()->with('success', 'User berhasil ditambahkan. Kredensial dikirim ke ' . $user->email . '.');
        } catch (\Throwable $e) {
            return back()->with('success', 'User berhasil ditambahkan. (Email gagal terkirim — sampaikan kredensial secara manual)');
        }
    }

    public function update(Request $r, User $user)
    {
        $r->validate([
            'name' => 'required',
            'role' => 'required|in:student,teacher,admin',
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
        $user->forceDelete();
        return back()->with('success','User berhasil dihapus permanen.');
    }

    // ── Bulk Action ──────────────────────────────────────────
    public function bulkAction(Request $r)
    {
        $r->validate([
            'action'     => 'required|in:delete',
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        $ids = array_filter($r->user_ids, fn($id) => $id != auth()->id());

        if (empty($ids)) {
            return back()->with('error','Tidak ada user yang bisa diproses.');
        }

        User::whereIn('id', $ids)->forceDelete();
        return back()->with('success', count($ids) . ' user berhasil dihapus permanen.');
    }
}
