<div>
    @php
        $showBranch = $isSchoolAdmin || $isSuperAdmin;
        $colspan = 6 + ($isSuperAdmin ? 1 : 0) + ($showBranch ? 1 : 0) + (! $isInspector ? 1 : 0);
        $subtitle = match (true) {
            $isSuperAdmin => 'ดูประวัติการตรวจของทุกโรงเรียน กรองตามโรงเรียน สาขา ฟอร์ม และช่วงวันที่',
            $isSchoolAdmin => 'ดูประวัติทุกสาขาในโรงเรียน กรองตามสาขา ฟอร์ม และช่วงวันที่',
            default => 'รายการตรวจย้อนหลัง กดดูรายละเอียดและพิมพ์ได้',
        };
    @endphp

    <x-ui.page-header
        :title="$isInspector ? 'ประวัติการตรวจของฉัน' : 'ประวัติการตรวจสภาพรถ'"
        :subtitle="$subtitle"
        icon="bi-clock-history"
    >
        @if ($isInspector)
            <x-slot:actions>
                <a href="{{ route('inspector.forms') }}" class="btn btn-primary btn-touch px-3">
                    <i class="bi bi-plus-lg"></i>เริ่มตรวจรถ
                </a>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                @if ($isSuperAdmin)
                    <div class="col-md-6 col-xl-2">
                        <label for="historySchool" class="form-label small fw-semibold mb-1">โรงเรียน</label>
                        <select id="historySchool" wire:model.live="schoolId" class="form-select">
                            <option value="">ทุกโรงเรียน</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if ($showBranch)
                    <div class="{{ $isSuperAdmin ? 'col-md-6 col-xl-2' : 'col-md-6 col-xl-3' }}">
                        <label for="historyBranch" class="form-label small fw-semibold mb-1">สาขา</label>
                        <select id="historyBranch" wire:model.live="branchId" class="form-select">
                            <option value="">ทุกสาขา</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="{{ $isSuperAdmin ? 'col-md-6 col-xl-2' : ($isSchoolAdmin ? 'col-md-6 col-xl-3' : 'col-12 col-md-4') }}">
                    <label for="historyForm" class="form-label small fw-semibold mb-1">แบบฟอร์ม</label>
                    <select id="historyForm" wire:model.live="formId" class="form-select">
                        <option value="">ทุกแบบฟอร์ม</option>
                        @foreach ($forms as $form)
                            <option value="{{ $form->id }}">{{ $form->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="{{ $showBranch ? 'col-6 col-md-4 col-xl-2' : 'col-6 col-md-3' }}">
                    <label for="historyDateFrom" class="form-label small fw-semibold mb-1">ตั้งแต่วันที่</label>
                    <input id="historyDateFrom" wire:model.live="dateFrom" type="date" class="form-control">
                </div>

                <div class="{{ $showBranch ? 'col-6 col-md-4 col-xl-2' : 'col-6 col-md-3' }}">
                    <label for="historyDateTo" class="form-label small fw-semibold mb-1">ถึงวันที่</label>
                    <input id="historyDateTo" wire:model.live="dateTo" type="date" class="form-control">
                </div>

                <div class="{{ $showBranch ? 'col-12 col-md-4 col-xl-2' : 'col-12 col-md-2' }}">
                    <button wire:click="clearFilters" wire:loading.attr="disabled" wire:target="clearFilters" type="button" class="btn btn-light w-100">
                        <span wire:loading.remove wire:target="clearFilters"><i class="bi bi-arrow-counterclockwise me-1"></i>ล้างตัวกรอง</span>
                        <span wire:loading wire:target="clearFilters"><span class="spinner-border spinner-border-sm me-1"></span>กำลังล้าง...</span>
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
                        @if ($isSuperAdmin)
                            <th>โรงเรียน</th>
                        @endif
                        @if ($showBranch)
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
                        @php
                            $isMoto = $row->vehicle && str_starts_with((string) $row->vehicle->vehicle_type, 'รถจักรยานยนต์');
                        @endphp
                        <tr>
                            <td class="text-nowrap small text-muted">{{ $row->inspected_at->format('d/m/Y H:i') }}</td>
                            @if ($isSuperAdmin)
                                <td>{{ $row->school?->name ?? '-' }}</td>
                            @endif
                            @if ($showBranch)
                                <td>{{ $row->branch?->name ?? '-' }}</td>
                            @endif
                            <td class="text-nowrap">
                                <span class="cb-plate-chip">
                                    @if ($row->vehicle)
                                        <i class="bi {{ $isMoto ? 'cb-icon-moto' : 'bi-car-front-fill' }} text-muted"></i>
                                    @endif
                                    {{ $row->vehicle?->plate_no ?? '-' }}
                                </span>
                                @if ($row->vehicle?->province)
                                    <span class="small text-muted ms-1">{{ $row->vehicle->province }}</span>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $row->form_name }}</td>
                            @if (! $isInspector)
                                <td>{{ $row->user?->name ?? '-' }}</td>
                            @endif
                            <td class="text-end cb-stat-value text-nowrap">{{ number_format($row->mileage) }} กม.</td>
                            <td class="text-center"><x-ui.result-badge :inspection="$row" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('inspections.show', $row) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>ดูรายละเอียด
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colspan }}"><x-ui.empty icon="bi-clipboard-x" message="ไม่พบประวัติการตรวจตามเงื่อนไขที่เลือก" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($inspections as $row)
                @php
                    $isMoto = $row->vehicle && str_starts_with((string) $row->vehicle->vehicle_type, 'รถจักรยานยนต์');
                @endphp
                <a href="{{ route('inspections.show', $row) }}" class="cb-mobile-card cb-mobile-card-link">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span class="cb-plate-chip">
                            @if ($row->vehicle)
                                <i class="bi {{ $isMoto ? 'cb-icon-moto' : 'bi-car-front-fill' }} text-muted"></i>
                            @endif
                            {{ $row->vehicle?->plate_no ?? '-' }}
                        </span>
                        <x-ui.result-badge :inspection="$row" />
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mt-2">
                        <div class="min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $row->form_name }}</div>
                            <div class="small text-muted mt-1 d-flex flex-wrap gap-2">
                                <span><i class="bi bi-clock me-1"></i>{{ $row->inspected_at->format('d/m/Y H:i') }}</span>
                                <span class="cb-stat-value"><i class="bi bi-speedometer2 me-1"></i>{{ number_format($row->mileage) }} กม.</span>
                                @if ($isSuperAdmin && $row->school)
                                    <span><i class="bi bi-building me-1"></i>{{ $row->school->name }}</span>
                                @endif
                                @if ($showBranch && $row->branch)
                                    <span><i class="bi bi-shop me-1"></i>{{ $row->branch->name }}</span>
                                @endif
                                @if (! $isInspector && $row->user)
                                    <span><i class="bi bi-person me-1"></i>{{ $row->user->name }}</span>
                                @endif
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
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
