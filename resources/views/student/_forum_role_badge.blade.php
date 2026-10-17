{{-- Label peran penulis di forum (Guru/Admin). Siswa & alumni tidak diberi label.
     Pemakaian: @include('student._forum_role_badge', ['u' => $user]) --}}
@php $roleLabel = \App\Models\Forum::roleLabel($u); @endphp
@if($roleLabel)
    <span style="display:inline-flex;align-items:center;gap:3px;margin-left:4px;padding:1px 7px;border-radius:999px;font-size:9px;font-weight:800;vertical-align:middle;
                 {{ $u->role === 'admin' ? 'background:#E0E7FF;color:#3730A3' : 'background:#FEF3C7;color:#92400E' }}">
        <i class="fa-solid {{ $u->role === 'admin' ? 'fa-shield-halved' : 'fa-chalkboard-user' }}" style="font-size:8px"></i>
        {{ $roleLabel }}
    </span>
@endif
