@extends('layouts.app')
@section('page-title','Kelas')
@section('content')
<div class="card" style="margin-bottom:16px">
    <div style="font-size:13px;font-weight:800;margin-bottom:12px">Tambah Kelas</div>
    <form method="POST" action="/admin/classes" style="display:flex;gap:8px;flex-wrap:wrap">
        @csrf
        <input class="inp" name="name" required placeholder="Nama kelas (XII DKV 1)" style="flex:1;min-width:160px">
        <select class="inp" style="width:200px" name="jurusan_id" required><option value="">— Jurusan —</option>@foreach($jurusan as $j)<option value="{{ $j->id }}">{{ $j->name }}</option>@endforeach</select>
        <select class="inp" style="width:140px" name="angkatan_id" required><option value="">— Angkatan —</option>@foreach($angkatan as $a)<option value="{{ $a->id }}">{{ $a->tahun }}</option>@endforeach</select>
        <button type="submit" class="btn-primary" style="padding:9px 18px;font-size:12px">Tambah</button>
    </form>
</div>
<div class="card" style="padding:0;overflow:hidden;overflow-x:auto;-webkit-overflow-scrolling:touch">
    <table style="width:100%;border-collapse:collapse;font-size:12px"></tr></thead>
        <tbody>
            @forelse($classes as $c)
            <tr style="border-bottom:1px solid #F8FAFC">
                <td style="padding:9px 13px;font-weight:700">{{ $c->name }}</td>
                <td style="padding:9px 13px"><span class="bdg bdg-dkv">{{ $c->jurusan->name ?? '-' }}</span></td>
                <td style="padding:9px 13px;color:#94A3B8">{{ $c->angkatan->tahun ?? '-' }}</td>
                <td style="padding:9px 13px">{{ $c->students_count }}</td>
                <td style="padding:9px 13px"><form method="POST" action="/admin/classes/{{ $c->id }}" id="delCls{{ $c->id }}" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Kelas',message:'Kelas ini akan dihapus permanen.',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">@csrf @method('DELETE')<button type="submit" style="background:#FEE2E2;border:none;border-radius:6px;padding:4px 9px;font-size:10px;font-weight:700;color:#991B1B;cursor:pointer">Hapus</button></form></td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:20px;text-align:center;color:#94A3B8;font-size:12px">Belum ada kelas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
