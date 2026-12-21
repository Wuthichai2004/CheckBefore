@props(['label', 'value', 'icon' => 'bi-bar-chart', 'color' => 'primary', 'hint' => null])

@php
    $iconClass = match ($color) {
        'primary' => 'stat-icon-primary',
        'success' => 'stat-icon-success',
        'warning' => 'stat-icon-warning',
        default => 'stat-icon-dark',
    };
@endphp

<div class="card h-100">
    <div class="card-body d-flex align-items-center gap-3 p-3 p-lg-4">
        <span class="stat-icon {{ $iconClass }}"><i class="bi {{ $icon }}"></i></span>
        <div class="min-w-0">
            <div class="text-muted small fw-medium text-truncate">{{ $label }}</div>
            <div class="fs-4 fw-bold lh-sm cb-stat-value mt-1 text-dark">{{ $value }}</div>
            @if ($hint)
                <div class="text-muted text-truncate mt-1" style="font-size: .78rem">{{ $hint }}</div>
            @endif
        </div>
    </div>
</div>
