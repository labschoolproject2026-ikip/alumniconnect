@extends('layouts.app')
@section('page-title','Manajemen Kuesioner')
@section('content')

{{-- FORM BUAT KUESIONER --}}
<div style="margin-bottom:14px">
    <div class="card">
        <div style="font-size:14px;font-weight:800;margin-bottom:14px">Buat Kuesioner Baru</div>
        <form method="POST" action="{{ route('teacher.questionnaires.store') }}" style="display:flex;gap:10px;flex-wrap:wrap">
            @csrf
            <input class="inp" name="title" required placeholder="Judul kuesioner..." style="flex:1;min-width:200px">
            <input class="inp" name="description" placeholder="Deskripsi (opsional)" style="flex:1;min-width:200px">
            <button type="submit" class="btn-primary" style="white-space:nowrap">
                <i class="fa-solid fa-plus"></i> Buat
            </button>
        </form>
    </div>
</div>

{{-- DAFTAR KUESIONER --}}
<div style="font-size:13px;font-weight:800;margin-bottom:12px">Daftar Kuesioner</div>

@forelse($questionnaires as $q)
@php $isArchived = $q->isArchived(); @endphp
<div class="card" style="margin-bottom:10px;opacity:{{ $isArchived ? '0.75' : '1' }}">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;gap:8px">
        <div style="flex:1;min-width:0">
            <div style="font-size:14px;font-weight:800;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                {{ $q->title }}
                @if($isArchived)
                    <span class="bdg bdg-gr"><i class="fa-solid fa-box-archive" style="margin-right:3px"></i>Diarsipkan</span>
                @elseif($q->is_active)
                    <span class="bdg bdg-g">Aktif</span>
                @else
                    <span class="bdg bdg-gr">Nonaktif</span>
                @endif
            </div>
            <div style="font-size:11px;color:#94A3B8;margin-top:3px">
                {{ $q->description }}
                @if($q->description) · @endif
                {{ $q->questions_count }} pertanyaan ·
                Dibuat {{ $q->created_at->format('d M Y') }}
                @if($isArchived) · Diarsip {{ $q->archived_at->format('d M Y') }} @endif
            </div>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        {{-- Kelola Pertanyaan --}}
        <a href="{{ route('teacher.questionnaires.questions', $q->id) }}"
           style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#334155;text-decoration:none">
            <i class="fa-solid fa-pen-to-square" style="margin-right:4px"></i>Kelola Pertanyaan
        </a>

        {{-- Lihat Hasil --}}
        <a href="{{ route('teacher.questionnaires.results', $q->id) }}"
           style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#1D4ED8;text-decoration:none">
            <i class="fa-solid fa-chart-bar" style="margin-right:4px"></i>Lihat Hasil
        </a>

        @if(!$isArchived)
            {{-- Toggle Aktif/Nonaktif --}}
            <form method="POST" action="{{ route('teacher.questionnaires.toggle', $q->id) }}">
                @csrf
                <button type="submit"
                    style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#334155;cursor:pointer">
                    @if($q->is_active)
                        <i class="fa-solid fa-pause" style="margin-right:4px"></i>Nonaktifkan
                    @else
                        <i class="fa-solid fa-play" style="margin-right:4px"></i>Aktifkan
                    @endif
                </button>
            </form>

            {{-- ARSIPKAN --}}
            <form method="POST" action="{{ route('teacher.questionnaires.archive', $q->id) }}"
                  id="archiveQ{{ $q->id }}"
                  onsubmit="event.preventDefault();var _f=this;showConfirm({
                      type:'warning',
                      title:'Arsipkan Kuesioner',
                      message:'Kuesioner akan disembunyikan dari alumni. Semua jawaban dan data tetap tersimpan dan masih bisa diekspor.',
                      confirmText:'Ya, Arsipkan',
                      icon:'fa-box-archive',
                      callback:function(){_f.submit()}
                  })">
                @csrf
                <button type="submit"
                    style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#92400E;cursor:pointer">
                    <i class="fa-solid fa-box-archive" style="margin-right:4px"></i>Arsipkan
                </button>
            </form>
        @else
            {{-- PULIHKAN dari arsip --}}
            <form method="POST" action="{{ route('teacher.questionnaires.unarchive', $q->id) }}">
                @csrf
                <button type="submit"
                    style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#065F46;cursor:pointer">
                    <i class="fa-solid fa-box-open" style="margin-right:4px"></i>Pulihkan
                </button>
            </form>
        @endif

        {{-- HAPUS PERMANEN --}}
        @php
            $ansCount = \App\Models\QuestionnaireAnswer::whereIn(
                'question_id', $q->questions()->pluck('id')
            )->count();
        @endphp
        <form method="POST" action="{{ route('teacher.questionnaires.destroy', $q->id) }}"
              id="delQ{{ $q->id }}"
              onsubmit="event.preventDefault();var _f=this;showConfirm({
                  type:'danger',
                  title:'Hapus Kuesioner Permanen',
                  message:'{{ $ansCount > 0
                      ? "Kuesioner ini memiliki {$ansCount} jawaban dari alumni. Jika dihapus, semua data jawaban hilang permanen. Gunakan Arsipkan jika ingin menyimpan data."
                      : "Kuesioner ini belum memiliki jawaban. Yakin ingin menghapus?" }}',
                  confirmText:'Ya, Hapus Permanen',
                  icon:'fa-trash',
                  callback:function(){_f.submit()}
              })">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEE2E2;border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;color:#991B1B;cursor:pointer">
                <i class="fa-solid fa-trash" style="margin-right:4px"></i>Hapus
            </button>
        </form>
    </div>
</div>
@empty
<div class="card">
    <p style="color:#94A3B8;font-size:12px;text-align:center;padding:20px 0">
        Belum ada kuesioner. Buat yang pertama di atas.
    </p>
</div>
@endforelse
{{ $questionnaires->links() }}
@endsection
