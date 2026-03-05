@if ($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;padding:20px 0;">
    <div style="font-size:13px;color:var(--text-muted);">
        عرض {{ $paginator->firstItem() }} إلى {{ $paginator->lastItem() }} من {{ $paginator->total() }} نتيجة
    </div>
    <div style="display:flex;gap:6px;">
        @if ($paginator->onFirstPage())
            <span style="padding:8px 14px;border-radius:8px;background:var(--surface-3);color:var(--text-dim);font-size:13px;font-weight:600;">السابق</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="padding:8px 14px;border-radius:8px;background:var(--surface-3);color:var(--text);font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;">السابق</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:8px 14px;color:var(--text-dim);">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:8px 14px;border-radius:8px;background:var(--accent);color:#fff;font-size:13px;font-weight:700;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:8px 14px;border-radius:8px;background:var(--surface-3);color:var(--text);font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="padding:8px 14px;border-radius:8px;background:var(--surface-3);color:var(--text);font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;">التالي</a>
        @else
            <span style="padding:8px 14px;border-radius:8px;background:var(--surface-3);color:var(--text-dim);font-size:13px;font-weight:600;">التالي</span>
        @endif
    </div>
</div>
@endif
