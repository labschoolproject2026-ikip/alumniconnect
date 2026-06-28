@extends('layouts.app')
@section('page-title','Manajemen User')
@section('content')

{{-- Header + Tombol Tambah --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px">
    <div style="font-size:13px;color:#64748B">Kelola semua akun pengguna sistem.</div>
    <button onclick="document.getElementById('modalTambahUser').style.display='flex'"
        class="btn-primary" style="padding:9px 18px;font-size:12px">
        <i class="fa-solid fa-user-plus"></i> Tambah User
    </button>
</div>

{{-- Search & Filter --}}
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
    <input class="inp" style="flex:1;min-width:180px" name="q" value="{{ request('q') }}" placeholder="Cari nama / email...">
    <select class="inp" style="width:130px" name="role" onchange="this.form.submit()">
        <option value="">Semua Role</option>
        <option value="student" {{ request('role')==='student'?'selected':'' }}>Student</option>
        <option value="teacher" {{ request('role')==='teacher'?'selected':'' }}>Teacher</option>
        <option value="admin"   {{ request('role')==='admin'  ?'selected':'' }}>Admin</option>
    </select>
    <button type="submit" class="btn-primary" style="padding:9px 16px;font-size:12px">Cari</button>
</form>

{{-- BULK DELETE BAR --}}
<div id="bulkBar" style="display:none;margin-bottom:12px;padding:10px 14px;
     background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;
     align-items:center;gap:10px;flex-wrap:wrap">
    <span id="bulkCount" style="font-size:12px;font-weight:700;color:#991B1B"></span>
    <button type="button" onclick="submitBulkDelete()"
        style="background:#DC2626;border:none;border-radius:8px;padding:7px 14px;
               font-size:12px;font-weight:700;color:#fff;cursor:pointer">
        <i class="fa-solid fa-trash"></i> Hapus Terpilih
    </button>
    <button type="button" onclick="clearSelection()"
        style="background:#F1F5F9;border:none;border-radius:8px;padding:7px 14px;
               font-size:12px;font-weight:600;color:#334155;cursor:pointer">
        Batal
    </button>
</div>

{{-- Form bulk delete (di luar tabel, tidak nested) --}}
<form id="bulkForm" method="POST" action="/admin/users/bulk-action" style="display:none">
    @csrf
    <input type="hidden" name="action" value="delete">
    <div id="bulkHiddenIds"></div>
</form>

{{-- Form hapus satu user (di luar tabel, di-trigger JS) --}}
<form id="singleDeleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

{{-- Tabel --}}
<div class="card" style="padding:0;overflow:hidden;overflow-x:auto;-webkit-overflow-scrolling:touch">
    <table style="width:100%;border-collapse:collapse;font-size:12px">
        <thead>
            <tr style="background:#FAFBFC">
                <th style="padding:9px 13px;border-bottom:1px solid #E2E8F0;width:36px">
                    <input type="checkbox" id="checkAll" onchange="toggleAll(this)"
                           style="width:15px;height:15px;cursor:pointer;accent-color:#DC2626">
                </th>
                <th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Nama</th>
                <th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Email</th>
                <th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Role</th>
                <th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr style="border-bottom:1px solid #F8FAFC">
                <td style="padding:9px 13px">
                    @if($u->id !== auth()->id())
                    <input type="checkbox" value="{{ $u->id }}"
                           class="row-check" onchange="updateBulkBar()"
                           style="width:15px;height:15px;cursor:pointer;accent-color:#DC2626">
                    @endif
                </td>
                <td style="padding:9px 13px">
                    <div style="display:flex;align-items:center;gap:7px;flex-wrap:wrap">
                        <span style="font-weight:600;color:#0F172A">{{ $u->name }}</span>
                        @if($u->role === 'student')
                            @if($u->email_verified_at)
                                <span style="display:inline-flex;align-items:center;gap:3px;
                                             font-size:10px;font-weight:600;color:#065F46;
                                             background:#D1FAE5;border-radius:5px;
                                             padding:2px 7px;border:1px solid #A7F3D0">
                                    <svg width="9" height="9" viewBox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="4.5" fill="#059669"/><path d="M3 5.2l1.4 1.4 2.6-2.8" stroke="#fff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    Terverifikasi
                                </span>
                            @else
                                <span style="display:inline-flex;align-items:center;gap:3px;
                                             font-size:10px;font-weight:600;color:#92400E;
                                             background:#FEF3C7;border-radius:5px;
                                             padding:2px 7px;border:1px solid #FDE68A">
                                    <svg width="9" height="9" viewBox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="4.5" fill="#F59E0B"/><path d="M5 3v2.5" stroke="#fff" stroke-width="1.3" stroke-linecap="round"/><circle cx="5" cy="7" r=".6" fill="#fff"/></svg>
                                    Belum Verifikasi
                                </span>
                            @endif
                        @endif
                    </div>
                </td>
                <td style="padding:9px 13px;color:#94A3B8">{{ $u->email }}</td>
                <td style="padding:9px 13px">
                    <span class="bdg {{ $u->role==='admin'?'bdg-r':($u->role==='teacher'?'bdg-g':'bdg-b') }}">
                        {{ $u->role }}
                    </span>
                </td>
                <td style="padding:9px 13px">
                    @if($u->id !== auth()->id())
                    <button type="button"
                        onclick="confirmDelete({{ $u->id }}, '{{ addslashes($u->name) }}')"
                        style="background:#FEE2E2;border:none;border-radius:6px;
                               padding:4px 9px;font-size:10px;font-weight:700;
                               color:#991B1B;cursor:pointer">
                        Hapus
                    </button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:24px;text-align:center;color:#94A3B8;font-size:12px">
                    Tidak ada user.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:14px">{{ $users->links() }}</div>

{{-- ═══ MODAL TAMBAH USER ═══ --}}
<div id="modalTambahUser"
     style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);
            backdrop-filter:blur(3px);align-items:center;justify-content:center;padding:16px">
    <div style="background:#fff;border-radius:20px;width:min(500px,100%);
                max-height:90vh;overflow-y:auto;box-shadow:0 24px 64px rgba(0,0,0,.25);
                animation:slideUp .25s ease">

        <div style="padding:20px 24px 0;display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:38px;height:38px;border-radius:10px;background:#EFF6FF;
                            display:flex;align-items:center;justify-content:center">
                    <i class="fa-solid fa-user-plus" style="color:#2563EB;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:15px;font-weight:800;color:#0F172A">Tambah User Baru</div>
                    <div style="font-size:11px;color:#94A3B8">Isi data lengkap pengguna</div>
                </div>
            </div>
            <button onclick="document.getElementById('modalTambahUser').style.display='none'"
                style="background:#F1F5F9;border:none;border-radius:8px;width:32px;height:32px;
                       cursor:pointer;font-size:18px;color:#64748B;display:flex;align-items:center;justify-content:center">
                ×
            </button>
        </div>

        <form method="POST" action="/admin/users" style="padding:0 24px 24px">
            @csrf

            @if($errors->any())
            <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:10px;
                        padding:10px 14px;margin-bottom:14px">
                <div style="font-size:12px;font-weight:700;color:#991B1B;display:flex;align-items:center;gap:6px;margin-bottom:4px">
                    <i class="fa-solid fa-triangle-exclamation"></i> Gagal menyimpan user
                </div>
                <ul style="margin:0;padding-left:18px;font-size:11px;color:#991B1B;font-weight:600">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div style="margin-bottom:14px">
                <label class="lbl">Role *</label>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:6px" class="role-grid">
                    @foreach([['teacher','Guru','fa-chalkboard-user','#8B5CF6'],['admin','Admin','fa-shield-halved','#EF4444'],['student','Siswa','fa-user-graduate','#2563EB']] as [$val,$lbl,$ico,$clr])
                    <label style="cursor:pointer">
                        <input type="radio" name="role" value="{{ $val }}" style="display:none"
                               onchange="toggleRoleFields(this.value)" {{ old('role','teacher')===$val?'checked':'' }}>
                        <div class="role-card" data-role="{{ $val }}"
                             style="border:2px solid {{ old('role','teacher')===$val?$clr:'#E2E8F0' }};
                                    background:{{ old('role','teacher')===$val?'#F5F3FF':'#fff' }};
                                    border-radius:10px;padding:10px;text-align:center;transition:all .15s">
                            <i class="fa-solid {{ $ico }}" style="font-size:18px;color:{{ $clr }};margin-bottom:4px;display:block"></i>
                            <div style="font-size:11px;font-weight:700;color:#334155">{{ $lbl }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div style="margin-bottom:12px">
                <label class="lbl">Nama Lengkap *</label>
                <input class="inp" type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai data" required style="margin-top:4px">
            </div>
            <div style="margin-bottom:12px">
                <label class="lbl">Email *</label>
                <input class="inp" type="email" name="email" value="{{ old('email') }}" placeholder="email@labschool.sch.id" required style="margin-top:4px">
            </div>
            <div style="margin-bottom:14px">
                <label class="lbl">Password *</label>
                <div style="position:relative;margin-top:4px">
                    <input class="inp" type="password" id="newUserPass" name="password"
                           placeholder="Minimal 6 karakter" required style="padding-right:40px">
                    <button type="button" onclick="togglePass()"
                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:#94A3B8;font-size:13px;padding:4px">
                        <i id="passIcon" class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <div style="font-size:10px;color:#94A3B8;margin-top:4px">
                    <i class="fa-solid fa-circle-info"></i> Password ini yang digunakan untuk login pertama kali.
                </div>
            </div>

            <div id="studentFields" style="display:none">
                <div style="height:1px;background:#E2E8F0;margin-bottom:14px"></div>
                <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px">Data Siswa</div>
                <div style="margin-bottom:10px">
                    <label class="lbl">Angkatan</label>
                    <select class="inp" id="sel_angkatan" style="margin-top:4px" onchange="filterKelas()">
                        <option value="">— Pilih Angkatan —</option>
                        @foreach(\App\Models\Angkatan::orderBy('tahun','desc')->get() as $ang)
                        <option value="{{ $ang->id }}">{{ $ang->tahun }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:10px">
                    <label class="lbl">Jurusan</label>
                    <select class="inp" id="sel_jurusan" style="margin-top:4px" onchange="filterKelas()" disabled>
                        <option value="">— Pilih Jurusan —</option>
                        @foreach(\App\Models\Jurusan::all() as $jur)
                        <option value="{{ $jur->id }}">{{ $jur->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:12px">
                    <label class="lbl">Kelas</label>
                    <select class="inp" id="sel_kelas" name="class_id" style="margin-top:4px" disabled>
                        <option value="">— Pilih Kelas —</option>
                        @foreach(\App\Models\Classes::with('jurusan','angkatan')->get() as $cls)
                        <option value="{{ $cls->id }}" data-angkatan="{{ $cls->angkatan_id }}" data-jurusan="{{ $cls->jurusan_id }}">
                            {{ $cls->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:6px">
                <button type="button"
                    onclick="document.getElementById('modalTambahUser').style.display='none'"
                    style="flex:1;background:#F1F5F9;border:none;border-radius:10px;padding:11px;
                           font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;color:#334155">
                    Batal
                </button>
                <button type="submit"
                    style="flex:2;background:#0F2744;border:none;border-radius:10px;padding:11px;
                           font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;color:#fff;
                           display:flex;align-items:center;justify-content:center;gap:7px">
                    <i class="fa-solid fa-user-plus"></i> Simpan User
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
@media (max-width:768px) { .role-grid { grid-template-columns:1fr 1fr !important; } }
@media (max-width:480px) { .role-grid { grid-template-columns:1fr !important; } }
</style>

<script>
// ── Hapus satu user ────────────────────────────────────────
function confirmDelete(id, name) {
    showConfirm({
        type: 'danger',
        title: 'Hapus User',
        message: 'Akun <strong>' + name + '</strong> akan dihapus permanen dan tidak dapat dipulihkan.',
        confirmText: 'Ya, Hapus',
        callback: function() {
            var f = document.getElementById('singleDeleteForm');
            f.action = '/admin/users/' + id;
            f.submit();
        }
    });
}

// ── Bulk delete ────────────────────────────────────────────
function toggleAll(cb) {
    document.querySelectorAll('.row-check').forEach(c => c.checked = cb.checked);
    updateBulkBar();
}
function updateBulkBar() {
    var checked  = document.querySelectorAll('.row-check:checked');
    var bar      = document.getElementById('bulkBar');
    var count    = document.getElementById('bulkCount');
    var checkAll = document.getElementById('checkAll');
    var all      = document.querySelectorAll('.row-check');

    bar.style.display  = checked.length > 0 ? 'flex' : 'none';
    count.textContent  = checked.length + ' user dipilih';
    checkAll.indeterminate = checked.length > 0 && checked.length < all.length;
    checkAll.checked       = all.length > 0 && checked.length === all.length;
}
function clearSelection() {
    document.querySelectorAll('.row-check').forEach(c => c.checked = false);
    document.getElementById('checkAll').checked = false;
    document.getElementById('checkAll').indeterminate = false;
    document.getElementById('bulkBar').style.display = 'none';
}
function submitBulkDelete() {
    var checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) return;
    showConfirm({
        type: 'danger',
        title: 'Hapus ' + checked.length + ' User',
        message: checked.length + ' akun akan dihapus permanen dan tidak dapat dipulihkan.',
        confirmText: 'Ya, Hapus Semua',
        callback: function() {
            // Isi hidden input ID ke bulkForm
            var container = document.getElementById('bulkHiddenIds');
            container.innerHTML = '';
            checked.forEach(function(cb) {
                var inp = document.createElement('input');
                inp.type  = 'hidden';
                inp.name  = 'user_ids[]';
                inp.value = cb.value;
                container.appendChild(inp);
            });
            document.getElementById('bulkForm').submit();
        }
    });
}

// ── Modal tambah user ──────────────────────────────────────
function filterKelas() {
    var angkatan = document.getElementById('sel_angkatan').value;
    var jurusan  = document.getElementById('sel_jurusan');
    var kelas    = document.getElementById('sel_kelas');
    var opts     = kelas.querySelectorAll('option[data-angkatan]');
    jurusan.disabled = !angkatan;
    if (!angkatan) {
        jurusan.value = ''; kelas.disabled = true; kelas.value = '';
        opts.forEach(o => o.style.display = 'none'); return;
    }
    var jur = jurusan.value;
    opts.forEach(function(o) {
        var match = o.dataset.angkatan === angkatan && (!jur || o.dataset.jurusan === jur);
        o.style.display = match ? '' : 'none';
    });
    kelas.disabled = !jur;
    if (!jur) kelas.value = '';
    var sel = kelas.options[kelas.selectedIndex];
    if (sel && sel.dataset && sel.style.display === 'none') kelas.value = '';
}
function toggleRoleFields(role) {
    document.getElementById('studentFields').style.display = role === 'student' ? 'block' : 'none';
    document.querySelectorAll('.role-card').forEach(function(card) {
        var colors = { teacher:'#8B5CF6', admin:'#EF4444', student:'#2563EB' };
        var bgs    = { teacher:'#F5F3FF', admin:'#FEF2F2', student:'#EFF6FF' };
        var r = card.dataset.role;
        card.style.borderColor = r === role ? colors[r] : '#E2E8F0';
        card.style.background  = r === role ? bgs[r]    : '#fff';
    });
}
function togglePass() {
    var inp  = document.getElementById('newUserPass');
    var icon = document.getElementById('passIcon');
    inp.type      = inp.type === 'password' ? 'text' : 'password';
    icon.className = inp.type === 'text' ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
}
document.getElementById('modalTambahUser').addEventListener('click', function(e) {
    if (e.target !== this) return;
    this.style.display = 'none';
    ['sel_angkatan','sel_jurusan','sel_kelas'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) { el.value = ''; el.disabled = id !== 'sel_angkatan'; }
    });
});

@if($errors->any() || session('open_modal') === 'tambah')
// Buka kembali modal Tambah User saat validasi gagal, lalu sinkronkan tampilan role
(function () {
    var m = document.getElementById('modalTambahUser');
    if (!m) return;
    m.style.display = 'flex';
    var checked = document.querySelector('input[name="role"]:checked');
    if (checked) toggleRoleFields(checked.value);
})();
@endif
</script>
@endsection
