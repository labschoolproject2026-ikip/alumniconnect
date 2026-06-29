{{-- CV_PREMIUM_V6 --}}
@php
    $p        = $user->profile;
    $jur      = optional(optional($user->class)->jurusan)->name;
    $latestExp = $user->experiences->firstWhere('is_current', true)
                 ?? $user->experiences->sortByDesc('start_date')->first();
    $headline = ($p && $p->headline)
                ? $p->headline
                : (optional($latestExp)->title ?: ($jur ? 'Alumni ' . $jur : 'Alumni'));
    $initials = collect(explode(' ', trim($user->name)))
                ->filter()->take(2)
                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                ->implode('');

    /* ── Skema warna ── (ganti $accent untuk warna lain:
        emas #d99b33 · teal #2f8f8a · marun #9b2d3a · biru #2f6fb0) */
    $navy   = '#243245';
    $line2  = '#3f4f63';
    $white  = '#ffffff';
    $sgrey  = '#aeb9c7';
    $slabel = '#8995a6';
    $sval   = '#dbe2ea';
    $ink    = '#1f2937';
    $sub    = '#6b7280';
    $accent = '#d99b33';   // aksen utama
    $accentT= '#b5771a';   // aksen untuk teks (kontras di putih)
    $hair   = '#e5e7eb';   // garis halus

    $hSide = 'font-size:10.5pt; font-weight:bold; color:'.$white.'; letter-spacing:1.5px; margin:0;';
    $hMain = 'font-size:12.5pt; font-weight:bold; color:'.$ink.'; letter-spacing:.5px; margin:0;';
    $barMain = '<table cellpadding="0" cellspacing="0" style="width:34px; margin-top:2mm;"><tr><td style="background:'.$accent.'; line-height:4px; font-size:1px;">&nbsp;</td></tr></table>';
    $barSide = '<table cellpadding="0" cellspacing="0" style="width:28px; margin-top:2mm;"><tr><td style="background:'.$accent.'; line-height:4px; font-size:1px;">&nbsp;</td></tr></table>';

    /* Ikon kontak (SVG monoline, warna aksen) */
    $icoMail  = '<svg width="11" height="11" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" fill="none" stroke="'.$accent.'" stroke-width="2"/><path d="M3 7l9 6 9-6" fill="none" stroke="'.$accent.'" stroke-width="2"/></svg>';
    $icoPhone = '<svg width="11" height="11" viewBox="0 0 24 24"><path d="M5 3h4l2 5-3 2c1 3 3 5 6 6l2-3 5 2v4c0 1-1 2-2 2C9 21 3 15 3 5c0-1 1-2 2-2z" fill="none" stroke="'.$accent.'" stroke-width="2"/></svg>';
    $icoPin   = '<svg width="11" height="11" viewBox="0 0 24 24"><path d="M12 2c4 0 7 3 7 7 0 5-7 13-7 13S5 14 5 9c0-4 3-7 7-7z" fill="none" stroke="'.$accent.'" stroke-width="2"/><circle cx="12" cy="9" r="2.5" fill="none" stroke="'.$accent.'" stroke-width="2"/></svg>';
    $icoIg    = '<svg width="11" height="11" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" fill="none" stroke="'.$accent.'" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="'.$accent.'" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3" fill="'.$accent.'"/></svg>';

    if (!isset($pageHeight))         { $sidebarH = 'height:297mm;'; }
    elseif ((int) $pageHeight === 0) { $sidebarH = ''; }
    else                             { $sidebarH = 'height:'.$pageHeight.'mm;'; }
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    body {
        margin: 0; padding: 0;
        font-family: poppins, sans-serif;
        background-image: linear-gradient(to right, {{ $navy }} 0%, {{ $navy }} 36%, {{ $white }} 36%, {{ $white }} 100%);
    }
    td { vertical-align: top; }
    .gapL { line-height:26pt; font-size:5pt; }
    .gapM { line-height:14pt; font-size:5pt; }
    .gapS { line-height:7pt;  font-size:5pt; }
    .clabel { font-size: 9pt; font-weight: bold; color: {{ $white }}; }
    .cval   { font-size: 8.5pt; color: {{ $sgrey }}; }
    .etitle { font-size: 11pt; font-weight: bold; color: {{ $ink }}; }
    .emeta  { font-size: 9pt; color: {{ $sub }}; }
    .bul-i  { font-size: 9pt; color: #374151; line-height: 1.5; }
</style>
</head>
<body>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
    {{-- ══════════ SIDEBAR ══════════ --}}
    <td width="36%" style="{{ $sidebarH }} background-color:{{ $navy }}; padding:30px 22px;">

        <table cellpadding="0" cellspacing="0" width="100%"><tr><td align="center">
            @if($photoPath)
                <img src="{{ $photoPath }}" width="106" style="border:2px solid {{ $accent }};">
            @else
                <table cellpadding="0" cellspacing="0" style="width:106px; height:118px; background:#36465c;">
                    <tr><td align="center" style="vertical-align:middle; font-size:30pt; font-weight:bold; color:#aeb9c7;">{{ $initials }}</td></tr>
                </table>
            @endif
        </td></tr></table>

        {{-- Kontak --}}
        <div class="gapM">&nbsp;</div>
        <div style="{{ $hSide }}">KONTAK</div>
        {!! $barSide !!}
        <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:3mm"><tr>
            <td width="18" style="vertical-align:top;">{!! $icoMail !!}</td>
            <td><div class="clabel">Email</div><div class="cval">{{ $user->email }}</div></td>
        </tr></table>
        @if($p && $p->phone)
        <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:3mm"><tr>
            <td width="18" style="vertical-align:top;">{!! $icoPhone !!}</td>
            <td><div class="clabel">Telepon</div><div class="cval">{{ $p->phone }}</div></td>
        </tr></table>
        @endif
        @if($p && $p->address)
        <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:3mm"><tr>
            <td width="18" style="vertical-align:top;">{!! $icoPin !!}</td>
            <td><div class="clabel">Alamat</div><div class="cval">{{ $p->address }}</div></td>
        </tr></table>
        @endif
        @if($p && $p->instagram)
        <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:3mm"><tr>
            <td width="18" style="vertical-align:top;">{!! $icoIg !!}</td>
            <td><div class="clabel">Instagram</div><div class="cval">{{ $p->instagram }}</div></td>
        </tr></table>
        @endif

        {{-- Keahlian --}}
        @if($user->skills->count())
        <div class="gapM">&nbsp;</div>
        <div style="{{ $hSide }}">KEAHLIAN</div>
        {!! $barSide !!}
        @foreach($skillGroups as $cat => $items)
            <div class="gapS">&nbsp;</div>
            <div style="font-size:7.5pt; color:{{ $slabel }}; text-transform:uppercase; letter-spacing:.5px;">{{ $cat }}</div>
            @foreach($items as $sk)
                <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:1.5mm"><tr>
                    <td width="12" style="font-size:9pt; color:{{ $accent }}; vertical-align:top;">•</td>
                    <td style="font-size:9pt; color:{{ $sval }}; line-height:1.4;">{{ $sk->name }}</td>
                </tr></table>
            @endforeach
        @endforeach
        @endif

        {{-- Prestasi --}}
        @if($user->achievements->count())
        <div class="gapM">&nbsp;</div>
        <div style="{{ $hSide }}">PRESTASI</div>
        {!! $barSide !!}
        @foreach($user->achievements as $a)
            @php $meta = trim(($a->level ?: '') . ($a->level && $a->year ? ' · ' : '') . ($a->year ?: '')); @endphp
            <div class="gapS">&nbsp;</div>
            <div style="font-size:9pt; color:{{ $sval }}; line-height:1.4;">{{ $a->title }}</div>
            @if($meta)<div style="font-size:7.5pt; color:{{ $slabel }};">{{ $meta }}</div>@endif
        @endforeach
        @endif

    </td>

    {{-- ══════════ MAIN ══════════ --}}
    <td style="padding:32px 28px 32px 26px;">

        <div style="font-size:22pt; font-weight:bold; color:{{ $ink }}; letter-spacing:.5px; line-height:1.15; text-transform:uppercase;">{{ $user->name }}</div>
        <div class="gapS">&nbsp;</div>
        <div style="font-size:10pt; font-weight:bold; color:{{ $accentT }}; letter-spacing:2pt; text-transform:uppercase;">{{ $headline }}</div>
        <div class="gapS">&nbsp;</div>
        {{-- Garis pemisah header --}}
        <table width="100%" cellpadding="0" cellspacing="0"><tr><td style="background:{{ $hair }}; line-height:1px; font-size:1px;">&nbsp;</td></tr></table>

        {{-- Tentang Saya --}}
        @if($p && $p->summary)
        <div class="gapM">&nbsp;</div>
        <div style="{{ $hMain }}">TENTANG SAYA</div>
        {!! $barMain !!}
        <div class="gapS">&nbsp;</div>
        <div style="font-size:9.5pt; color:#374151; line-height:1.65;">{{ $p->summary }}</div>
        @endif

        {{-- Pengalaman --}}
        @if($user->experiences->count())
        <div class="gapL">&nbsp;</div>
        <div style="{{ $hMain }}">PENGALAMAN</div>
        {!! $barMain !!}
        @foreach($user->experiences as $exp)
            @php
                $dates = optional($exp->start_date)->format('M Y');
                $end   = $exp->is_current ? 'sekarang' : optional($exp->end_date)->format('M Y');
                if ($dates && $end) { $dates .= ' – ' . $end; } elseif ($end) { $dates = $end; }
                $metaParts = array_filter([$exp->company, $exp->type ? ucfirst($exp->type) : null, $dates]);
                $descLines = $exp->description ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $exp->description)))) : [];
            @endphp
            <div class="gapM">&nbsp;</div>
            <div class="etitle">{{ $exp->title }}</div>
            @if(count($metaParts))<div class="emeta">{{ implode('  |  ', $metaParts) }}</div>@endif
            @foreach($descLines as $dl)
                <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:2mm"><tr>
                    <td width="14" style="font-size:9pt; color:{{ $accent }}; vertical-align:top;">•</td>
                    <td class="bul-i">{{ $dl }}</td>
                </tr></table>
            @endforeach
        @endforeach
        @endif

        {{-- Pendidikan --}}
        @if($user->educations->count())
        <div class="gapL">&nbsp;</div>
        <div style="{{ $hMain }}">PENDIDIKAN</div>
        {!! $barMain !!}
        @foreach($user->educations as $edu)
            @php
                $eyears = $edu->start_year;
                $eend   = $edu->is_current ? 'sekarang' : $edu->end_year;
                if ($eyears && $eend) { $eyears .= ' – ' . $eend; } elseif ($eend) { $eyears = $eend; }
                $eparts = array_filter([$edu->institution, $edu->degree, $eyears, !is_null($edu->ipk) ? 'IPK ' . number_format($edu->ipk, 2) : null]);
            @endphp
            <div class="gapM">&nbsp;</div>
            <div class="etitle">{{ $edu->major ?: $edu->degree ?: 'Pendidikan' }}</div>
            <div class="emeta">{{ implode('  |  ', $eparts) }}</div>
        @endforeach
        @endif

        @if(!$user->experiences->count() && !$user->educations->count())
        <div class="gapM">&nbsp;</div>
        <div style="font-size:9.5pt; color:#9ca3af;">Lengkapi pengalaman dan pendidikan di halaman Portofolio untuk memperkaya CV ini.</div>
        @endif

    </td>
</tr>
</table>

</body>
</html>
