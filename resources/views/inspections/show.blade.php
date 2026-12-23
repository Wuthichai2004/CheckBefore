<x-app-layout>
    <x-ui.page-header
        :title="'ผลตรวจ #'.$inspection->id.' - '.$inspection->form_name"
        :subtitle="'ตรวจเมื่อ '.$inspection->inspected_at->format('d/m/Y H:i').' น.'"
        icon="bi-clipboard-check"
    >
        <x-slot:actions>
            <a href="{{ auth()->user()->hasRole('super-admin') ? route('admin.dashboard') : route('inspections.index') }}" class="btn btn-light btn-touch px-3">
                <i class="bi bi-arrow-left"></i>กลับ
            </a>
            <a href="{{ route('inspections.print', $inspection) }}" target="_blank" rel="opener" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-printer"></i>พิมพ์ผลตรวจ
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="card mb-3">
        <div class="card-body p-3 p-lg-4">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="small text-muted mb-1">โรงเรียน / สาขา</div>
                    <div class="fw-semibold">{{ $inspection->school?->name }}</div>
                    <div class="small text-muted">{{ $inspection->branch?->name }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted mb-1">รถที่ตรวจ</div>
                    <div class="mb-1"><span class="cb-plate-chip">{{ $inspection->vehicle?->plate_no ?? '-' }}</span></div>
                    <div class="small text-muted">{{ $inspection->vehicle?->province }} · {{ $inspection->vehicle?->vehicle_type }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted mb-1">ผู้ตรวจ / เลขไมล์</div>
                    <div class="fw-semibold">{{ $inspection->user?->name ?? '-' }}</div>
                    <div class="small text-muted cb-stat-value">เลขไมล์ {{ number_format($inspection->mileage) }} กม.</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted mb-1">สรุปผล</div>
                    <div class="mb-1"><x-ui.result-badge :inspection="$inspection" /></div>
                    <div class="small text-muted cb-stat-value">ผ่าน {{ $inspection->pass_count }} / ไม่ผ่าน {{ $inspection->fail_count }}</div>
                </div>
                @if ($inspection->note)
                    <div class="col-12 pt-3 border-top">
                        <div class="small text-muted mb-1">หมายเหตุภาพรวม</div>
                        <div>{{ $inspection->note }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @foreach ($groups as $categoryName => $answers)
        <div class="card overflow-hidden mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0 text-dark">{{ $categoryName }}</h2>
                <span class="badge rounded-pill bg-light text-muted border cb-stat-value">{{ $answers->count() }} ข้อ</span>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($answers as $answer)
                    <div class="list-group-item py-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold">{{ $answer->item_title }}</div>
                                @if ($answer->note)
                                    <div class="small text-muted mt-1">
                                        <i class="bi bi-chat-left-text me-1"></i>หมายเหตุ: {{ $answer->note }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-shrink-0">
                                @if ($answer->result === 'pass')
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1"></i>ผ่าน
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 fw-semibold">
                                        <i class="bi bi-x-circle-fill me-1"></i>ไม่ผ่าน
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($answer->photoUrl())
                            <div class="mt-2">
                                <img src="{{ $answer->photoUrl() }}" data-lightbox class="thumb" alt="รูปแนบ {{ $answer->item_title }}">
                                <div class="small text-muted mt-1">แตะที่รูปเพื่อดูขนาดใหญ่</div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</x-app-layout>
