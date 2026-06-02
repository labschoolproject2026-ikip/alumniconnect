@extends('layouts.app')
@section('page-title','Profile')
@section('content')
@php
    $user      = auth()->user();
    $isTeacher = $user->role === 'teacher';
    $isAdmin   = $user->role === 'admin';
    $isStaff   = $isTeacher || $isAdmin;
    $photoUrl  = ($profile && $profile->photo) ? Storage::url($profile->photo) : null;
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">

<div style="display:grid;grid-template-columns:300px 1fr;gap:16px;align-items:start">

    {{-- KARTU PROFIL KIRI --}}
    <div class="card" style="text-align:center;padding:24px 20px">
        {{-- Avatar --}}
        <div style="position:relative;width:110px;height:110px;margin:0 auto 14px">
            <div id="avatarWrap" style="width:110px;height:110px;border-radius:50%;
                background:#0F2744;overflow:hidden;border:3px solid #E2E8F0;
                display:flex;align-items:center;justify-content:center;
                font-size:36px;font-weight:800;color:#fff">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}?t={{ time() }}" alt="foto"
                         style="width:110px;height:110px;object-fit:cover;display:block"
                         onerror="this.style.display='none'">
                @else
                    {{ strtoupper(substr($user->name,0,2)) }}
                @endif
            </div>

        </div>

        {{-- Upload area klik di avatar --}}
        <div style="margin-bottom:12px;display:flex;gap:8px;justify-content:center;flex-wrap:wrap">
            <label for="photoTrigger" style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;
                   font-size:11px;font-weight:700;color:#2563EB;
                   background:#EFF6FF;padding:5px 12px;border-radius:7px;border:1px solid #BFDBFE">
                <i class="fa-solid fa-camera" style="font-size:10px"></i> Ganti Foto
            </label>
            <input type="file" id="photoTrigger" accept="image/jpg,image/jpeg,image/png"
                   style="display:none" onchange="openCropper(this)">
            @if($photoUrl)
            <button onclick="deletePhoto()" id="deletePhotoBtn"
                    style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;
                           font-size:11px;font-weight:700;color:#DC2626;
                           background:#FEF2F2;padding:5px 12px;border-radius:7px;
                           border:1px solid #FECACA;font-family:inherit">
                <i class="fa-solid fa-trash" style="font-size:10px"></i> Hapus Foto
            </button>
            @endif
        </div>

        <div style="font-size:17px;font-weight:800;color:#0F172A;margin-bottom:3px">{{ $user->name }}</div>
        <div style="font-size:12px;color:#94A3B8;margin-bottom:8px">
            @if($isAdmin) Administrator
            @elseif($isTeacher) Guru / Wali Kelas
            @elseif($class) {{ $class->name }} · Angkatan {{ $class->angkatan->tahun??'' }}
            @else Alumni @endif
        </div>


        {{-- Status foto upload --}}
        <div id="photoStatus" style="display:none;font-size:11px;margin-bottom:10px;padding:6px 10px;border-radius:7px"></div>

        {{-- Info kontak --}}
        <div style="border-top:1px solid #F1F5F9;padding-top:14px;text-align:left">
            @foreach([['fa-envelope','Email',$user->email],['fa-phone','No. HP',$profile->phone??'-'],['fa-location-dot','Alamat',$profile->address??'-'],['fa-brands fa-instagram','Instagram',$profile->instagram??'-']] as [$ico,$lbl,$val])
            <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px">
                <div style="width:28px;height:28px;border-radius:7px;background:#F1F5F9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fa-solid {{ $ico }}" style="font-size:11px;color:#64748B"></i>
                </div>
                <div>
                    <div style="font-size:10px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.05em">{{ $lbl }}</div>
                    <div style="font-size:12px;font-weight:600;color:#0F172A;word-break:break-all">{{ $val }}</div>
                </div>
            </div>
            @endforeach
            @if(!$isStaff)
            <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px">
                <div style="width:28px;height:28px;border-radius:7px;background:#F1F5F9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fa-solid fa-users" style="font-size:11px;color:#64748B"></i>
                </div>
                <div>
                    <div style="font-size:10px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Orang Tua</div>
                    <div style="font-size:12px;font-weight:600;color:#0F172A">{{ $profile->parent_name??'-' }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $profile->parent_phone??'' }}</div>
                </div>
            </div>
            @endif
            @if($profile && $profile->bio)
            <div style="padding:10px;background:#F8FAFF;border-radius:9px;margin-top:4px">
                <div style="font-size:10px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Bio</div>
                <div style="font-size:12px;color:#334155;line-height:1.6">{{ $profile->bio }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- FORM EDIT KANAN --}}
    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <i class="fa-solid fa-pen-to-square" style="color:#2563EB"></i> Edit Profile
        </div>
        <form method="POST" action="/profile" enctype="multipart/form-data">
            @csrf
            <div class="fr">
                <label class="lbl">Nama Lengkap</label>
                <input class="inp" type="text" name="name" value="{{ $user->name }}" required>
            </div>
            <div class="fr">
                <label class="lbl">No. HP{{ $isStaff?'':' *' }}</label>
                <input class="inp" name="phone" value="{{ $profile->phone??'' }}"
                    {{ $isStaff?'':'required' }} placeholder="08xxxxxxxxxx">
            </div>
            <div class="fr">
                <label class="lbl">Alamat{{ $isStaff?'':' *' }}</label>
                <input class="inp" name="address" value="{{ $profile->address??'' }}"
                    {{ $isStaff?'':'required' }} placeholder="Jl. nama jalan, kota">
            </div>
            @if(!$isStaff)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px" class="fr">
                <div>
                    <label class="lbl">Nama Orang Tua *</label>
                    <input class="inp" name="parent_name" value="{{ $profile->parent_name??'' }}" required>
                </div>
                <div>
                    <label class="lbl">HP Orang Tua *</label>
                    <input class="inp" name="parent_phone" value="{{ $profile->parent_phone??'' }}" required>
                </div>
            </div>
            @endif
            <div class="fr">
                <label class="lbl">Instagram</label>
                <input class="inp" name="instagram" value="{{ $profile->instagram??'' }}" placeholder="@username">
            </div>
            <div class="fr">
                <label class="lbl">Bio</label>
                <textarea class="inp" name="bio" rows="3" style="resize:vertical"
                    placeholder="Ceritakan sedikit tentang dirimu...">{{ $profile->bio??'' }}</textarea>
            </div>
            <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:12px;color:#1E40AF">
                <i class="fa-solid fa-circle-info"></i>
                Untuk mengganti foto profil, klik tombol <strong>"Ganti Foto"</strong> di kartu kiri.
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:12px;font-size:13px">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

{{-- ═══ MODAL CROP ═══ --}}
<div id="cropModal" style="display:none;position:fixed;inset:0;z-index:9999;
     background:rgba(0,0,0,.8);align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:18px;padding:24px;
                width:min(520px,95vw);display:flex;flex-direction:column;gap:14px">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:15px;font-weight:800;color:#0F172A">Sesuaikan Foto Profil</div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px">Geser & zoom untuk mengatur area</div>
            </div>
            <button onclick="closeCropper()" style="background:#F1F5F9;border:none;border-radius:8px;
                    width:32px;height:32px;cursor:pointer;font-size:18px;color:#64748B">×</button>
        </div>
        <div style="background:#1E293B;border-radius:12px;overflow:hidden;height:340px;
                    display:flex;align-items:center;justify-content:center">
            <img id="cropImage" src="" style="max-width:100%;max-height:340px;display:block">
        </div>
        <div style="display:flex;gap:8px;justify-content:center">
            <button onclick="cropperInstance.rotate(-90)" style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:600;color:#334155;cursor:pointer;font-family:inherit">
                <i class="fa-solid fa-rotate-left"></i> Putar Kiri
            </button>
            <button onclick="cropperInstance.rotate(90)" style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:600;color:#334155;cursor:pointer;font-family:inherit">
                <i class="fa-solid fa-rotate-right"></i> Putar Kanan
            </button>
            <button onclick="cropperInstance.reset()" style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:600;color:#334155;cursor:pointer;font-family:inherit">
                <i class="fa-solid fa-arrows-rotate"></i> Reset
            </button>
        </div>
        <div style="display:flex;gap:8px">
            <button onclick="closeCropper()" style="flex:1;background:#fff;border:1.5px solid #E2E8F0;border-radius:10px;padding:11px;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;color:#334155">
                Batal
            </button>
            <button onclick="uploadCroppedPhoto()" id="uploadBtn" style="flex:2;background:#0F2744;border:none;border-radius:10px;padding:11px;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;color:#fff">
                <i class="fa-solid fa-cloud-arrow-up"></i> Simpan Foto
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
<script>
var cropperInstance = null;

function openCropper(input) {
    if (!input.files || !input.files[0]) return;
    var file = input.files[0];
    if (file.size > 5 * 1024 * 1024) { alert('Ukuran file maks 5MB.'); return; }
    var reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('cropImage').src = e.target.result;
        var modal = document.getElementById('cropModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(function() {
            if (cropperInstance) cropperInstance.destroy();
            cropperInstance = new Cropper(document.getElementById('cropImage'), {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.85,
                guides: true,
                cropBoxMovable: true,
                cropBoxResizable: true,
            });
        }, 150);
    };
    reader.readAsDataURL(file);
}

function closeCropper() {
    document.getElementById('cropModal').style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('photoTrigger').value = '';
    if (cropperInstance) { cropperInstance.destroy(); cropperInstance = null; }
}

function showStatus(msg, isSuccess) {
    var el = document.getElementById('photoStatus');
    el.textContent = msg;
    el.style.display = 'block';
    el.style.background = isSuccess ? '#D1FAE5' : '#FEE2E2';
    el.style.color       = isSuccess ? '#065F46'  : '#991B1B';
    if (isSuccess) setTimeout(function(){ el.style.display='none'; }, 4000);
}

function uploadCroppedPhoto() {
    if (!cropperInstance) return;
    var btn = document.getElementById('uploadBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengupload...';
    btn.disabled  = true;

    cropperInstance.getCroppedCanvas({
        width: 400, height: 400,
        imageSmoothingEnabled: true,
        imageSmoothingQuality: 'high',
    }).toBlob(function(blob) {
        var formData = new FormData();
        formData.append('photo', blob, 'profile.jpg');
        formData.append('_token', '{{ csrf_token() }}');

        fetch('/profile/photo', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                // Update semua avatar di halaman
                var newUrl = data.url;
                document.getElementById('avatarWrap').innerHTML =
                    '<img src="'+newUrl+'" style="width:110px;height:110px;object-fit:cover;display:block">';

                // Tutup modal
                document.getElementById('cropModal').style.display = 'none';
                document.body.style.overflow = '';
                document.getElementById('photoTrigger').value = '';
                if (cropperInstance) { cropperInstance.destroy(); cropperInstance = null; }

                showStatus('✓ Foto berhasil disimpan!', true);

                // Reload sidebar & topbar avatar setelah 500ms
                setTimeout(function(){ window.location.reload(); }, 1500);
            } else {
                showStatus('Gagal menyimpan foto. Coba lagi.', false);
            }
        })
        .catch(function(err) {
            console.error(err);
            showStatus('Error: ' + err.message, false);
        })
        .finally(function() {
            btn.innerHTML = '<i class="fa-solid fa-cloud-arrow-up"></i> Simpan Foto';
            btn.disabled  = false;
        });
    }, 'image/jpeg', 0.92);
}

document.getElementById('cropModal').addEventListener('click', function(e) {
    if (e.target === this) closeCropper();
});

function deletePhoto() {
    showConfirm({
        type:        'warning',
        title:       'Hapus Foto Profil',
        message:     'Foto profil akan dihapus dan diganti dengan inisial nama.',
        confirmText: 'Ya, Hapus Foto',
        icon:        'fa-image',
        callback: function() {
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var btn = document.getElementById('deletePhotoBtn');
            if (btn) { btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>'; btn.disabled = true; }

            fetch('/profile/photo', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN':    csrfToken,
                    'X-Requested-With':'XMLHttpRequest',
                    'Accept':          'application/json',
                }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    showStatus('Foto berhasil dihapus!', true);
                    setTimeout(function(){ window.location.reload(); }, 1000);
                } else {
                    showStatus('Gagal menghapus foto.', false);
                    if (btn) { btn.innerHTML = '<i class="fa-solid fa-trash" style="font-size:10px"></i> Hapus Foto'; btn.disabled = false; }
                }
            })
            .catch(function(err) {
                showStatus('Error: ' + err.message, false);
                if (btn) { btn.innerHTML = '<i class="fa-solid fa-trash" style="font-size:10px"></i> Hapus Foto'; btn.disabled = false; }
            });
        }
    });
}</script>

{{-- TOMBOL UBAH SANDI --}}
<div class="card" style="margin-top:16px;display:flex;align-items:center;justify-content:space-between;padding:16px 20px">
    <div>
        <div style="font-size:13px;font-weight:700;color:#0F172A">Ubah Sandi</div>
        <div style="font-size:11px;color:#94A3B8;margin-top:2px">Perbarui kata sandi akun kamu</div>
    </div>
    <button onclick="openPasswordModal()"
        style="background:#F8FAFF;border:1.5px solid #BFDBFE;border-radius:9px;padding:8px 16px;
               font-size:12px;font-weight:700;color:#2563EB;cursor:pointer;font-family:inherit;
               display:flex;align-items:center;gap:6px;transition:all .2s"
        onmouseover="this.style.background='#EFF6FF'" onmouseout="this.style.background='#F8FAFF'">
        <i class="fa-solid fa-lock"></i> Ubah Sandi
    </button>
</div>

{{-- SUCCESS FLASH --}}
@if(session('password_success'))
<div class="alert-success" style="margin-top:12px">
    <i class="fa-solid fa-circle-check"></i> {{ session('password_success') }}
</div>
@endif

{{-- MODAL UBAH SANDI --}}
<div id="passwordModal" style="display:none;position:fixed;inset:0;z-index:9999;
     background:rgba(0,0,0,.55);backdrop-filter:blur(3px);
     align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:20px;padding:28px 28px 24px;
                width:min(440px,92vw);box-shadow:0 20px 60px rgba(0,0,0,.2);
                animation:slideUp .25s ease">
        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:36px;height:36px;border-radius:10px;background:#FEF3C7;
                            display:flex;align-items:center;justify-content:center">
                    <i class="fa-solid fa-lock" style="color:#D97706;font-size:14px"></i>
                </div>
                <div>
                    <div style="font-size:15px;font-weight:800;color:#0F172A">Ubah Sandi</div>
                    <div style="font-size:11px;color:#94A3B8">Pastikan sandi baru minimal 8 karakter</div>
                </div>
            </div>
            <button onclick="closePasswordModal()"
                style="background:#F1F5F9;border:none;border-radius:8px;width:30px;height:30px;
                       cursor:pointer;font-size:16px;color:#64748B;display:flex;align-items:center;justify-content:center">
                ×
            </button>
        </div>

        @if($errors->has('current_password'))
        <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;
                    padding:9px 12px;font-size:12px;color:#991B1B;margin-bottom:14px;
                    display:flex;align-items:center;gap:7px">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ $errors->first('current_password') }}
        </div>
        @endif
        @if($errors->has('password'))
        <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:9px;
                    padding:9px 12px;font-size:12px;color:#991B1B;margin-bottom:14px">
            {{ $errors->first('password') }}
        </div>
        @endif

        <form method="POST" action="/profile/password">
            @csrf
            <div style="margin-bottom:12px">
                <label class="lbl">Sandi Saat Ini</label>
                <div style="position:relative">
                    <input class="inp" type="password" id="cur_pass" name="current_password"
                           placeholder="Masukkan sandi lama" required style="padding-right:40px">
                    <button type="button" onclick="togglePass('cur_pass',this)"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:#94A3B8;padding:4px">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
            <div style="margin-bottom:12px">
                <label class="lbl">Sandi Baru</label>
                <div style="position:relative">
                    <input class="inp" type="password" id="new_pass" name="password"
                           placeholder="Minimal 8 karakter" required style="padding-right:40px">
                    <button type="button" onclick="togglePass('new_pass',this)"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:#94A3B8;padding:4px">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
            <div style="margin-bottom:20px">
                <label class="lbl">Konfirmasi Sandi Baru</label>
                <div style="position:relative">
                    <input class="inp" type="password" id="conf_pass" name="password_confirmation"
                           placeholder="Ulangi sandi baru" required style="padding-right:40px">
                    <button type="button" onclick="togglePass('conf_pass',this)"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:#94A3B8;padding:4px">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
            <div style="display:flex;gap:10px">
                <button type="button" onclick="closePasswordModal()"
                    style="flex:1;background:#F1F5F9;border:none;border-radius:10px;
                           padding:11px;font-size:13px;font-weight:700;cursor:pointer;
                           font-family:inherit;color:#334155">
                    Batal
                </button>
                <button type="submit"
                    style="flex:2;background:#0F2744;border:none;border-radius:10px;
                           padding:11px;font-size:13px;font-weight:700;cursor:pointer;
                           font-family:inherit;color:#fff;display:flex;align-items:center;
                           justify-content:center;gap:7px">
                    <i class="fa-solid fa-key"></i> Simpan Sandi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px) scale(.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
</style>

<script>
function openPasswordModal() {
    var m = document.getElementById('passwordModal');
    m.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closePasswordModal() {
    document.getElementById('passwordModal').style.display = 'none';
    document.body.style.overflow = '';
}
function togglePass(id, btn) {
    var inp = document.getElementById(id);
    var icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'fa-regular fa-eye';
    }
}
// Buka otomatis jika ada error dari form
@if($errors->hasAny(['current_password','password']))
document.addEventListener('DOMContentLoaded', function(){ openPasswordModal(); });
@endif
// Tutup modal klik background
document.getElementById('passwordModal').addEventListener('click', function(e){
    if (e.target === this) closePasswordModal();
});
</script>
@endsection