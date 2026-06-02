@extends('layouts.app')
@section('page-title','Notifikasi')
@section('content')

{{-- Header + aksi massal --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
    <div style="font-size:14px;font-weight:800;color:#0F172A">
        Notifikasi
        @php $unread = auth()->user()->notifications()->where('is_read',false)->count() @endphp
        @if($unread > 0)
            <span class="bdg bdg-r" style="margin-left:6px">{{ $unread }} belum dibaca</span>
        @endif
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        {{-- Tandai semua dibaca --}}
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit"
                style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:600;color:#1D4ED8;cursor:pointer">
                <i class="fa-solid fa-check-double" style="margin-right:5px"></i>Tandai Semua Dibaca
            </button>
        </form>
        {{-- Hapus yang sudah dibaca --}}
        <form method="POST" action="{{ route('notifications.destroy-read') }}"
              id="delRead"
              onsubmit="event.preventDefault();showConfirm({
                  type:'warning',
                  title:'Hapus Notifikasi Dibaca',
                  message:'Semua notifikasi yang sudah dibaca akan dihapus. Notifikasi yang belum dibaca tetap aman.',
                  confirmText:'Ya, Hapus',
                  icon:'fa-trash',
                  callback:function(){document.getElementById('delRead').submit()}
              })">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:600;color:#92400E;cursor:pointer">
                <i class="fa-solid fa-broom" style="margin-right:5px"></i>Hapus yang Dibaca
            </button>
        </form>
        {{-- Hapus semua --}}
        <form method="POST" action="{{ route('notifications.destroy-all') }}"
              id="delAll"
              onsubmit="event.preventDefault();showConfirm({
                  type:'danger',
                  title:'Hapus Semua Notifikasi',
                  message:'Seluruh notifikasi kamu akan dihapus permanen dan tidak bisa dipulihkan.',
                  confirmText:'Ya, Hapus Semua',
                  icon:'fa-trash',
                  callback:function(){document.getElementById('delAll').submit()}
              })">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEE2E2;border:none;border-radius:8px;padding:7px 14px;
                       font-size:12px;font-weight:600;color:#991B1B;cursor:pointer">
                <i class="fa-solid fa-trash" style="margin-right:5px"></i>Hapus Semua
            </button>
        </form>
    </div>
</div>

{{-- Daftar notifikasi --}}
@forelse($notifications as $notif)
<div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9;align-items:flex-start">
    {{-- Ikon --}}
    <div style="width:38px;height:38px;border-radius:10px;flex-shrink:0;
                background:{{ $notif->is_read ? '#F8FAFC' : '#EFF6FF' }};
                display:flex;align-items:center;justify-content:center">
        @php
            $icons = [
                'Pengguna Baru'       => ['fa-user-plus',       '#2563EB'],
                'Lowongan Baru'       => ['fa-briefcase',        '#D97706'],
                'Lowongan Baru dari Alumni' => ['fa-briefcase',  '#7C3AED'],
                'Peminat Baru'        => ['fa-heart',            '#EF4444'],
                'Komentar Baru'       => ['fa-comment',          '#059669'],
                'Balasan Komentar'    => ['fa-reply',            '#059669'],
                'Berita Baru'         => ['fa-newspaper',        '#0F2744'],
                'Kuesioner Baru'      => ['fa-clipboard-list',   '#7C3AED'],
                'Kuesioner Diisi'     => ['fa-clipboard-check',  '#059669'],
                'Status Diperbarui'   => ['fa-graduation-cap',   '#D97706'],
            ];
            $match = collect($icons)->first(fn($v,$k) => str_contains($notif->title, explode(' ',$k)[0]));
            $icon  = $match ? $match[0] : 'fa-bell';
            $color = $match ? $match[1] : '#64748B';
        @endphp
        <i class="fa-solid {{ $icon }}" style="font-size:15px;color:{{ $color }}"></i>
    </div>

    {{-- Konten --}}
    <div style="flex:1;min-width:0">
        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
            <span style="font-size:13px;font-weight:{{ $notif->is_read ? '500' : '700' }};color:#0F172A">
                {{ $notif->title }}
            </span>
            @if(!$notif->is_read)
                <span style="width:7px;height:7px;border-radius:50%;background:#2563EB;display:inline-block;flex-shrink:0"></span>
            @endif
        </div>
        <div style="font-size:12px;color:#64748B;margin-top:2px">{{ $notif->message }}</div>
        <div style="font-size:10px;color:#CBD5E1;margin-top:4px">
            <i class="fa-regular fa-clock" style="margin-right:3px"></i>{{ $notif->created_at->diffForHumans() }}
        </div>
    </div>

    {{-- Hapus satu --}}
    <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}"
          id="delN{{ $notif->id }}"
          onsubmit="event.preventDefault();var _f=this;showConfirm({
              type:'danger',
              title:'Hapus Notifikasi',
              message:'Notifikasi ini akan dihapus.',
              confirmText:'Hapus',
              icon:'fa-trash',
              callback:function(){_f.submit()}
          })">
        @csrf @method('DELETE')
        <button type="submit"
            style="background:none;border:none;cursor:pointer;color:#CBD5E1;font-size:13px;padding:4px;
                   border-radius:6px;transition:all .15s"
            onmouseover="this.style.color='#EF4444';this.style.background='#FEE2E2'"
            onmouseout="this.style.color='#CBD5E1';this.style.background='none'">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </form>
</div>
@empty
<div class="card" style="text-align:center;padding:48px 24px">
    <i class="fa-regular fa-bell" style="font-size:48px;color:#CBD5E1;margin-bottom:14px;display:block"></i>
    <div style="font-size:14px;font-weight:700;margin-bottom:6px">Tidak ada notifikasi</div>
    <div style="font-size:12px;color:#94A3B8">Semua aktivitas dan pemberitahuan akan muncul di sini.</div>
</div>
@endforelse

{{-- Pagination --}}
@if($notifications->hasPages())
<div style="margin-top:16px">{{ $notifications->links() }}</div>
@endif

@endsection
