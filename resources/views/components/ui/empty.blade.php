@props(['icon' => 'bi-inbox', 'message' => 'ยังไม่มีข้อมูล'])

<div class="text-center text-muted py-5">
    <i class="bi {{ $icon }} display-6 d-block mb-2 opacity-50"></i>
    <div>{{ $message }}</div>
    {{ $slot }}
</div>
