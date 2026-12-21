@props(['title', 'subtitle' => null, 'icon' => null])

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 mb-lg-4">
    <div class="d-flex align-items-center gap-3 min-w-0">
        @if ($icon)
            <span class="cb-header-icon"><i class="bi {{ $icon }}"></i></span>
        @endif
        <div class="min-w-0">
            <h1 class="h4 fw-bold mb-0 lh-sm">{{ $title }}</h1>
            @if ($subtitle)
                <div class="text-muted small mt-1">{{ $subtitle }}</div>
            @endif
        </div>
    </div>
    @if (isset($actions))
        <div class="d-flex flex-wrap align-items-center gap-2">{{ $actions }}</div>
    @endif
</div>
