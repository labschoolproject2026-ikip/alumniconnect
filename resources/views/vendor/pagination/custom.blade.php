@if ($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">

    <div style="font-size:11px;color:#94A3B8">
        Menampilkan <strong style="color:#0F172A">{{ $paginator->firstItem() }}</strong>–<strong style="color:#0F172A">{{ $paginator->lastItem() }}</strong>
        dari <strong style="color:#0F172A">{{ $paginator->total() }}</strong> data
    </div>

    <div style="display:flex;align-items:center;gap:4px;flex-wrap:wrap">

        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <span style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;
                         color:#CBD5E1;background:#F8FAFC;border:1px solid #E2E8F0;cursor:not-allowed;
                         white-space:nowrap">← Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;
                      color:#334155;background:#fff;border:1px solid #E2E8F0;text-decoration:none;
                      white-space:nowrap">← Prev</a>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:6px 6px;font-size:12px;color:#94A3B8">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:6px 11px;border-radius:8px;font-size:12px;font-weight:700;
                                     color:#fff;background:#0F2744;border:1px solid #0F2744;
                                     min-width:32px;text-align:center">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           style="padding:6px 11px;border-radius:8px;font-size:12px;font-weight:600;
                                  color:#334155;background:#fff;border:1px solid #E2E8F0;text-decoration:none;
                                  min-width:32px;text-align:center">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;
                      color:#334155;background:#fff;border:1px solid #E2E8F0;text-decoration:none;
                      white-space:nowrap">Next →</a>
        @else
            <span style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;
                         color:#CBD5E1;background:#F8FAFC;border:1px solid #E2E8F0;cursor:not-allowed;
                         white-space:nowrap">Next →</span>
        @endif

    </div>
</div>
@endif
