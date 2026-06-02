@extends('layouts.app')
@section('page-title','Jurusan')
@section('content')
<div class="card" style="margin-bottom:16px">
    <div style="font-size:13px;font-weight:800;margin-bottom:12px">Tambah Jurusan</div>
    <form method="POST" action="/admin/jurusan" style="display:flex;gap:8px">
        @csrf<input class="inp" name="name" required placeholder="Nama jurusan baru..." style="flex:1"><button type="submit" class="btn-primary" style="padding:9px 18px;font-size:12px">Tambah</button>
    </form>
</div>
<div class="card" style="padding:0;overflow:hidden;overflow-x:auto;-webkit-overflow-scrolling:touch">
    <table style="width:100%;border-collapse:collapse;font-size:12px">
        <thead><tr style="background:#FAFBFC"><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Nama Jurusan</th><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Jumlah Siswa</th><th style="padding:9px 13px;border-bottom:1px solid #E2E8F0">Aksi</th></tr></thead>
        <tbody>
            @forelse($jurusanList as $j)
            <tr style="border-bottom:1px solid #F8FAFC">
                <td style="padding:9px 13px;font-weight:600">{{ $j->name }}</td>
                <td style="padding:9px 13px;color:#94A3B8">{{ $j->student_count }} siswa</td>
                <td style="padding:9px 13px">
                    <form method="POST" action="/admin/jurusan/{{ $j->id }}" id="delJur{{ $j->id }}" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Jurusan',message:'Jurusan ini akan dihapus. Pastikan tidak ada kelas yang terhubung.',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">@csrf @method('DELETE')<button type="submit" style="background:#FEE2E2;border:none;border-radius:6px;padding:4px 9px;font-size:10px;font-weight:700;color:#991B1B;cursor:pointer">Hapus</button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" style="padding:20px;text-align:center;color:#94A3B8;font-size:12px">Belum ada jurusan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
