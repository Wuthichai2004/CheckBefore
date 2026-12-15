<div>
    <x-ui.page-header
        :title="$isInspector ? 'ประวัติการตรวจของฉัน' : 'ประวัติการตรวจสภาพรถ'"
        :subtitle="$isSchoolAdmin ? 'ดูประวัติทุกสาขาในโรงเรียน กรองตามสาขา ฟอร์ม และช่วงวันที่' : 'รายการตรวจย้อนหลัง กดดูรายละเอียดและพิมพ์ได้'"
        icon="bi-clock-history"
    >
        @if ($isInspector)
            <x-slot:actions>
                <a href="{{ route('inspector.forms') }}" class="btn btn-primary btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-plus-lg me-1"></i>เริ่มตรวจรถ
                </a>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                @if ($isSchoolAdmin)
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">สาขา</label>
                        <select wire:model.live="branchId" class="form-select">
                            <option value="">ทุกสาขา</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="{{ $isSchoolAdmin ? 'col-md-3' : 'col-md-4' }}">
                    <label class="form-label small fw-semibold mb-1">แบบฟอร์ม</label>
                    <select wire:model.live="formId" class="form-select">
                        <option value="">ทุกแบบฟอร์ม</option>
                        @foreach ($forms as $form)
                            <option value="{{ $form->id }}">{{ $form->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">ตั้งแต่วันที่</label>
                    <input wire:model.live="dateFrom" type="date" class="form-control">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">ถึงวันที่</label>
                    <input wire:model.live="dateTo" type="date" class="form-control">
                </div>

                <div class="col-md-2">
                    <button wire:click="clearFilters" type="button" class="btn btn-light w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>ล้างตัวกรอง
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>วัน-เวลา</th>
                        @if ($isSchoolAdmin)
                            <th>สาขา</th>
                        @endif
                        <th>รถ</th>
                        <th>แบบฟอร์ม</th>
                        @if (! $isInspector)
                            <th>ผู้ตรวจ</th>
                        @endif
                        <th class="text-end">เลขไมล์</th>
                        <th class="text-center">ผลตรวจ</th>
                        <th class="text-end">รายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inspections as $row)
                        <tr>
                            <td class="text-nowrap small text-muted">{{ $row->inspected_at->format('d/m/Y H:i') }}</td>
                            @if ($isSchoolAdmin)
                                <td>{{ $row->branch?->name ?? '-' }}</td>
                            @endif
                            <td class="text-nowrap">
                                <span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span>
                                <span class="small text-muted ms-1">{{ $row->vehicle?->province }}</span>
                            </td>
                            <td class="fw-medium">{{ $row->form_name }}</td>
                            @if (! $isInspector)
                                <td>{{ $row->user?->name ?? '-' }}</td>
                            @endif
                            <td class="text-end cb-stat-value">{{ number_format($row->mileage) }}</td>
                            <td class="text-center"><x-ui.result-badge :inspection="$row" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('inspections.show', $row) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>ดูรายละเอียด
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"><x-ui.empty icon="bi-clipboard-x" message="ไม่พบประวัติการตรวจตามเงื่อนไขที่เลือก" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($inspections as $row)
                <a href="{{ route('inspections.show', $row) }}" class="cb-mobile-card d-block text-decoration-none text-reset">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span>
                        <x-ui.result-badge :inspection="$row" />
                    </div>
                    <div class="fw-semibold small mt-2">{{ $row->form_name }}</div>
                    <div class="small text-muted mt-1 d-flex flex-wrap gap-2">
                        <span><i class="bi bi-clock me-1"></i>{{ $row->inspected_at->format('d/m/Y H:i') }}</span>
                        <span><i class="bi bi-speedometer2 me-1"></i>{{ number_format($row->mileage) }} กม.</span>
                        @if ($isSchoolAdmin && $row->branch)
                            <span><i class="bi bi-shop me-1"></i>{{ $row->branch->name }}</span>
                        @endif
                        @if (! $isInspector && $row->user)
                            <span><i class="bi bi-person me-1"></i>{{ $row->user->name }}</span>
                        @endif
                    </div>
                </a>
            @empty
                <x-ui.empty icon="bi-clipboard-x" message="ไม่พบประวัติการตรวจตามเงื่อนไขที่เลือก" />
            @endforelse
        </div>

        @if ($inspections->hasPages())
            <div class="card-footer bg-white">{{ $inspections->links() }}</div>
        @endif
    </div>
</div>
