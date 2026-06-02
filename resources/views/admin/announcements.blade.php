@extends('layouts.app')
@section('page-title','Manajemen Berita')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <div style="font-size:13px;color:#94A3B8">{{ $announcements->total() }} berita</div>
    <a href="/admin/announcements/create" class="btn-primary" style="font-size:12px;padding:8px 16px;text-decoration:none">+ Buat Berita</a>
</div>
<div class="card" style="padding:0;overflow:hidden;overflow-x:auto;-webkit-overflow-scrolling:touch">
    <table style="width:100%;border-collapse:collapse;font-size:12px">
        <thead><tr style="background:#FAFBFC"><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0;width:42%">Judul</th><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Kategori</th><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Dibuat Oleh</th><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Tanggal</th><th style="padding:9px 13px;border-bottom:1px solid #E2E8F0">Aksi</th></tr></thead>
        <tbody>
            @forelse($announcements as $ann)
            <tr style="border-bottom:1px solid #F8FAFC">
                <td style="padding:9px 13px;font-weight:600">{{ Str::limit($ann->title,48) }}</td>
                <td style="padding:9px 13px"><span class="bdg {{ $ann->category==='Akademik'?'bdg-b':($ann->category==='Prestasi'?'bdg-a':'bdg-g') }}">{{ $ann->category }}</span></td>
                <td style="padding:9px 13px;color:#334155">{{ $ann->creator->name??'-' }}</td>
                <td style="padding:9px 13px;color:#94A3B8">{{ $ann->created_at->format('d M Y') }}</td>
                <td style="padding:9px 13px"><div style="display:flex;gap:5px">
                    <a href="/admin/announcements/{{ $ann->id }}/edit" style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:6px;padding:4px 10px;font-size:10px;font-weight:600;color:#334155;text-decoration:none">Edit</a>
                    <form method="POST" action="/admin/announcements/{{ $ann->id }}" id="delAnn{{ $ann->id }}" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Berita',message:'Berita ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">@csrf @method('DELETE')<button type="submit" style="background:#FEE2E2;border:none;border-radius:6px;padding:4px 10px;font-size:10px;font-weight:700;color:#991B1B;cursor:pointer">Hapus</button></form>
                </div></td>
            </tr>
            @empty
            <tr><td colspan="5" style="padding:24px;text-align:center;color:#94A3B8;font-size:12px">Belum ada berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:14px">{{ $announcements->links() }}</div>
@endsection
