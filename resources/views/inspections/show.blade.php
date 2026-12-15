<x-app-layout>
    <x-ui.page-header
        :title="'ผลตรวจ #'.$inspection->id.' - '.$inspection->form_name"
        :subtitle="'ตรวจเมื่อ '.$inspection->inspected_at->format('d/m/Y H:i').' น.'"
        icon="bi-clipboard-check"
    >
        <x-slot:actions>
            <a href="{{ auth()->user()->hasRole('super-admin') ? route('admin.dashboard') : route('inspections.index') }}" class="btn btn-light btn-touch d-inline-flex align-items-center">
                <i class="bi bi-arrow-left me-1"></i>กลับ
            </a>
            <a href="{{ route('inspections.print', $inspection) }}" target="_blank" class="btn btn-primary btn-touch d-inline-flex align-items-center">
                <i class="bi bi-printer me-1"></i>พิมพ์ผลตรวจ
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="small text-muted">โรงเรียน / สาขา</div>
                    <div class="fw-semibold">{{ $inspection->school?->name }}</div>
                    <div class="small text-muted">{{ $inspection->branch?->name }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted">รถที่ตรวจ</div>
                    <div class="fw-semibold">{{ $inspection->vehicle?->label() ?? '-' }}</div>
                    <div class="small text-muted">{{ $inspection->vehicle?->vehicle_type }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted">ผู้ตรวจ / เลขไมล์</div>
                    <div class="fw-semibold">{{ $inspection->user?->name ?? '-' }}</div>
                    <div class="small text-muted">เลขไมล์ {{ number_format($inspection->mileage) }} กม.</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted">สรุปผล</div>
                    <div class="mb-1"><x-ui.result-badge :inspection="$inspection" /></div>
                    <div class="small text-muted">ผ่าน {{ $inspection->pass_count }} / ไม่ผ่าน {{ $inspection->fail_count }}</div>
                </div>
                @if ($inspection->note)
                    <div class="col-12 pt-2 border-top">
                        <div class="small text-muted">หมายเหตุภาพรวม</div>
                        <div>{{ $inspection->note }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @foreach ($groups as $categoryName => $answers)
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0 text-primary">{{ $categoryName }}</h2>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($answers as $answer)
                    <div class="list-group-item py-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $answer->item_title }}</div>
                                @if ($answer->note)
                                    <div class="small text-muted mt-1">
                                        <i class="bi bi-chat-left-text me-1"></i>หมายเหตุ: {{ $answer->note }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                @if ($answer->result === 'pass')
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>ผ่าน
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                        <i class="bi bi-x-circle me-1"></i>ไม่ผ่าน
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
