<x-app-layout>
    <x-ui.page-header
        title="เลือกแบบฟอร์มตรวจ"
        :subtitle="$branch ? 'แบบฟอร์มที่เปิดใช้งานสำหรับ '.$branch->name : 'ไม่พบสาขาที่สังกัด'"
        icon="bi-clipboard-check"
    >
        <x-slot:actions>
            <a href="{{ route('inspections.index') }}" class="btn btn-light btn-touch d-inline-flex align-items-center px-3">
                <i class="bi bi-clock-history me-1"></i>ประวัติการตรวจของฉัน
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3">
        @forelse ($forms as $form)
            <div class="col-md-6 col-lg-4">
                <div class="card cb-card-interactive h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <span class="cb-header-icon">
                                <i class="bi {{ $form->vehicleTypeIcon() }}"></i>
                            </span>
                            <div class="d-flex flex-wrap justify-content-end gap-1">
                                @if ($form->isCentral())
                                    <span class="badge rounded-pill bg-info-subtle text-info-emphasis">แบบฟอร์มกลาง</span>
                                @else
                                    <span class="badge rounded-pill bg-primary-subtle text-primary">ฟอร์มโรงเรียน</span>
                                @endif
                                @if ($form->vehicle_type)
                                    <span class="badge rounded-pill bg-light text-dark border">{{ $form->vehicle_type }}</span>
                                @endif
                            </div>
                        </div>

                        <h2 class="h5 fw-bold mb-1">{{ $form->name }}</h2>
                        @if ($form->description)
                            <p class="text-muted small mb-3">{{ $form->description }}</p>
                        @endif

                        <div class="small text-muted mt-auto pt-3 border-top mb-3 d-flex justify-content-between">
                            <span><i class="bi bi-folder me-1"></i>{{ $form->categories_count }} หมวดหมู่</span>
                            <span><i class="bi bi-list-check me-1"></i>{{ $form->items_count }} ข้อตรวจ</span>
                        </div>

                        <div class="d-grid">
                            <a href="{{ route('inspector.inspect', $form) }}" class="btn btn-primary btn-lg btn-touch fw-semibold">
                                <i class="bi bi-play-fill me-1"></i>เริ่มตรวจรถ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <x-ui.empty icon="bi-clipboard-x" message="ยังไม่มีแบบฟอร์มที่เปิดให้ใช้งานในสาขานี้ กรุณาติดต่อผู้ดูแลโรงเรียน" />
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</x-app-layout>
