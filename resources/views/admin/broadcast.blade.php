@extends('layouts.app')
@section('page-title','Broadcast Email')
@section('content')

<style>
@media (max-width: 767px) { .bc-grid, .bc-outer { grid-template-columns: 1fr !important; } }
</style>

<div style="margin-bottom:16px">
    <div style="font-size:16px;font-weight:800;color:#0F172A">Broadcast Email ke Alumni</div>
    <div style="font-size:12px;color:#94A3B8">Kirim pesan ke alumni — terutama yang belum aktif — melalui email. Pilih filter untuk membatasi penerima.</div>
</div>

<div class="bc-outer" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px">

    {{-- KOMPOSISI --}}
    <div>
        <div class="card">
            <form method="POST" action="/admin/broadcast" id="bcForm">
                @csrf

                <div style="font-size:13px;font-weight:800;margin-bottom:12px">Tulis Pesan</div>

                <div style="margin-bottom:10px">
                    <label class="lbl">Judul / Subjek Email</label>
                    <input class="inp" name="subject" required maxlength="150" value="{{ old('subject') }}" placeholder="Contoh: Mohon Lengkapi Data Alumni Anda">
                </div>
                <div style="margin-bottom:14px">
                    <label class="lbl">Isi Pesan</label>
                    <textarea class="inp" name="message" rows="6" required maxlength="5000" style="resize:vertical;font-size:13px" placeholder="Tulis pesanmu di sini. Gunakan baris baru untuk paragraf.">{{ old('message') }}</textarea>
                </div>

                <div style="font-size:13px;font-weight:800;margin:6px 0 12px">Filter Penerima</div>
                <div class="bc-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                    <div>
                        <label class="lbl">Jurusan</label>
                        <select class="inp" name="jurusan_id" onchange="refreshCount()">
                            <option value="">Semua Jurusan</option>
                            @foreach($jurusan as $j)<option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id?'selected':'' }}>{{ $j->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Angkatan</label>
                        <select class="inp" name="angkatan_id" onchange="refreshCount()">
                            <option value="">Semua Angkatan</option>
                            @foreach($angkatan as $a)<option value="{{ $a->id }}" {{ old('angkatan_id')==$a->id?'selected':'' }}>{{ $a->tahun }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div style="margin-bottom:14px">
                    <label class="lbl">Status Keaktifan</label>
                    <select class="inp" name="status" onchange="refreshCount()">
                        <option value="semua">Semua alumni</option>
                        <option value="belum_kuesioner" {{ old('status')=='belum_kuesioner'?'selected':'' }}>Belum mengisi kuesioner</option>
                        <option value="profil_belum" {{ old('status')=='profil_belum'?'selected':'' }}>Profil belum lengkap</option>
                    </select>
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
function refreshCount() {
    var f = document.getElementById('bcForm');
    var p = new URLSearchParams({
        jurusan_id:  f.jurusan_id.value || '',
        angkatan_id: f.angkatan_id.value || '',
        status:      f.status.value || 'semua'
    });
    var el = document.getElementById('bcCount');
    el.textContent = '…';
    fetch('/admin/broadcast/count?' + p.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r){ return r.ok ? r.json() : null; })
        .then(function(d){ el.textContent = d ? (d.count + ' alumni') : '—'; })
        .catch(function(){ el.textContent = '—'; });
}
function confirmSend() {
    var f = document.getElementById('bcForm');
    if (!f.subject.value.trim() || !f.message.value.trim()) {
        showConfirm({ type:'info', title:'Lengkapi pesan', message:'Judul dan isi pesan wajib diisi dulu.', confirmText:'OK' });
        return;
    }
    var n = document.getElementById('bcCount').textContent;
    showConfirm({
        type:'warning',
        title:'Kirim Broadcast?',
        message:'Email akan dikirim ke ' + n + ' sesuai filter. Lanjutkan?',
        confirmText:'Ya, Kirim',
        callback:function(){ f.submit(); }
    });
}
refreshCount();
</script>
@endsection
