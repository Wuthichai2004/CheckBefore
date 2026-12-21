<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <span class="cb-hero-badge mb-2"><i class="bi bi-clipboard-check"></i>ผู้ตรวจ</span>
                <h1 class="h4 fw-bold mb-1">เลือกแบบฟอร์มตรวจ</h1>
                <div class="small" style="color: #d4d4d8">
                    {{ $branch ? 'แบบฟอร์มที่เปิดใช้งานสำหรับ '.$branch->name : 'ไม่พบสาขาที่สังกัด' }}
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('inspections.index') }}" class="btn cb-btn-hero-ghost btn-touch px-3">
                    <i class="bi bi-clock-history"></i>ประวัติการตรวจของฉัน
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($forms as $form)
            <div class="col-md-6 col-lg-4">
                <div class="card cb-card-interactive h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <span class="cb-vehicle-icon">
                                <i class="bi {{ $form->vehicleTypeIcon() }}"></i>
                            </span>
                            <div class="d-flex flex-wrap justify-content-end gap-1">
                                @if ($form->isCentral())
                                    <span class="badge rounded-pill cb-badge-central">
                                        <i class="bi bi-globe2 me-1"></i>แบบฟอร์มกลาง
                                    </span>
                                @else
                                    <span class="badge rounded-pill cb-badge-school">
                                        <i class="bi bi-building me-1"></i>ฟอร์มโรงเรียน
                                    </span>
                                @endif
                                @if ($form->vehicle_type)
                                    <span class="badge rounded-pill bg-light text-dark border">{{ $form->vehicle_type }}</span>
                                @endif
                            </div>
                        </div>

                        <h2 class="h5 fw-bold {{ $form->description ? 'mb-1' : 'mb-3' }}">{{ $form->name }}</h2>
                        @if ($form->description)
                            <p class="text-muted small mb-3">{{ $form->description }}</p>
                        @endif

                        <div class="small text-muted mt-auto pt-3 border-top mb-3 d-flex justify-content-between cb-stat-value">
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
