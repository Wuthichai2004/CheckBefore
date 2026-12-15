@props(['active' => true])

@if ($active)
    <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-semibold">
        <i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>เปิดใช้งาน
    </span>
@else
    <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1 fw-semibold">
        <i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>ปิดใช้งาน
    </span>
@endif
