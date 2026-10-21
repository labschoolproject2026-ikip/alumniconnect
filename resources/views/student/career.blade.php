@extends('layouts.app')
@section('page-title','Portofolio Alumni')
@section('content')

<style>
@media (max-width: 767px) { .pfg2, .pfg3 { grid-template-columns: 1fr !important; } }
.add-toggle { display:block; width:100%; padding:11px; border:1.5px dashed #CBD5E1; background:#F8FAFF; border-radius:10px; color:#2563EB; font-weight:700; font-size:12px; cursor:pointer; font-family:var(--ff); }
.add-toggle:hover { background:#EFF6FF; border-color:#93C5FD; }
.sec-title { font-size:13px; font-weight:800; margin-bottom:12px; }
</style>

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px">
    <div>
        <div style="font-size:16px;font-weight:800;color:#0F172A">Portofolio Saya</div>
        <div style="font-size:12px;color:#94A3B8">Lengkapi data di bawah, lalu unduh sebagai CV profesional.</div>
    </div>
    <a href="{{ route('alumni.cv') }}?v={{ time() }}" target="_blank" class="btn-primary">
        <i class="fa-solid fa-file-arrow-down"></i> Export CV (PDF)
    </a>
</div>

{{-- RINGKASAN PROFIL --}}
<div class="card" style="margin-bottom:14px">
    <div class="sec-title" style="margin-bottom:4px">Ringkasan Profil <span style="font-weight:500;color:#94A3B8;font-size:11px">(untuk CV)</span></div>
    <div style="font-size:11px;color:#94A3B8;margin-bottom:10px">2–3 kalimat tentang dirimu: lulusan jurusan apa, keahlian utama, dan tujuanmu. Tampil di CV pada bagian "Tentang Saya". Ini bagian pertama yang dibaca perekrut.</div>
    <form method="POST" action="/alumni/summary">
        @csrf
        <label class="lbl">Headline / Profesi <span style="font-weight:500;color:#94A3B8">(tampil di bawah nama di CV)</span></label>
        <input class="inp" name="headline" maxlength="100" value="{{ old('headline', $headline) }}" style="margin-bottom:4px"
            placeholder="Contoh: Graphic Designer & Illustrator / Fresh Graduate DKV">
        <div style="font-size:10px;color:#94A3B8;margin-bottom:12px">Kosongkan untuk memakai jabatan terkini secara otomatis.</div>
        <label class="lbl">Ringkasan</label>
        <textarea class="inp" name="summary" rows="3" maxlength="1000" style="resize:vertical;font-size:13px"
            placeholder="Contoh: Lulusan Desain Komunikasi Visual SMK Labschool UNESA 1 Surabaya dengan minat kuat di desain grafis dan ilustrasi. Terbiasa memakai Adobe Photoshop dan Illustrator, serta pernah meraih juara LKS tingkat provinsi.">{{ old('summary', $summary) }}</textarea>
        <button type="submit" class="btn-primary" style="margin-top:10px;font-size:12px;padding:10px 22px">Simpan Ringkasan</button>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px">
    {{-- PENGALAMAN KERJA --}}
    <div>
        <div class="sec-title">Pengalaman Kerja</div>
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
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF;margin-bottom:10px"><div style="font-size:12px;color:#94A3B8">Belum ada pengalaman.</div></div>
        @endforelse

        <button type="button" class="add-toggle" onclick="togglePanel('formExp',this)">+ Tambah Pengalaman</button>
        <div id="formExp" style="display:{{ $errors->hasAny(['title','type','start_date','end_date']) ? 'block' : 'none' }};margin-top:10px">
            <div class="card">
                <form method="POST" action="/alumni/experience">
                    @csrf
                    <div style="margin-bottom:10px"><label class="lbl">Jabatan / Posisi</label><input class="inp" name="title" required placeholder="Contoh: UI/UX Designer" value="{{ old('title') }}"></div>
                    <div class="pfg2" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                        <div><label class="lbl">Perusahaan</label><input class="inp" name="company" placeholder="Nama perusahaan" value="{{ old('company') }}"></div>
                        <div><label class="lbl">Tipe</label><select class="inp" name="type" required><option value="kerja">Kerja</option><option value="usaha">Usaha</option><option value="freelance">Freelance</option><option value="project">Project</option></select></div>
                    </div>
                    <div class="pfg2" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                        <div><label class="lbl">Mulai</label><input class="inp" type="date" name="start_date" id="expStart" max="{{ date('Y-m-d') }}" value="{{ old('start_date') }}"></div>
                        <div><label class="lbl">Selesai</label><input class="inp" type="date" name="end_date" id="expEnd" max="{{ date('Y-m-d') }}" value="{{ old('end_date') }}"></div>
                    </div>
                    <div style="margin-bottom:10px"><label style="display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer"><input type="checkbox" name="is_current" value="1" id="expCurrent" {{ old('is_current') ? 'checked' : '' }}> Masih berjalan</label></div>
                    <div style="margin-bottom:10px"><label class="lbl">Link Portofolio</label><input class="inp" name="portfolio_url" placeholder="https://..."></div>
                    <div style="margin-bottom:12px"><label class="lbl">Deskripsi</label><textarea class="inp" name="description" rows="2" style="resize:none"></textarea></div>
                    <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- PENDIDIKAN --}}
    <div>
        <div class="sec-title">Pendidikan Lanjut</div>
        @forelse($educations as $edu)
        <div class="card" style="margin-bottom:10px">
            <div style="font-weight:700;font-size:13px">{{ $edu->major ?? $edu->degree }}</div>
            <div style="font-size:11px;color:#94A3B8">{{ $edu->institution }}</div>
            @if($edu->major && $edu->degree)<div style="font-size:11px;color:#94A3B8">{{ $edu->degree }}</div>@endif
            <div style="font-size:11px;color:#94A3B8">{{ $edu->start_year }} – {{ $edu->is_current ? 'Sekarang' : $edu->end_year }}</div>
            @if(!is_null($edu->ipk))<span class="bdg bdg-b" style="margin-top:6px">IPK {{ number_format($edu->ipk, 2) }}</span>@endif
            @if($edu->is_current)<span class="bdg bdg-b" style="margin-top:6px">Berjalan</span>@endif
            <form method="POST" action="/alumni/education/{{ $edu->id }}" style="margin-top:8px;border-top:1px solid #F1F5F9;padding-top:8px">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;font-size:11px;color:#94A3B8;cursor:pointer;font-family:var(--ff)" onclick="event.preventDefault();var f=this.closest('form');showConfirm({type:'danger',title:'Hapus Riwayat Pendidikan',message:'Data riwayat pendidikan ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF;margin-bottom:10px"><div style="font-size:12px;color:#94A3B8">Belum ada data pendidikan.</div></div>
        @endforelse

        <button type="button" class="add-toggle" onclick="togglePanel('formEdu',this)">+ Tambah Pendidikan</button>
        <div id="formEdu" style="display:none;margin-top:10px">
            <div class="card">
                <form method="POST" action="/alumni/education">
                    @csrf
                    <div style="margin-bottom:10px"><label class="lbl">Nama Kampus/Institusi</label><input class="inp" name="institution" required placeholder="Universitas Negeri Surabaya"></div>
                    <div class="pfg2" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                        <div><label class="lbl">Program Studi</label><input class="inp" name="major" placeholder="Desain Komunikasi Visual"></div>
                        <div><label class="lbl">Jenjang</label><select class="inp" name="degree"><option>D3</option><option>S1</option><option>S2</option><option>S3</option></select></div>
                    </div>
                    <div class="pfg3" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:10px">
                        <div><label class="lbl">Tahun Masuk</label><input class="inp" type="number" name="start_year" placeholder="{{ date('Y') }}"></div>
                        <div><label class="lbl">Tahun Lulus</label><input class="inp" type="number" name="end_year" placeholder="{{ date('Y')+4 }}"></div>
                        <div><label class="lbl">IPK</label><input class="inp" type="number" step="0.01" min="0" max="4" name="ipk" placeholder="3.50"></div>
                    </div>
                    <div style="margin-bottom:12px"><label style="display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer"><input type="checkbox" name="is_current" value="1"> Masih berjalan</label></div>
                    <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- KEAHLIAN + PRESTASI --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;margin-top:14px">
    {{-- KEAHLIAN --}}
    <div>
        <div class="sec-title">Keahlian</div>
        @if($skills->count())
        <div class="card" style="margin-bottom:10px">
            @php $grouped = $skills->groupBy(fn($s) => $s->category ?: 'Lainnya'); @endphp
            @foreach($grouped as $cat => $items)
                <div style="font-size:10px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">{{ $cat }}</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px">
                    @foreach($items as $sk)
                    <span style="display:inline-flex;align-items:center;gap:6px;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:20px;padding:4px 10px;font-size:11px;color:#334155">
                        {{ $sk->name }}
                        <form method="POST" action="/alumni/skill/{{ $sk->id }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:#CBD5E1;cursor:pointer;padding:0;font-size:13px;line-height:1" title="Hapus">×</button>
                        </form>
                    </span>
                    @endforeach
                </div>
            @endforeach
        </div>
        @else
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF;margin-bottom:10px"><div style="font-size:12px;color:#94A3B8">Belum ada keahlian.</div></div>
        @endif

        <button type="button" class="add-toggle" onclick="togglePanel('formSkill',this)">+ Tambah Keahlian</button>
        <div id="formSkill" style="display:none;margin-top:10px">
            <div class="card">
                <form method="POST" action="/alumni/skill">
                    @csrf
                    <div style="margin-bottom:10px"><label class="lbl">Nama Keahlian</label><input class="inp" name="name" required placeholder="Contoh: Adobe Photoshop / Komunikasi / Tata Rias"></div>
                    <div style="margin-bottom:12px">
                        <label class="lbl">Kategori (opsional)</label>
                        <input class="inp" name="category" list="skillCats" placeholder="Soft Skill / Teknis / Desain / dll.">
                        <datalist id="skillCats">
                            <option value="Soft Skill"></option>
                            <option value="Teknis"></option>
                            <option value="Desain"></option>
                            <option value="Bisnis & Marketing"></option>
                            <option value="Kecantikan"></option>
                            <option value="Bahasa"></option>
                        </datalist>
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- PRESTASI --}}
    <div>
        <div class="sec-title">Prestasi</div>
        @forelse($achievements as $ach)
        <div class="card" style="margin-bottom:10px">
            <div style="font-weight:700;font-size:13px">{{ $ach->title }}</div>
            @if($ach->level || $ach->year)<div style="font-size:11px;color:#94A3B8">{{ trim(($ach->level ?: '') . ($ach->level && $ach->year ? ' · ' : '') . ($ach->year ?: '')) }}</div>@endif
            @if($ach->description)<div style="font-size:12px;color:#334155;margin-top:4px">{{ $ach->description }}</div>@endif
            <form method="POST" action="/alumni/achievement/{{ $ach->id }}" style="margin-top:8px;border-top:1px solid #F1F5F9;padding-top:8px">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;font-size:11px;color:#94A3B8;cursor:pointer;font-family:var(--ff)" onclick="event.preventDefault();var f=this.closest('form');showConfirm({type:'danger',title:'Hapus Prestasi',message:'Data prestasi ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="card" style="text-align:center;padding:20px;border:1.5px dashed #CBD5E1;background:#F8FAFF;margin-bottom:10px"><div style="font-size:12px;color:#94A3B8">Belum ada prestasi.</div></div>
        @endforelse

        <button type="button" class="add-toggle" onclick="togglePanel('formAch',this)">+ Tambah Prestasi</button>
        <div id="formAch" style="display:none;margin-top:10px">
            <div class="card">
                <form method="POST" action="/alumni/achievement">
                    @csrf
                    <div style="margin-bottom:10px"><label class="lbl">Judul Prestasi</label><input class="inp" name="title" required placeholder="Contoh: Juara 2 LKS Web Technologies"></div>
                    <div class="pfg2" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                        <div>
                            <label class="lbl">Tingkat</label>
                            <select class="inp" name="level">
                                <option value="">— Pilih —</option>
                                <option>Sekolah</option>
                                <option>Kota/Kabupaten</option>
                                <option>Provinsi</option>
                                <option>Nasional</option>
                                <option>Internasional</option>
                            </select>
                        </div>
                        <div><label class="lbl">Tahun</label><input class="inp" type="number" name="year" placeholder="{{ date('Y') }}"></div>
                    </div>
                    <div style="margin-bottom:12px"><label class="lbl">Deskripsi (opsional)</label><textarea class="inp" name="description" rows="2" style="resize:none"></textarea></div>
                    <button type="submit" class="btn-primary" style="width:100%;font-size:12px;padding:10px">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Simpan label asli tiap tombol "+ Tambah" agar bisa dikembalikan saat ditutup
document.querySelectorAll('.add-toggle').forEach(function(b){ b.setAttribute('data-label', b.textContent); });

function togglePanel(id, btn) {
    var el = document.getElementById(id);
    var open = (el.style.display === 'none' || !el.style.display);
    el.style.display = open ? 'block' : 'none';
    if (btn) btn.textContent = open ? '✕ Tutup' : (btn.getAttribute('data-label') || '+ Tambah');
}

// Form pengalaman: tanggal selesai minimal sama dengan tanggal mulai,
// dan dikosongkan/dinonaktifkan jika "Masih berjalan" dicentang
(function () {
    var start = document.getElementById('expStart');
    var end   = document.getElementById('expEnd');
    var cur   = document.getElementById('expCurrent');
    if (!start || !end || !cur) return;
    function sync() {
        end.min = start.value || '';
        end.required = false;
        if (cur.checked) { end.value = ''; end.disabled = true; }
        else { end.disabled = false; }
        start.required = !!end.value;
    }
    start.addEventListener('change', sync);
    end.addEventListener('change', sync);
    cur.addEventListener('change', sync);
    sync();
})();
</script>

@endsection
