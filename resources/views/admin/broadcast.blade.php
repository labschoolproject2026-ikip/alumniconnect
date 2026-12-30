@extends('layouts.app')
@section('page-title','Broadcast Email')
@section('content')

<style>
@media (max-width: 767px) {
    .bc-outer { display: flex !important; flex-direction: column !important; gap: 14px !important; max-width: 100% !important; width: 100% !important; overflow-x: hidden !important; }
    .bc-outer > div { min-width: 0 !important; max-width: 100% !important; width: 100% !important; }
    .bc-grid { display: grid !important; grid-template-columns: 1fr !important; gap: 8px !important; }
    .card { max-width: 100% !important; width: 100% !important; box-sizing: border-box !important; overflow-x: hidden !important; }
    #bcResults { max-height: 45vh; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; overflow-x: hidden !important; }
    .bc-pick { gap: 8px; padding: 7px 8px; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; }
    .bc-pick-main { min-width: 0 !important; flex: 1 1 0 !important; overflow: hidden !important; }
    .bc-tag { max-width: 35% !important; }
}
.bc-mode-btn { flex:1; min-width:0; padding:9px 12px; border-radius:10px; border:1.5px solid #E2E8F0; background:#fff; cursor:pointer; font-family:inherit; font-size:12px; font-weight:700; color:#64748B; display:inline-flex; align-items:center; justify-content:center; gap:6px; transition:all .15s; }
.bc-mode-btn.on { border-color:#0F2744; background:#0F2744; color:#fff; }
.bc-mode-btn i { flex-shrink:0; }

/* Baris hasil pencarian: 3 kolom (checkbox, nama+email, label) yang tidak boleh melebar */
.bc-pick { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:8px; cursor:pointer; border:1px solid transparent; min-width:0; overflow:hidden; }
.bc-pick:hover { background:#F8FAFC; }
.bc-pick.sel { background:#EFF6FF; border-color:#BFDBFE; }
.bc-pick input { width:15px; height:15px; flex-shrink:0; cursor:pointer; margin:0; }
.bc-pick-main { flex:1 1 auto; min-width:0; }
.bc-pick-name { display:block; font-size:12px; font-weight:700; color:#0F172A; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.bc-pick-mail { display:block; font-size:11px; color:#94A3B8; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.bc-tag { font-size:10px; font-weight:700; color:#64748B; background:#F1F5F9; border-radius:5px; padding:2px 6px; white-space:nowrap; flex:0 1 auto; min-width:0; max-width:45%; overflow:hidden; text-overflow:ellipsis; }

/* Chip penerima terpilih: nama panjang dipangkas, tidak memaksa card melebar */
.bc-chip { display:inline-flex; align-items:center; gap:6px; max-width:100%; min-width:0; background:#EFF6FF; border:1px solid #BFDBFE; color:#1D4ED8; font-size:11px; font-weight:700; border-radius:999px; padding:3px 6px 3px 10px; }
.bc-chip-name { min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.bc-chip button { background:none; border:none; color:#1D4ED8; cursor:pointer; font-size:12px; line-height:1; padding:2px; flex-shrink:0; }
</style>

<div style="margin-bottom:16px">
    <div style="font-size:16px;font-weight:800;color:#0F172A">Broadcast Email</div>
    <div style="font-size:12px;color:#94A3B8">Kirim pesan ke alumni, siswa aktif, guru, atau admin melalui email dan notifikasi di website.</div>
</div>

<div class="bc-outer" style="display:grid;gap:14px;max-width:100%;overflow-x:hidden">

    {{-- KOMPOSISI --}}
    <div>
        <div class="card">
            <form method="POST" action="/admin/broadcast" id="bcForm">
                @csrf
                <input type="hidden" name="mode" id="bcMode" value="{{ old('mode','filter') }}">

                <div style="font-size:13px;font-weight:800;margin-bottom:12px">Tulis Pesan</div>

                <div style="margin-bottom:10px">
                    <label class="lbl">Judul / Subjek Email</label>
                    <input class="inp" name="subject" required maxlength="150" value="{{ old('subject') }}" placeholder="Contoh: Mohon Lengkapi Data Alumni Anda">
                </div>
                <div style="margin-bottom:14px">
                    <label class="lbl">Isi Pesan</label>
                    <textarea class="inp" name="message" rows="6" required maxlength="5000" style="resize:vertical;font-size:13px" placeholder="Tulis pesanmu di sini. Gunakan baris baru untuk paragraf.">{{ old('message') }}</textarea>
                </div>

                <div style="font-size:13px;font-weight:800;margin:6px 0 12px">Penerima</div>

                {{-- JENIS PENERIMA (berlaku untuk kedua mode) --}}
                <div style="margin-bottom:10px">
                    <label class="lbl">Jenis Penerima</label>
                    <select class="inp" name="role_type" id="bcRoleType" onchange="onRoleTypeChange()">
                        @foreach($tipe as $key => $label)
                            <option value="{{ $key }}" {{ old('role_type','alumni')==$key?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- MODE --}}
                <div style="display:flex;gap:8px;margin-bottom:12px">
                    <button type="button" class="bc-mode-btn" id="bcModeFilter" onclick="setMode('filter')">
                        <i class="fa-solid fa-filter"></i> <span>Filter Massal</span>
                    </button>
                    <button type="button" class="bc-mode-btn" id="bcModeManual" onclick="setMode('manual')">
                        <i class="fa-solid fa-list-check"></i> <span>Pilih Manual</span>
                    </button>
                </div>

                {{-- PANEL FILTER MASSAL --}}
                <div id="bcPanelFilter">
                    <div class="bc-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                        <div>
                            <label class="lbl">Jurusan</label>
                            <select class="inp" name="jurusan_id" id="bcJurusan" onchange="refreshCount()">
                                <option value="">Semua Jurusan</option>
                                @foreach($jurusan as $j)<option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Angkatan</label>
                            <select class="inp" name="angkatan_id" id="bcAngkatan" onchange="refreshCount()">
                                <option value="">Semua Angkatan</option>
                                @foreach($angkatan as $a)<option value="{{ $a->id }}" {{ old('angkatan_id')==$a->id?'selected':'' }}>{{ $a->tahun }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:10px">
                        <label class="lbl">Status Keaktifan</label>
                        <select class="inp" name="status" id="bcStatus" onchange="updateKuesionerField(); refreshCount()">
                            <option value="semua">Semua</option>
                            <option value="belum_kuesioner" {{ old('status')=='belum_kuesioner'?'selected':'' }}>Belum mengisi kuesioner</option>
                            <option value="profil_belum" {{ old('status')=='profil_belum'?'selected':'' }}>Profil belum lengkap</option>
                        </select>
                        <div id="bcStatusNote" style="display:none;font-size:11px;color:#94A3B8;margin-top:4px;font-style:italic">
                            Status keaktifan hanya berlaku untuk alumni dan siswa aktif.
                        </div>
                    </div>
                    <div id="bcKuesionerWrap" style="display:none;margin-bottom:10px">
                        <label class="lbl">Kuesioner</label>
                        <select class="inp" name="questionnaire_id" id="bcKuesioner" onchange="refreshCount()" disabled>
                            <option value="">-- Pilih kuesioner --</option>
                            @foreach($kuesioner as $k)<option value="{{ $k->id }}" {{ old('questionnaire_id')==$k->id?'selected':'' }}>{{ $k->title }}</option>@endforeach
                        </select>
                        @error('questionnaire_id')<div style="font-size:11px;color:#EF4444;margin-top:4px">{{ $message }}</div>@enderror
                        @if($kuesioner->isEmpty())<div style="font-size:11px;color:#EF4444;margin-top:4px">Belum ada kuesioner aktif.</div>@endif
                    </div>
                    <div style="font-size:11px;color:#94A3B8;margin-bottom:14px;font-style:italic" id="bcFilterNote"></div>
                </div>

                {{-- PANEL PILIH MANUAL --}}
                <div id="bcPanelManual" style="display:none;margin-bottom:14px">
                    <div style="position:relative;margin-bottom:8px">
                        <input class="inp" id="bcSearch" autocomplete="off" placeholder="Cari nama atau email…" oninput="debouncedSearch()" style="padding-left:34px">
                        <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:12px"></i>
                    </div>

                    <div id="bcResults" style="max-height:230px;overflow-y:auto;overflow-x:hidden;border:1px solid #E2E8F0;border-radius:10px;padding:4px">
                        <div style="padding:16px;text-align:center;font-size:12px;color:#94A3B8">Ketik untuk mencari penerima…</div>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px">
                        <span style="font-size:11px;color:#64748B;font-weight:700">Terpilih: <span id="bcPickCount">0</span> orang</span>
                        <button type="button" onclick="clearPicks()" style="background:none;border:none;font-size:11px;color:#EF4444;cursor:pointer;font-family:var(--ff);font-weight:600;padding:0">Kosongkan</button>
                    </div>
                    <div id="bcChips" style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px"></div>
                    <div id="bcPickInputs"></div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;background:#F1F5F9;border-radius:10px;padding:10px 14px;margin-bottom:14px">
                    <span style="font-size:12px;color:#475569;font-weight:600">Perkiraan penerima</span>
                    <span id="bcCount" style="font-size:14px;font-weight:800;color:#243245">…</span>
                </div>

                <button type="button" class="btn-primary" style="width:100%;padding:11px;font-size:13px" onclick="confirmSend()">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Broadcast
                </button>
            </form>
        </div>
    </div>

    {{-- RIWAYAT --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px">
            <div style="font-size:13px;font-weight:800">Riwayat Broadcast</div>
            @if($broadcasts->count())
            <form method="POST" action="/admin/broadcast-clear" id="clearAllForm" style="margin:0">
                @csrf @method('DELETE')
                <button type="button" style="background:none;border:none;font-size:11px;color:#EF4444;cursor:pointer;font-family:var(--ff);font-weight:600;padding:0"
                    onclick="showConfirm({type:'danger',title:'Hapus Semua Riwayat?',message:'Seluruh riwayat broadcast akan dihapus permanen. Email yang sudah terkirim tidak terpengaruh.',confirmText:'Ya, Hapus Semua',callback:function(){document.getElementById('clearAllForm').submit()}})">Hapus semua</button>
            </form>
            @endif
        </div>
        @forelse($broadcasts as $b)
        <div class="card" style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px">
                <div style="font-weight:700;font-size:13px">{{ $b->subject }}</div>
                <span class="bdg bdg-b" style="flex-shrink:0">{{ $b->sent_count }}/{{ $b->recipients_count }} terkirim</span>
            </div>
            <div style="font-size:11px;color:#94A3B8;margin-top:3px">{{ $b->filter_summary }}</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:2px">{{ optional($b->sender)->name ?? 'Admin' }} · {{ $b->created_at->format('d M Y H:i') }}</div>
            <form method="POST" action="/admin/broadcast/{{ $b->id }}" style="margin-top:8px;border-top:1px solid #F1F5F9;padding-top:8px">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;font-size:11px;color:#94A3B8;cursor:pointer;font-family:var(--ff)"
                    onclick="event.preventDefault();var f=this.closest('form');showConfirm({type:'danger',title:'Hapus Riwayat Ini?',message:'Riwayat broadcast ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF"><div style="font-size:12px;color:#94A3B8">Belum ada broadcast.</div></div>
        @endforelse
    </div>
</div>

<script>
var BC_SEARCH_URL = '{{ route("admin.broadcast.search") }}';
var BC_COUNT_URL  = '{{ route("admin.broadcast.count") }}';

// Peta "terpilih" → {id, name, email, role, student_status}
// Diisi awal dari oldPicked (kalau submit sebelumnya gagal validasi).
var picked = {};
@json($oldPicked).forEach(function (u) { picked[u.id] = u; });

var searchTimer = null;

function form() { return document.getElementById('bcForm'); }
function curMode() { return document.getElementById('bcMode').value; }
function curType() { return document.getElementById('bcRoleType').value; }

// Aturan jenis penerima — sama dengan baseQuery() di controller
function matchesType(u, type) {
    if (type === 'all')     return true;
    if (type === 'teacher') return u.role === 'teacher';
    if (u.role !== 'student') return false;
    return type === 'alumni' ? u.student_status === 'graduated' : u.student_status !== 'graduated';
}

function isStudentScope(type) { return type === 'alumni' || type === 'student'; }

function onRoleTypeChange() {
    // Buang pilihan yang tidak cocok lagi dengan jenis penerima baru
    Object.keys(picked).forEach(function (id) {
        if (!matchesType(picked[id], curType())) delete picked[id];
    });
    updateStatusField();
    renderChips();

    if (curMode() === 'manual') {
        runSearch();   // daftar hasil ikut disaring ulang oleh server
    } else {
        refreshCount();
    }
}

function updateStatusField() {
    var scope = isStudentScope(curType());
    var sel   = document.getElementById('bcStatus');
    sel.disabled = !scope;
    document.getElementById('bcStatusNote').style.display = scope ? 'none' : 'block';
    document.getElementById('bcFilterNote').textContent = scope
        ? ''
        : 'Filter Jurusan/Angkatan hanya berlaku untuk penerima yang punya kelas.';
    updateKuesionerField();
}

function needsKuesioner() {
    return curMode() !== 'manual' && isStudentScope(curType())
        && document.getElementById('bcStatus').value === 'belum_kuesioner';
}

function updateKuesionerField() {
    var show = needsKuesioner();
    document.getElementById('bcKuesionerWrap').style.display = show ? 'block' : 'none';
    document.getElementById('bcKuesioner').disabled = !show;
}

var lastResults = [];

function renderResults(list) {
    lastResults = list || [];
    var box = document.getElementById('bcResults');

    if (!lastResults.length) {
        box.innerHTML = '<div style="padding:16px;text-align:center;font-size:12px;color:#94A3B8">Tidak ada penerima yang cocok.</div>';
        return;
    }

    box.innerHTML = lastResults.map(function (u) {
        var on = !!picked[u.id];
        return '<label class="bc-pick' + (on ? ' sel' : '') + '" data-id="' + u.id + '">'
             + '<input type="checkbox" ' + (on ? 'checked' : '') + ' onchange="togglePick(' + u.id + ')">'
             + '<span class="bc-pick-main">'
             + '<span class="bc-pick-name">' + esc(u.name) + '</span>'
             + '<span class="bc-pick-mail">' + esc(u.email) + '</span>'
             + '</span>'
             + '<span class="bc-tag" title="' + esc(u.label) + '">' + esc(u.label) + '</span>'
             + '</label>';
    }).join('');
}

function togglePick(id) {
    var u = lastResults.filter(function (x) { return x.id === id; })[0];
    if (picked[id]) {
        delete picked[id];
    } else if (u) {
        picked[id] = u;
    }
    renderResults(lastResults);
    renderChips();
    refreshCount();
}

function removePick(id) {
    delete picked[id];
    renderResults(lastResults);
    renderChips();
    refreshCount();
}

function clearPicks() {
    picked = {};
    renderResults(lastResults);
    renderChips();
    refreshCount();
}

function renderChips() {
    var ids    = Object.keys(picked);
    var chips  = document.getElementById('bcChips');
    var inputs = document.getElementById('bcPickInputs');

    document.getElementById('bcPickCount').textContent = ids.length;

    chips.innerHTML = ids.map(function (id) {
        return '<span class="bc-chip"><span class="bc-chip-name" title="' + esc(picked[id].name) + '">' + esc(picked[id].name) + '</span>'
             + '<button type="button" title="Hapus" onclick="removePick(' + id + ')">&times;</button></span>';
    }).join('');

    inputs.innerHTML = ids.map(function (id) {
        return '<input type="hidden" name="user_ids[]" value="' + id + '">';
    }).join('');
}

function debouncedSearch() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(runSearch, 300);
}

function runSearch() {
    var term = document.getElementById('bcSearch').value.trim();
    var p = new URLSearchParams({ q: term, role_type: curType() });

    fetch(BC_SEARCH_URL + '?' + p.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) {
            if (!d) { renderResults([]); return; }
            renderResults(d.data);
        })
        .catch(function () { renderResults([]); });
}

function setMode(mode) {
    document.getElementById('bcMode').value = mode;
    document.getElementById('bcPanelFilter').style.display = mode === 'manual' ? 'none' : 'block';
    document.getElementById('bcPanelManual').style.display = mode === 'manual' ? 'block' : 'none';
    document.getElementById('bcModeFilter').classList.toggle('on', mode !== 'manual');
    document.getElementById('bcModeManual').classList.toggle('on', mode === 'manual');

    renderChips();
    updateKuesionerField();
    if (mode === 'manual' && !lastResults.length) { runSearch(); }
    refreshCount();
}

function refreshCount() {
    var el = document.getElementById('bcCount');
    if (needsKuesioner() && !document.getElementById('bcKuesioner').value) {
        el.textContent = 'Pilih kuesioner';
        return;
    }
    el.textContent = '…';

    var p = new URLSearchParams({
        mode:        curMode(),
        role_type:   curType(),
        jurusan_id:  document.getElementById('bcJurusan').value || '',
        angkatan_id: document.getElementById('bcAngkatan').value || '',
        status:      document.getElementById('bcStatus').disabled ? 'semua' : (document.getElementById('bcStatus').value || 'semua'),
        questionnaire_id: document.getElementById('bcKuesioner').value || ''
    });

    if (curMode() === 'manual') {
        Object.keys(picked).forEach(function (id) { p.append('user_ids[]', id); });
    }

    fetch(BC_COUNT_URL + '?' + p.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) { el.textContent = d ? (d.count + ' penerima') : '—'; })
        .catch(function () { el.textContent = '—'; });
}

function confirmSend() {
    var f = form();
    if (!f.subject.value.trim() || !f.message.value.trim()) {
        showConfirm({ type:'info', title:'Lengkapi pesan', message:'Judul dan isi pesan wajib diisi dulu.', confirmText:'OK' });
        return;
    }
    if (curMode() === 'manual' && !Object.keys(picked).length) {
        showConfirm({ type:'info', title:'Belum ada penerima', message:'Pilih minimal satu penerima dulu, atau ganti ke mode Filter Massal.', confirmText:'OK' });
        return;
    }

    if (needsKuesioner() && !document.getElementById('bcKuesioner').value) {
        showConfirm({ type:'info', title:'Pilih kuesioner', message:'Pilih kuesioner yang belum diisi terlebih dahulu.', confirmText:'OK' });
        return;
    }

    var n = document.getElementById('bcCount').textContent;
    showConfirm({
        type:'warning',
        title:'Kirim Broadcast?',
        message:'Email dan notifikasi akan dikirim ke ' + n + ' (' + document.getElementById('bcRoleType').selectedOptions[0].text + '). Lanjutkan?',
        confirmText:'Ya, Kirim',
        callback:function(){ f.submit(); }
    });
}

function esc(s) {
    return String(s == null ? '' : s)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

// ── Inisialisasi ──
updateStatusField();
setMode(@json(old('mode','filter')));
</script>
@endsection
