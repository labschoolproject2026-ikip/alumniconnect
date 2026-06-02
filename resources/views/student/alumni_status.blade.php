@extends('layouts.app')
@section('page-title','Status Alumni')
@section('content')

<div class="info-bar">
    🏅 Pilih <strong style="margin:0 3px">maksimal 2 status</strong> yang menggambarkan kondisi kamu saat ini.
</div>

<form method="POST" action="{{ route('alumni.status.update') }}" id="statusForm">
    @csrf
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-bottom:24px">
        @foreach($masterStatuses as $ms)
        @php
            $isActive = in_array($ms->id, $activeStatuses);
            $icons = [
                'Bekerja'       => ['icon'=>'fa-solid fa-briefcase',                 'color'=>'#2563EB','bg'=>'#EFF6FF'],
                'Kuliah'        => ['icon'=>'fa-solid fa-building-columns',          'color'=>'#7C3AED','bg'=>'#F5F3FF'],
                'Wirausaha'     => ['icon'=>'fa-solid fa-store',                     'color'=>'#D97706','bg'=>'#FFFBEB'],
                'Mencari Kerja' => ['icon'=>'fa-solid fa-magnifying-glass-location', 'color'=>'#059669','bg'=>'#ECFDF5'],
                'Lainnya'       => ['icon'=>'fa-solid fa-pen-to-square',             'color'=>'#64748B','bg'=>'#F1F5F9'],
            ];
            $descMap = [
                'Bekerja'       => 'Karyawan tetap, kontrak, atau freelance',
                'Kuliah'        => 'Sedang menempuh D3/S1 atau lebih',
                'Wirausaha'     => 'Menjalankan usaha sendiri',
                'Mencari Kerja' => 'Sedang mencari pekerjaan',
                'Lainnya'       => 'Tulis sendiri statusmu saat ini',
            ];
            $ico = $icons[$ms->name] ?? ['icon'=>'fa-solid fa-circle','color'=>'#94A3B8','bg'=>'#F1F5F9'];
        @endphp

        <div id="card-{{ $ms->id }}"
             onclick="toggleStatus({{ $ms->id }})"
             style="border:2px solid {{ $isActive ? '#0F2744' : '#E2E8F0' }};
                    border-radius:14px;padding:22px 18px;cursor:pointer;
                    background:{{ $isActive ? '#EFF6FF' : '#fff' }};
                    text-align:center;transition:all .2s;user-select:none;
                    position:relative;">

            <input type="checkbox"
                   name="status_ids[]"
                   value="{{ $ms->id }}"
                   id="chk-{{ $ms->id }}"
                   {{ $isActive ? 'checked' : '' }}
                   style="position:absolute;opacity:0;pointer-events:none">

            <div id="check-{{ $ms->id }}"
                 style="position:absolute;top:10px;right:10px;
                        width:22px;height:22px;border-radius:50%;
                        background:{{ $isActive ? '#0F2744' : '#E2E8F0' }};
                        display:{{ $isActive ? 'flex' : 'none' }};
                        align-items:center;justify-content:center;
                        font-size:12px;font-weight:800;color:#fff">✓</div>

            <div style="width:60px;height:60px;border-radius:16px;
                        background:{{ $ico['bg'] }};
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 14px">
                <i class="{{ $ico['icon'] }}" style="font-size:24px;color:{{ $ico['color'] }}"></i>
            </div>

            <div style="font-size:15px;font-weight:800;margin-bottom:4px;color:#0F172A">
                {{ $ms->name }}
            </div>
            <div style="font-size:11px;color:#94A3B8;margin-bottom:0">
                {{ $descMap[$ms->name] ?? '' }}
            </div>

            @if($ms->name === 'Lainnya')
            <div id="custom-box-{{ $ms->id }}"
                 onclick="event.stopPropagation()"
                 style="margin-top:12px;display:{{ $isActive ? 'block' : 'none' }}">
                <input type="text"
                       name="custom_status"
                       id="custom_status_input"
                       maxlength="50"
                       value="{{ $customStatus ?? '' }}"
                       placeholder="Cth: Magang, Pelatihan, Gap Year..."
                       onclick="event.stopPropagation()"
                       onfocus="event.stopPropagation()"
                       style="width:100%;padding:8px 12px;
                              border:1.5px solid #CBD5E1;border-radius:8px;
                              font-size:12px;font-family:inherit;
                              box-sizing:border-box;outline:none;
                              background:#fff;color:#0F172A;text-align:left">
                <div style="font-size:10px;color:#64748B;margin-top:5px;text-align:left;
                            display:flex;align-items:center;gap:4px">
                    <i class="fa-solid fa-circle-info" style="color:#2563EB;font-size:9px"></i>
                    Status ini akan tampil di direktori sesuai yang kamu tulis
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <button type="submit" class="btn-primary" style="padding:11px 28px;font-size:13px">
            <i class="fa-solid fa-floppy-disk" style="margin-right:6px"></i>Simpan Status
        </button>
        <span id="countInfo" style="font-size:12px;color:#94A3B8">
            {{ count($activeStatuses) }} dari 2 dipilih
        </span>
    </div>
</form>

<script>
var maxSelect = 2;

function toggleStatus(id) {
    var card     = document.getElementById('card-' + id);
    var chk      = document.getElementById('chk-' + id);
    var check    = document.getElementById('check-' + id);
    var customBox= document.getElementById('custom-box-' + id);
    var isSelected = chk.checked;

    if (!isSelected) {
        var currentCount = document.querySelectorAll('input[name="status_ids[]"]:checked').length;
        if (currentCount >= maxSelect) {
            card.style.animation = 'shake .3s';
            setTimeout(function(){ card.style.animation = ''; }, 300);
            showInfo('Maksimal ' + maxSelect + ' status yang bisa dipilih!', true);
            return;
        }
        chk.checked            = true;
        card.style.border      = '2px solid #0F2744';
        card.style.background  = '#EFF6FF';
        check.style.display    = 'flex';
        check.style.background = '#0F2744';
        if (customBox) {
            customBox.style.display = 'block';
            document.getElementById('custom_status_input').focus();
        }
    } else {
        chk.checked            = false;
        card.style.border      = '2px solid #E2E8F0';
        card.style.background  = '#fff';
        check.style.display    = 'none';
        if (customBox) customBox.style.display = 'none';
    }
    updateCount();
}

function updateCount() {
    var count = document.querySelectorAll('input[name="status_ids[]"]:checked').length;
    showInfo(count + ' dari ' + maxSelect + ' dipilih', false);
}

function showInfo(msg, isWarn) {
    var el = document.getElementById('countInfo');
    el.textContent  = msg;
    el.style.color  = isWarn ? '#DC2626' : '#94A3B8';
    el.style.fontWeight = isWarn ? '700' : '400';
    if (isWarn) setTimeout(updateCount, 2000);
}

document.getElementById('statusForm').addEventListener('submit', function(e) {
    var count = document.querySelectorAll('input[name="status_ids[]"]:checked').length;
    if (count === 0) {
        e.preventDefault();
        showInfo('Pilih minimal 1 status!', true);
        return;
    }
    var customBox   = document.getElementById('custom_status_input');
    var customBoxWrap = customBox ? customBox.closest('[id^="custom-box"]') : null;
    if (customBox && customBoxWrap && customBoxWrap.style.display !== 'none') {
        if (customBox.value.trim() === '') {
            e.preventDefault();
            customBox.style.borderColor = '#DC2626';
            customBox.placeholder = 'Wajib diisi jika memilih Lainnya!';
            customBox.focus();
            return;
        }
    }
});
</script>

<style>
@keyframes shake {
    0%,100%{ transform:translateX(0) }
    25%{ transform:translateX(-6px) }
    75%{ transform:translateX(6px) }
}
</style>
@endsection
