@props(['icon' => 'bi-inbox', 'message' => 'ยังไม่มีข้อมูล'])

<div class="text-center text-muted py-5 px-3">
    <span class="cb-empty-icon"><i class="bi {{ $icon }}"></i></span>
    <div class="fw-medium">{{ $message }}</div>
    {{ $slot }}
</div>
