@extends('layouts.app')
@section('page-title','Career Profile')
@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px">
    {{-- PENGALAMAN KERJA --}}
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div style="font-size:13px;font-weight:800">Pengalaman Kerja</div>
        </div>
        @forelse($experiences as $exp)
        <div class="card" style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                <div>
                    <div style="font-weight:700;font-size:13px">{{ $exp->title }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $exp->company }} · {{ $exp->type }}</div>
                    <div style="font-size:11px;color:#94A3B8">{{ $exp->start_date?->format('M Y') }} – {{ $exp->is_current ? 'Sekarang' : $exp->end_date?->format('M Y') }}</div>
                </div>
                @if($exp->is_current)<span class="bdg bdg-g">Aktif</span>@endif
            </div>
            @if($exp->description)<div style="font-size:12px;color:#334155;margin-bottom:6px">{{ $exp->description }}</div>@endif
            @if($exp->portfolio_url)<a href="{{ $exp->portfolio_url }}" target="_blank" style="font-size:11px;color:#2563EB;font-weight:600">Lihat portofolio →</a>@endif
            <form method="POST" action="/alumni/experience/{{ $exp->id }}" style="margin-top:8px;border-top:1px solid #F1F5F9;padding-top:8px">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;font-size:11px;color:#94A3B8;cursor:pointer;font-family:var(--ff)" onclick="event.preventDefault();var f=this.closest('form');showConfirm({type:'danger',title:'Hapus Pengalaman Kerja',message:'Data pengalaman kerja ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF"><div style="font-size:12px;color:#94A3B8">Belum ada pengalaman. Tambah di bawah.</div></div>
        @endforelse
        <div class="card" style="margin-top:10px">
            <div style="font-size:13px;font-weight:800;margin-bottom:12px">+ Tambah Pengalaman</div>
            <form method="POST" action="/alumni/experience">
                @csrf
                <div style="margin-bottom:10px"><label class="lbl">Jabatan / Posisi</label><input class="inp" name="title" required placeholder="Contoh: UI/UX Designer"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                    <div><label class="lbl">Perusahaan</label><input class="inp" name="company" placeholder="Nama perusahaan"></div>
                    <div><label class="lbl">Tipe</label><select class="inp" name="type" required><option value="kerja">Kerja</option><option value="usaha">Usaha</option><option value="freelance">Freelance</option><option value="project">Project</option></select></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                    <div><label class="lbl">Mulai</label><input class="inp" type="date" name="start_date"></div>
                    <div><label class="lbl">Selesai</label><input class="inp" type="date" name="end_date"></div>
                </div>
                <div style="margin-bottom:10px"><label style="display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer"><input type="checkbox" name="is_current" value="1"> Masih berjalan</label></div>
                <div style="margin-bottom:10px"><label class="lbl">Link Portofolio</label><input class="inp" name="portfolio_url" placeholder="https://..."></div>
                <div style="margin-bottom:12px"><label class="lbl">Deskripsi</label><textarea class="inp" name="description" rows="2" style="resize:none"></textarea></div>
                <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
            </form>
        </div>
    </div>
    {{-- PENDIDIKAN --}}
    <div>
        <div style="font-size:13px;font-weight:800;margin-bottom:12px">Pendidikan Lanjut</div>
        @forelse($educations as $edu)
        <div class="card" style="margin-bottom:10px">
            <div style="font-weight:700;font-size:13px">{{ $edu->major ?? $edu->degree }}</div>
            <div style="font-size:11px;color:#94A3B8">{{ $edu->institution }}</div>
            @if($edu->major && $edu->degree)<div style="font-size:11px;color:#94A3B8">{{ $edu->degree }}</div>@endif
            <div style="font-size:11px;color:#94A3B8">{{ $edu->start_year }} – {{ $edu->is_current ? 'Sekarang' : $edu->end_year }}</div>
            @if($edu->is_current)<span class="bdg bdg-b" style="margin-top:6px">Berjalan</span>@endif
            <form method="POST" action="/alumni/education/{{ $edu->id }}" style="margin-top:8px;border-top:1px solid #F1F5F9;padding-top:8px">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;font-size:11px;color:#94A3B8;cursor:pointer;font-family:var(--ff)" onclick="event.preventDefault();var f=this.closest('form');showConfirm({type:'danger',title:'Hapus Riwayat Pendidikan',message:'Data riwayat pendidikan ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF;margin-bottom:10px"><div style="font-size:12px;color:#94A3B8">Belum ada data pendidikan.</div></div>
        @endforelse
        <div class="card" style="margin-top:0">
            <div style="font-size:13px;font-weight:800;margin-bottom:12px">+ Tambah Pendidikan</div>
            <form method="POST" action="/alumni/education">
                @csrf
                <div style="margin-bottom:10px"><label class="lbl">Nama Kampus/Institusi</label><input class="inp" name="institution" required placeholder="Universitas Negeri Surabaya"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                    <div><label class="lbl">Program Studi</label><input class="inp" name="major" placeholder="Desain Komunikasi Visual"></div>
                    <div><label class="lbl">Jenjang</label><select class="inp" name="degree"><option>D3</option><option>S1</option><option>S2</option><option>S3</option></select></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                    <div><label class="lbl">Tahun Masuk</label><input class="inp" type="number" name="start_year" placeholder="{{ date('Y') }}"></div>
                    <div><label class="lbl">Tahun Lulus</label><input class="inp" type="number" name="end_year" placeholder="{{ date('Y')+4 }}"></div>
                </div>
                <div style="margin-bottom:12px"><label style="display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer"><input type="checkbox" name="is_current" value="1"> Masih berjalan</label></div>
                <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
