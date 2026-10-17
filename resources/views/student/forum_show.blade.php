@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('page-title','Forum Diskusi')
@section('content')
@php $me = auth()->user(); @endphp

{{-- Back --}}
<div style="margin-bottom:14px">
    <a href="/forum" style="font-size:12px;color:#2563EB;text-decoration:none;font-weight:600">← Kembali ke forum</a>
</div>

{{-- Flash messages --}}
{{-- Forum Post --}}
<div class="card" style="margin-bottom:14px">
    <div style="display:flex;gap:10px;margin-bottom:12px">
        <div style="width:36px;height:36px;border-radius:9px;background:#0F2744;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#fff;flex-shrink:0;overflow:hidden">
            @if($forum->user->profile && $forum->user->profile->photo)
                <img src="{{ Storage::url($forum->user->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
            @else {{ strtoupper(substr($forum->user->name,0,2)) }} @endif
        </div>
        <div style="flex:1">
            <div style="font-size:15px;font-weight:800;margin-bottom:2px">{{ $forum->title }}</div>
            <div style="font-size:11px;color:#94A3B8">{{ $forum->user->name }}@include('student._forum_role_badge', ['u' => $forum->user]) · {{ $forum->created_at->diffForHumans() }}
                @if($forum->jurusan)<span class="bdg bdg-b" style="margin-left:6px">{{ $forum->jurusan->name }}</span>@endif
            </div>
        </div>
    </div>
    <div style="font-size:13px;color:#334155;line-height:1.7;white-space:pre-line">{{ $forum->content }}</div>
    @if($forum->canDelete($me))
    @php $modDelete = ! $forum->isOwnedBy($me); @endphp
    <div style="margin-top:12px;padding-top:12px;border-top:1px solid #F1F5F9">
        <form method="POST" action="/forum/{{ $forum->id }}" id="delPost" onsubmit="event.preventDefault();var _f=this;showConfirm({type:'danger',title:'Hapus Post Forum',message:'Post beserta semua komentar akan dihapus permanen.{{ $modDelete ? ' Pembuat post akan menerima notifikasi.' : '' }}',confirmText:'Ya, Hapus',callback:function(){_f.submit()}})">
            @csrf @method('DELETE')
            <button type="submit" style="background:#FEE2E2;border:none;border-radius:7px;padding:5px 12px;font-size:11px;font-weight:700;color:#991B1B;cursor:pointer;font-family:inherit">
                <i class="fa-solid {{ $modDelete ? 'fa-shield-halved' : 'fa-trash' }}"></i> {{ $modDelete ? 'Hapus Post (Moderasi)' : 'Hapus Post' }}
            </button>
        </form>
    </div>
    @endif
</div>

{{-- Comments Count --}}
<div style="font-size:13px;font-weight:800;margin-bottom:12px;color:#0F172A">
    <i class="fa-regular fa-comment" style="color:#2563EB;margin-right:4px"></i>
    {{ $forum->comments->count() }} Komentar
</div>

{{-- Comments List --}}
@foreach($forum->comments as $comment)
<div class="card" style="margin-bottom:8px" id="comment-{{ $comment->id }}">
    <div style="display:flex;gap:9px">
        {{-- Avatar --}}
        <div style="width:30px;height:30px;border-radius:50%;background:#2563EB;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:10px;color:#fff;flex-shrink:0;overflow:hidden">
            @if($comment->user->profile && $comment->user->profile->photo)
                <img src="{{ Storage::url($comment->user->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
            @else {{ strtoupper(substr($comment->user->name,0,2)) }} @endif
        </div>

        <div style="flex:1;min-width:0">
            {{-- Header komentar --}}
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px">
                <div style="font-size:12px;font-weight:700;color:#0F172A">
                    {{ $comment->user->name }}@include('student._forum_role_badge', ['u' => $comment->user])
                    <span style="font-weight:400;color:#94A3B8;font-size:11px">· {{ $comment->created_at->diffForHumans() }}</span>
                    @if($comment->updated_at->gt($comment->created_at->addSeconds(5)))
                        <span style="font-size:10px;color:#CBD5E1;font-style:italic"> (diedit)</span>
                    @endif
                </div>

                {{-- Edit: hanya pemilik. Hapus: pemilik atau moderator (guru/admin) --}}
                @if($comment->canEdit($me) || $comment->canDelete($me))
                <div style="display:flex;gap:4px;flex-shrink:0">
                    @if($comment->canEdit($me))
                    <button onclick="toggleEdit({{ $comment->id }})"
                        style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:6px;padding:3px 8px;font-size:10px;font-weight:700;color:#2563EB;cursor:pointer;font-family:inherit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    @endif
                    @if($comment->canDelete($me))
                    <form method="POST" action="/forum/{{ $forum->id }}/comment/{{ $comment->id }}"
                          onsubmit="event.preventDefault();var f=this;showConfirm({type:'danger',title:'Hapus Komentar',message:'Komentar beserta semua balasannya akan dihapus permanen.{{ $comment->isOwnedBy($me) ? '' : ' Penulis komentar akan menerima notifikasi.' }}',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">
                        @csrf @method('DELETE')
                        <button type="submit"
                            style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:6px;padding:3px 8px;font-size:10px;font-weight:700;color:#991B1B;cursor:pointer;font-family:inherit">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                    @endif
                </div>
                @endif
            </div>

            {{-- Isi komentar (mode view) --}}
            <div id="view-{{ $comment->id }}" style="font-size:13px;color:#334155;margin-bottom:6px">{{ $comment->comment }}</div>

            {{-- Form Edit Inline (tersembunyi by default) --}}
            @if($comment->canEdit($me))
            <div id="edit-{{ $comment->id }}" style="display:none;margin-bottom:8px">
                <form method="POST" action="/forum/{{ $forum->id }}/comment/{{ $comment->id }}">
                    @csrf @method('PATCH')
                    <div style="display:flex;gap:6px;align-items:flex-end">
                        <textarea name="comment" rows="2"
                            style="flex:1;background:#F8FAFF;border:1.5px solid #2563EB;border-radius:8px;padding:7px 10px;font-size:12px;resize:vertical;font-family:inherit;min-height:52px"
                            >{{ $comment->comment }}</textarea>
                        <div style="display:flex;flex-direction:column;gap:4px">
                            <button type="submit"
                                style="background:#2563EB;color:#fff;border:none;border-radius:7px;padding:6px 12px;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;white-space:nowrap">
                                <i class="fa-solid fa-check"></i> Simpan
                            </button>
                            <button type="button" onclick="toggleEdit({{ $comment->id }})"
                                style="background:#F1F5F9;color:#334155;border:none;border-radius:7px;padding:6px 12px;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endif

            {{-- Replies --}}
            @if($comment->replies->count())
            <div style="margin-top:8px;padding-left:14px;border-left:2px solid #E2E8F0">
                @foreach($comment->replies as $reply)
                <div style="display:flex;gap:8px;margin-bottom:6px" id="comment-{{ $reply->id }}">
                    <div style="width:24px;height:24px;border-radius:50%;background:#94A3B8;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:9px;color:#fff;flex-shrink:0;overflow:hidden">
                        @if($reply->user->profile && $reply->user->profile->photo)
                            <img src="{{ Storage::url($reply->user->profile->photo) }}" style="width:100%;height:100%;object-fit:cover">
                        @else {{ strtoupper(substr($reply->user->name,0,2)) }} @endif
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:2px">
                            <div style="font-size:11px;font-weight:700;color:#334155">
                                {{ $reply->user->name }}@include('student._forum_role_badge', ['u' => $reply->user])
                                <span style="font-weight:400;color:#94A3B8"> · {{ $reply->created_at->diffForHumans() }}</span>
                                @if($reply->updated_at->gt($reply->created_at->addSeconds(5)))
                                    <span style="font-size:10px;color:#CBD5E1;font-style:italic"> (diedit)</span>
                                @endif
                            </div>
                            {{-- Edit/Hapus reply --}}
                            @if($reply->canEdit($me) || $reply->canDelete($me))
                            <div style="display:flex;gap:4px;flex-shrink:0">
                                @if($reply->canEdit($me))
                                <button onclick="toggleEdit({{ $reply->id }})"
                                    style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:5px;padding:2px 6px;font-size:9px;font-weight:700;color:#2563EB;cursor:pointer;font-family:inherit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                @endif
                                @if($reply->canDelete($me))
                                <form method="POST" action="/forum/{{ $forum->id }}/comment/{{ $reply->id }}"
                                      onsubmit="event.preventDefault();var f=this;showConfirm({type:'danger',title:'Hapus Balasan',message:'Balasan ini akan dihapus permanen.{{ $reply->isOwnedBy($me) ? '' : ' Penulis balasan akan menerima notifikasi.' }}',confirmText:'Ya, Hapus',callback:function(){f.submit()}})">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:5px;padding:2px 6px;font-size:9px;font-weight:700;color:#991B1B;cursor:pointer;font-family:inherit">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            @endif
                        </div>

                        {{-- Isi reply --}}
                        <div id="view-{{ $reply->id }}" style="font-size:12px;color:#334155">{{ $reply->comment }}</div>

                        {{-- Edit reply inline --}}
                        @if($reply->canEdit($me))
                        <div id="edit-{{ $reply->id }}" style="display:none;margin-top:4px">
                            <form method="POST" action="/forum/{{ $forum->id }}/comment/{{ $reply->id }}">
                                @csrf @method('PATCH')
                                <div style="display:flex;gap:5px;align-items:flex-end">
                                    <textarea name="comment" rows="2"
                                        style="flex:1;background:#F8FAFF;border:1.5px solid #2563EB;border-radius:6px;padding:5px 8px;font-size:11px;resize:vertical;font-family:inherit"
                                        >{{ $reply->comment }}</textarea>
                                    <div style="display:flex;flex-direction:column;gap:3px">
                                        <button type="submit"
                                            style="background:#2563EB;color:#fff;border:none;border-radius:5px;padding:4px 10px;font-size:10px;font-weight:700;cursor:pointer;font-family:inherit">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                        <button type="button" onclick="toggleEdit({{ $reply->id }})"
                                            style="background:#F1F5F9;color:#334155;border:none;border-radius:5px;padding:4px 10px;font-size:10px;font-weight:700;cursor:pointer;font-family:inherit">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Form Balas --}}
            <form method="POST" action="/forum/{{ $forum->id }}/comment" style="margin-top:8px;display:flex;gap:6px">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input class="inp" name="comment" placeholder="Balas komentar..." style="flex:1;padding:7px 11px;font-size:12px">
                <button type="submit" class="btn-primary" style="padding:7px 14px;font-size:12px">Balas</button>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- Form Komentar Baru --}}
<div class="card" style="margin-top:14px">
    <div style="font-size:13px;font-weight:700;margin-bottom:10px;color:#0F172A">
        <i class="fa-regular fa-comment-dots" style="color:#2563EB;margin-right:4px"></i>
        Tulis Komentar
    </div>
    <form method="POST" action="/forum/{{ $forum->id }}/comment" style="display:flex;gap:8px">
        @csrf
        <textarea class="inp" name="comment" rows="2" style="flex:1;resize:none" placeholder="Tulis komentar..."></textarea>
        <button type="submit" class="btn-primary" style="align-self:flex-end;padding:9px 16px;font-size:12px">
            <i class="fa-solid fa-paper-plane"></i> Kirim
        </button>
    </form>
</div>

{{-- Script toggle edit --}}
<script>
function toggleEdit(id) {
    var viewEl = document.getElementById('view-' + id);
    var editEl = document.getElementById('edit-' + id);
    if (!editEl) return;
    var isHidden = editEl.style.display === 'none';
    editEl.style.display = isHidden ? 'block' : 'none';
    viewEl.style.display = isHidden ? 'none' : 'block';
    if (isHidden) {
        var textarea = editEl.querySelector('textarea');
        if (textarea) { textarea.focus(); textarea.setSelectionRange(textarea.value.length, textarea.value.length); }
    }
}
// Auto-open edit jika ada anchor #edit-xxx di URL
window.addEventListener('load', function() {
    var hash = window.location.hash;
    if (hash && hash.startsWith('#comment-')) {
        var el = document.querySelector(hash);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>

@endsection
