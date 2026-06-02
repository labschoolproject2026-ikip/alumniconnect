@extends('layouts.app')
@section('page-title','Angkatan')
@section('content')
<div class="card" style="margin-bottom:16px">
    <div style="font-size:13px;font-weight:800;margin-bottom:12px">Tambah Angkatan</div>
    <form method="POST" action="/admin/angkatan" style="display:flex;gap:8px">
        @csrf<input class="inp" type="number" name="tahun" required placeholder="{{ date('Y') }}" style="width:180px"><button type="submit" class="btn-primary" style="padding:9px 18px;font-size:12px">Tambah</button>
    </form>
</div>
<div class="card" style="padding:0;overflow:hidden;overflow-x:auto;-webkit-overflow-scrolling:touch">
    <table style="width:100%;border-collapse:collapse;font-size:12px">
        <thead><tr style="background:#FAFBFC"><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Tahun</th><th style="text-align:left;font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:9px 13px;border-bottom:1px solid #E2E8F0">Jumlah Kelas</th><th style="padding:9px 13px;border-bottom:1px solid #E2E8F0">Aksi</th></tr></thead>
        <tbody>
            @forelse($angkatanList as $a)
            <tr style="border-bottom:1px solid #F8FAFC">
                <td style="padding:9px 13px;font-weight:700">Angkatan {{ $a->tahun }}</td>
                <td style="padding:9px 13px;color:#94A3B8">{{ $a->classes_count }} kelas</td>
                <td style="padding:9px 13px"><form method="POST" action="/admin/angkatan/{{ $a->id }}" id="delAng{{ $a->id }}" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Angkatan',message:'Angkatan ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">@csrf @method('DELETE')<button type="submit" style="background:#FEE2E2;border:none;border-radius:6px;padding:4px 9px;font-size:10px;font-weight:700;color:#991B1B;cursor:pointer">Hapus</button></form></td>
            </tr>
            @empty
            <tr><td colspan="3" style="padding:20px;text-align:center;color:#94A3B8;font-size:12px">Belum ada angkatan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
