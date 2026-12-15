@props(['inspection'])

@if ($inspection->fail_count === 0)
    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
        <i class="bi bi-check-circle-fill me-1"></i>ผ่านทุกข้อ
    </span>
@else
    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>ไม่ผ่าน {{ $inspection->fail_count }} ข้อ
    </span>
@endif
