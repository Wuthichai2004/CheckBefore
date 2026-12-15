@props(['label', 'value', 'icon' => 'bi-bar-chart', 'color' => 'primary', 'hint' => null])

<div class="card cb-stat-card h-100">
    <div class="card-body d-flex align-items-center gap-3 p-3 p-lg-4">
        <span class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi {{ $icon }}"></i></span>
        <div class="min-w-0">
            <div class="text-muted small fw-medium text-truncate">{{ $label }}</div>
            <div class="fs-4 fw-bold lh-sm cb-stat-value mt-1">{{ $value }}</div>
            @if ($hint)
                <div class="small text-muted text-truncate mt-1" style="font-size: .78rem">{{ $hint }}</div>
            @endif
        </div>
    </div>
</div>
