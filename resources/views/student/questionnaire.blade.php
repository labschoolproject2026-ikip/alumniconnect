@extends('layouts.app')
@section('page-title','Kuisioner')
@section('content')

<div class="info-bar" style="margin-bottom:20px">
    📋 Isi semua kuisioner aktif di bawah ini. Jawaban kamu membantu sekolah meningkatkan kualitas layanan.
</div>

@forelse($questionnaires as $q)
@php
    $hasQuestions = $q->questions->count() > 0;
    $qAnswered = $hasQuestions
        && collect($q->questions)->every(fn($qs) => in_array($qs->id, $answeredQuestionIds));
    // Sebagian sudah dijawab, lalu guru menambah pertanyaan baru
    $adaBaru = ! $qAnswered && $q->questions->whereIn('id', $answeredQuestionIds)->isNotEmpty();
@endphp

<div class="card" style="margin-bottom:16px;{{ $qAnswered ? 'opacity:.75' : '' }}">
    {{-- Header kuisioner --}}
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #F1F5F9">
        <div>
            <div style="font-size:16px;font-weight:800;color:#0F172A;margin-bottom:4px">{{ $q->title }}</div>
            <div style="font-size:12px;color:#94A3B8">
                {{ $q->description ?: 'Tidak ada deskripsi' }} ·
                <strong>{{ $q->questions->count() }} pertanyaan</strong>
            </div>
        </div>
        <span class="bdg {{ $qAnswered ? 'bdg-g' : ($hasQuestions ? 'bdg-a' : 'bdg-gr') }}" style="flex-shrink:0;margin-left:12px;padding:5px 12px;font-size:11px">
            {{ $qAnswered ? '✓ Sudah Diisi' : ($hasQuestions ? ($adaBaru ? '⏳ Ada Pertanyaan Baru' : '⏳ Belum Diisi') : '• Belum Tersedia') }}
        </span>
    </div>

    @if($qAnswered)
        <div style="text-align:center;padding:20px;color:#065F46;background:#F0FDF4;border-radius:10px">
            <div style="font-size:24px;margin-bottom:6px">✅</div>
            <div style="font-size:13px;font-weight:700">Kuisioner sudah diisi</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:4px">Terima kasih atas partisipasimu!</div>
        </div>
    @elseif(!$hasQuestions)
        <div style="text-align:center;padding:20px;color:#64748B;background:#F8FAFC;border-radius:10px">
            <div style="font-size:24px;margin-bottom:6px">📝</div>
            <div style="font-size:13px;font-weight:700">Pertanyaan belum tersedia</div>
            <div style="font-size:11px;color:#94A3B8;margin-top:4px">Kuisioner ini sedang disiapkan. Silakan cek kembali nanti.</div>
        </div>
    @else
        <form method="POST" action="/questionnaire/{{ $q->id }}/answer">
            @csrf
            @foreach($q->questions as $i => $question)
            <div style="margin-bottom:20px;{{ !$loop->last ? 'padding-bottom:18px;border-bottom:1px solid #F8FAFC' : '' }}">
                {{-- Nomor & Pertanyaan --}}
                <div style="display:flex;gap:10px;margin-bottom:12px">
                    <div style="width:26px;height:26px;border-radius:50%;background:#0F2744;color:#fff;
                                display:flex;align-items:center;justify-content:center;
                                font-size:11px;font-weight:800;flex-shrink:0;margin-top:1px">
                        {{ $i+1 }}
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:700;color:#0F172A;line-height:1.5">
                            {{ $question->question }}
                        </div>
                        <div style="font-size:11px;color:#94A3B8;margin-top:3px">
                            @if($question->type === 'single_choice') Pilih satu jawaban
                            @elseif($question->type === 'multiple_choice') Boleh pilih lebih dari satu
                            @else Tulis jawabanmu
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Input sesuai tipe --}}
                @if(in_array($question->id, $answeredQuestionIds))
                    <div style="margin-left:36px;padding:10px 14px;background:#F0FDF4;border-radius:10px;font-size:12px;font-weight:700;color:#065F46">
                        ✓ Sudah dijawab, jawabanmu tersimpan
                    </div>

                @elseif($question->type === 'text')
                    <div style="padding-left:36px">
                        <textarea class="inp" name="text_{{ $question->id }}" rows="3"
                            style="resize:vertical;font-size:13px"
                            placeholder="Tulis jawabanmu di sini..."></textarea>
                    </div>

                @elseif($question->type === 'single_choice')
                    <div style="padding-left:36px;display:flex;flex-direction:column;gap:8px">
                        @foreach($question->options as $opt)
                        <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;
                                      border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;
                                      transition:border-color .15s,background .15s;font-size:13px"
                               onmouseover="this.style.borderColor='#93C5FD'"
                               onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='#E2E8F0'">
                            <input type="radio" name="q_{{ $question->id }}" value="{{ $opt->id }}"
                                   style="accent-color:#0F2744;width:16px;height:16px"
                                   onchange="highlightSelected(this,'#0F2744','#EFF6FF')">
                            <span>{{ $opt->option_text }}</span>
                        </label>
                        @endforeach
                    </div>

                @elseif($question->type === 'multiple_choice')
                    <div style="padding-left:36px;display:flex;flex-direction:column;gap:8px">
                        @foreach($question->options as $opt)
                        <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;
                                      border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;
                                      transition:border-color .15s,background .15s;font-size:13px"
                               onmouseover="this.style.borderColor='#93C5FD'"
                               onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='#E2E8F0'">
                            <input type="checkbox" name="q_{{ $question->id }}[]" value="{{ $opt->id }}"
                                   style="accent-color:#0F2744;width:16px;height:16px"
                                   onchange="highlightSelected(this,'#0F2744','#EFF6FF')">
                            <span>{{ $opt->option_text }}</span>
                        </label>
                        @endforeach
                    </div>
                @endif
            </div>
            @endforeach

            <div style="display:flex;gap:10px;align-items:center;padding-top:14px;border-top:1px solid #F1F5F9">
                <button type="submit" class="btn-primary" style="padding:11px 28px;font-size:13px">
                    Kirim Jawaban
                </button>
                <span style="font-size:12px;color:#94A3B8">Jawaban tidak dapat diubah setelah dikirim</span>
            </div>
        </form>
    @endif
</div>
@empty
<div class="card" style="text-align:center;padding:48px">
    <div style="font-size:40px;margin-bottom:12px">📋</div>
    <div style="font-size:15px;font-weight:700;margin-bottom:6px">Tidak ada kuisioner aktif</div>
    <div style="font-size:12px;color:#94A3B8">Kuisioner akan muncul di sini saat guru mengaktifkannya.</div>
</div>
@endforelse

<script>
function highlightSelected(input, borderColor, bgColor) {
    var label = input.closest('label');
    if (input.type === 'radio') {
        // Reset semua opsi di grup ini dulu
        var group = document.querySelectorAll('input[name="' + input.name + '"]');
        group.forEach(function(el) {
            var lbl = el.closest('label');
            lbl.style.borderColor = '#E2E8F0';
            lbl.style.background = '#fff';
        });
    }
    if (input.checked) {
        label.style.borderColor = borderColor;
        label.style.background = bgColor;
    } else {
        label.style.borderColor = '#E2E8F0';
        label.style.background = '#fff';
    }
}
</script>
@endsection
