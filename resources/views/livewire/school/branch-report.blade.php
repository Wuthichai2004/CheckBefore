<div>
    <x-ui.page-header
        title="รายงานรายสาขา"
        subtitle="แสดงแบบฟอร์มที่สาขาใช้งาน รายชื่อผู้ตรวจ และจำนวนครั้งที่แต่ละคนตรวจ"
        icon="bi-bar-chart"
    />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-4">
                    <label for="reportDateFrom" class="form-label small fw-semibold mb-1">ตั้งแต่วันที่</label>
                    <input id="reportDateFrom" wire:model.live="dateFrom" type="date" class="form-control">
                </div>
                <div class="col-6 col-md-4">
                    <label for="reportDateTo" class="form-label small fw-semibold mb-1">ถึงวันที่</label>
                    <input id="reportDateTo" wire:model.live="dateTo" type="date" class="form-control">
                </div>
                <div class="col-12 col-md-4">
                    <button wire:click="clearFilters" wire:loading.attr="disabled" wire:target="clearFilters"
                            type="button" class="btn btn-light w-100" @disabled($dateFrom === '' && $dateTo === '')>
                        <span wire:loading.remove wire:target="clearFilters"><i class="bi bi-arrow-counterclockwise me-1"></i>ล้างตัวกรอง</span>
                        <span wire:loading wire:target="clearFilters"><span class="spinner-border spinner-border-sm me-1"></span>กำลังล้าง...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @forelse ($branches as $branch)
        @php
            $inspectors = $inspectorsByBranch->get($branch->id, collect());
            $branchTotal = $inspectors->sum('inspections_count');
        @endphp
        <div class="card overflow-hidden mb-3">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="min-w-0">
                    <h2 class="h6 fw-bold mb-1">{{ $branch->name }}</h2>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse ($branch->forms as $form)
                            <span class="badge rounded-pill {{ $form->isCentral() ? 'cb-badge-central' : 'cb-badge-school' }}">
                                <i class="bi {{ $form->isCentral() ? 'bi-globe2' : 'bi-building' }} me-1"></i>{{ $form->name }}
                            </span>
                        @empty
                            <span class="small text-muted">ยังไม่ได้กำหนดแบบฟอร์ม</span>
                        @endforelse
                    </div>
                </div>
                <div class="text-sm-end flex-shrink-0">
                    <div class="small text-muted">รวมจำนวนตรวจ</div>
                    <div class="fs-5 fw-bold text-primary cb-stat-value">{{ number_format($branchTotal) }} ครั้ง</div>
                </div>
            </div>

            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ชื่อผู้ตรวจ</th>
                            <th>Username</th>
                            <th class="text-center">สถานะ</th>
                            <th class="text-end">จำนวนครั้งที่ตรวจ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inspectors as $inspector)
                            <tr>
                                <td class="fw-semibold">{{ $inspector->name }}</td>
                                <td><span class="badge bg-light text-dark border font-monospace">{{ $inspector->username }}</span></td>
                                <td class="text-center"><x-ui.status-badge :active="$inspector->is_active" /></td>
                                <td class="text-end fw-bold cb-stat-value">{{ number_format($inspector->inspections_count) }} ครั้ง</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"><x-ui.empty icon="bi-people" message="ยังไม่มีผู้ตรวจในสาขานี้" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-md-none">
                @forelse ($inspectors as $inspector)
                    <div class="cb-mobile-card">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="min-w-0">
                                <div class="fw-bold text-truncate">{{ $inspector->name }}</div>
                                <div class="small text-muted font-monospace">{{ $inspector->username }}</div>
                            </div>
                            <x-ui.status-badge :active="$inspector->is_active" />
                        </div>
                        <div class="small text-muted mt-2">
                            จำนวนที่ตรวจ: <strong class="text-dark cb-stat-value">{{ number_format($inspector->inspections_count) }} ครั้ง</strong>
                        </div>
                    </div>
                @empty
                    <x-ui.empty icon="bi-people" message="ยังไม่มีผู้ตรวจในสาขานี้" />
                @endforelse
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body">
                <x-ui.empty icon="bi-shop" message="ยังไม่มีสาขาในโรงเรียน" />
            </div>
        </div>
    @endforelse
</div>
