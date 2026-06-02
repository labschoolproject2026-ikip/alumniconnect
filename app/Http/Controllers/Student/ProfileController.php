<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user    = auth()->user();
        $profile = $user->profile;
        $class   = $user->class;
        return view('student.profile', compact('profile', 'class'));
    }

    // AJAX: upload foto saja (dipanggil setelah crop)
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ],
        [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'phone.max' => 'Nomor HP maksimal 20 karakter.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'bio.max' => 'Bio maksimal 500 karakter.',
            'instagram.max' => 'Username Instagram maksimal 50 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $user    = auth()->user();
        $profile = $user->profile;

        // Hapus foto lama
        if ($profile && $profile->photo) {
            Storage::disk('public')->delete($profile->photo);
        }

        // Simpan foto baru
        $path = $request->file('photo')->store('profile', 'public');

        // Update atau buat profil
        StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            ['photo' => $path]
        );

        return response()->json([
            'success' => true,
            'url'     => Storage::url($path) . '?v=' . time(),
        ]);
    }

    public function store(Request $request)
    {
        $user    = auth()->user();
        $isStaff = in_array($user->role, ['teacher', 'admin']);

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => $isStaff ? 'nullable' : 'required',
            'address'      => $isStaff ? 'nullable' : 'required',
            'parent_name'  => $isStaff ? 'nullable' : 'required',
            'parent_phone' => $isStaff ? 'nullable' : 'required',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'instagram'    => 'nullable|string|max:100',
            'bio'          => 'nullable|string|max:500',
        ],
        [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'phone.max' => 'Nomor HP maksimal 20 karakter.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'bio.max' => 'Bio maksimal 500 karakter.',
            'instagram.max' => 'Username Instagram maksimal 50 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        // Update nama
        $user->update(['name' => $data['name']]);
        unset($data['name']);

        // Handle foto (jika ada upload baru dari form biasa)
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $profile = $user->profile;
            if ($profile && $profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }
            $data['photo'] = $request->file('photo')->store('profile', 'public');
        } else {
            unset($data['photo']); // jangan overwrite foto yang sudah ada
        }

        $isComplete = $isStaff ? true
            : (!empty($request->phone) && !empty($request->address)
               && !empty($request->parent_name) && !empty($request->parent_phone));

        StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($data, ['is_complete' => $isComplete])
        );

        return redirect('/profile')->with('success', 'Profile berhasil disimpan!');
    }

    public function deletePhoto(Request $request)
    {
        $user    = auth()->user();
        $profile = $user->profile;

        if ($profile && $profile->photo) {
            Storage::disk('public')->delete($profile->photo);
            $profile->update(['photo' => null]);
        }

        return response()->json(['success' => true]);
    }

    public function update(Request $request)
    {
        return $this->store($request);
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ],
        [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'phone.max' => 'Nomor HP maksimal 20 karakter.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'bio.max' => 'Bio maksimal 500 karakter.',
            'instagram.max' => 'Username Instagram maksimal 50 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Sandi saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('password_success', 'Sandi berhasil diubah!');
    }
}
