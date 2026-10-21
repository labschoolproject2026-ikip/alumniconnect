<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\Classes;
use App\Models\Notification;
use App\Mail\UserBaruMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register', [
            'jurusan'  => Jurusan::all(),
            'angkatan' => Angkatan::all(),
        ]);
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    public function login(Request $r)
    {
        $credentials = $r->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials, $r->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah'])
                ->withInput();
        }

        $r->session()->regenerate();
        $user = Auth::user();

        // Cek verifikasi email hanya untuk siswa
        if ($user->role === 'student' && !$user->hasVerifiedEmail()) {
            Auth::logout();
            return redirect('/login')
                ->withErrors(['email' => 'Email Anda belum diverifikasi. Silakan periksa kotak masuk email Anda.'])
                ->with('show_resend', true);
        }

        // Redirect berdasarkan role
        if ($user->role === 'admin') return redirect('/admin/dashboard');
        if ($user->role === 'teacher') return redirect('/dashboard');

        // Siswa/Alumni: cek profil, langsung akses tanpa perlu approval
        if (!$user->profile || !$user->profile->is_complete) {
            return redirect('/profile');
        }

        return redirect('/dashboard');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|confirmed|min:8',
            'jurusan_id'  => 'required|exists:jurusan,id',
            'angkatan_id' => 'required|exists:angkatan,id',
            'class_id'    => [
                'required',
                Rule::exists('classes', 'id')->where(function ($q) use ($r) {
                    $q->where('jurusan_id', $r->jurusan_id)
                      ->where('angkatan_id', $r->angkatan_id);
                })
            ]
        ], [
            'name.required'        => 'Nama lengkap wajib diisi.',
            'name.max'             => 'Nama maksimal 255 karakter.',
            'email.required'       => 'Alamat email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Email ini sudah terdaftar. Gunakan email lain atau langsung login.',
            'password.required'    => 'Password wajib diisi.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'password.min'         => 'Password minimal 8 karakter.',
            'jurusan_id.required'  => 'Silakan pilih jurusan.',
            'jurusan_id.exists'    => 'Jurusan yang dipilih tidak valid.',
            'angkatan_id.required' => 'Silakan pilih angkatan.',
            'angkatan_id.exists'   => 'Angkatan yang dipilih tidak valid.',
            'class_id.required'    => 'Silakan pilih kelas.',
            'class_id.exists'      => 'Kelas tidak ditemukan untuk jurusan dan angkatan yang dipilih.',
        ]);

        // Cegah double submit race condition: lock per email selama 10 detik
        $lockKey = 'register:'.strtolower($data['email']);
        $lock = Cache::lock($lockKey, 10);
        if (! $lock->get()) {
            return back()
                ->withErrors(['email' => 'Permintaan pendaftaran sedang diproses, silakan tunggu beberapa detik.'])
                ->withInput();
        }

        try {
            $user = DB::transaction(function () use ($data) {
                return User::create([
                    'name'                => $data['name'],
                    'email'               => $data['email'],
                    'password'            => Hash::make($data['password']),
                    'class_id'            => $data['class_id'],
                    'role'                => 'student',
                    'verification_status' => 'approved',
                    'student_status'      => 'active',
                ]);
            });
        } catch (QueryException $e) {
            // Duplicate entry (race condition lolos validasi)
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'Duplicate entry') || str_contains($e->getMessage(), 'UNIQUE constraint')) {
                return back()
                    ->withErrors(['email' => 'Email ini sudah terdaftar. Gunakan email lain atau langsung login.'])
                    ->withInput();
            }
            throw $e;
        } finally {
            $lock->release();
        }

        try {
            event(new Registered($user));
        } catch (\Exception $e) {
            $user->delete();
            return back()->withErrors(['email' => 'Gagal kirim email verifikasi, coba lagi.']);
        }

        // Notifikasi web + email ke semua admin dan guru (queue agar tidak block & tidak dobel jika rollback)
        $this->notifikasiUserBaru($user);

        return redirect('/login')->with(
            'success',
            'Pendaftaran berhasil. Silakan cek email untuk verifikasi akun.'
        );
    }

    private function notifikasiUserBaru(User $newUser): void
    {
        // Notifikasi web ke semua admin dan guru
        $adminsGuru = User::whereIn('role', ['admin','teacher'])->get();
        foreach ($adminsGuru as $ag) {
            Notification::create([
                'user_id' => $ag->id,
                'title'   => 'Pengguna Baru Mendaftar',
                'message' => $newUser->name . ' baru saja mendaftar sebagai siswa.',
                'is_read' => false,
            ]);
        }

        // Email notifikasi dikirim setelah halaman tampil ke pengguna,
        // jadi pendaftaran tidak terasa lambat dan tidak perlu antrean/cron.
        $penerima = $adminsGuru->pluck('email')->filter()->all();
        $nama = $newUser->name; $email = $newUser->email; $role = $newUser->role;
        app()->terminating(function () use ($penerima, $nama, $email, $role) {
            foreach ($penerima as $to) {
                try {
                    Mail::to($to)->sendNow(new UserBaruMail(
                        namaBaru:  $nama,
                        emailBaru: $email,
                        role:      $role,
                    ));
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Gagal kirim UserBaruMail: '.$e->getMessage(), ['email' => $to]);
                }
            }
        });
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email'], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);
        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => 'Silakan periksa kotak masuk email Anda.'])
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        $status = Password::reset(
            $request->only('email','password','password_confirmation','token'),
            function ($user, $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('success','Password berhasil direset.')
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function getClasses(Request $request)
    {
        $request->validate([
            'jurusan_id'  => 'required|exists:jurusan,id',
            'angkatan_id' => 'required|exists:angkatan,id',
        ]);
        $classes = Classes::where('jurusan_id', $request->jurusan_id)
            ->where('angkatan_id', $request->angkatan_id)
            ->orderBy('name')
            ->get(['id','name']);
        return response()->json($classes);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
