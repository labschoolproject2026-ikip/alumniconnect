@extends('layouts.app')
@section('page-title','Kelola Pertanyaan')
@section('content')
<div style="margin-bottom:14px"><a href="/teacher/questionnaires" style="font-size:12px;color:#2563EB;text-decoration:none;font-weight:600">← Kembali</a></div>
<div style="font-size:15px;font-weight:800;margin-bottom:4px">{{ $q->title }}</div>
<div style="font-size:12px;color:#94A3B8;margin-bottom:16px">{{ $q->questions->count() }} pertanyaan terdaftar</div>
@foreach($q->questions as $i => $question)
<div class="card" style="margin-bottom:10px">
    <div style="font-size:13px;font-weight:700;margin-bottom:6px">{{ $i+1 }}. {{ $question->question }}</div>
    <div style="display:flex;gap:6px;margin-bottom:6px"><span class="bdg bdg-b">{{ $question->type }}</span><span class="bdg bdg-gr">Max: {{ $question->max_answer }}x</span></div>
    @if($question->options->count())<div style="display:flex;flex-wrap:wrap;gap:6px">@foreach($question->options as $opt)<span style="background:#F1F5F9;border-radius:6px;padding:3px 10px;font-size:11px;color:#334155">{{ $opt->option_text }}</span>@endforeach</div>@endif
</div>
@endforeach
<div class="card" style="margin-top:16px">
    <div style="font-size:13px;font-weight:800;margin-bottom:14px">+ Tambah Pertanyaan</div>
    <form method="POST" action="/teacher/questionnaires/{{ $q->id }}/questions">
        @csrf
        <div style="margin-bottom:12px"><label class="lbl">Pertanyaan</label><input class="inp" name="question" required placeholder="Tulis pertanyaan..."></div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;margin-bottom:12px">
            <div><label class="lbl">Tipe Jawaban</label><select class="inp" name="type" id="q-type" onchange="toggleOptions()"><option value="single_choice">Pilihan Tunggal</option><option value="multiple_choice">Pilihan Ganda</option><option value="text">Essay</option></select></div>
            <div><label class="lbl">Max Jawaban per User</label><input class="inp" type="number" name="max_answer" value="1" min="1"></div>
        </div>
        <div id="options-area" style="margin-bottom:12px">
            <label class="lbl">Opsi Jawaban</label>
            <div id="options-list">
                <input class="inp" name="options[]" placeholder="Opsi 1" style="margin-bottom:6px">
                <input class="inp" name="options[]" placeholder="Opsi 2" style="margin-bottom:6px">
            </div>
            <button type="button" onclick="addOption()" style="background:none;border:none;font-size:12px;color:#2563EB;font-weight:600;cursor:pointer;margin-top:4px">+ Tambah opsi</button>
        </div>
        <button type="submit" class="btn-primary" style="padding:10px 20px;font-size:12px">Simpan Pertanyaan</button>
    </form>
</div>
<script>
function toggleOptions(){const t=document.getElementById('q-type').value;document.getElementById('options-area').style.display=t==='text'?'none':'block';}
function addOption(){const d=document.getElementById('options-list');const n=d.querySelectorAll('input').length+1;const i=document.createElement('input');i.className='inp';i.name='options[]';i.placeholder='Opsi '+n;i.style.marginBottom='6px';d.appendChild(i);}
</script>
@endsection
