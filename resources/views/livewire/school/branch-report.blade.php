<div>
    <x-ui.page-header
        title="รายงานรายสาขา"
        subtitle="แสดงแบบฟอร์มที่สาขาใช้งาน รายชื่อผู้ตรวจ และจำนวนครั้งที่แต่ละคนตรวจ"
        icon="bi-bar-chart"
    />

    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-4">
                    <label class="form-label small fw-semibold mb-1">ตั้งแต่วันที่</label>
                    <input wire:model.live="dateFrom" type="date" class="form-control">
                </div>
                <div class="col-6 col-md-4">
                    <label class="form-label small fw-semibold mb-1">ถึงวันที่</label>
                    <input wire:model.live="dateTo" type="date" class="form-control">
                </div>
                <div class="col-md-4">
                    @if ($dateFrom !== '' || $dateTo !== '')
                        <button wire:click="clearFilters" type="button" class="btn btn-outline-secondary w-100">
                            ล้างตัวกรองวันที่
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @forelse ($branches as $branch)
        @php
            $inspectors = $inspectorsByBranch->get($branch->id, collect());
        @endphp
        <div class="card mb-4">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">{{ $branch->name }}</h2>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse ($branch->forms as $form)
                            <span class="badge {{ $form->isCentral() ? 'bg-info-subtle text-info-emphasis' : 'bg-primary-subtle text-primary' }}">
                                {{ $form->name }}
                            </span>
                        @empty
                            <span class="small text-muted">ยังไม่ได้กำหนดแบบฟอร์ม</span>
                        @endforelse
                    </div>
                </div>
                <div class="text-end">
                    <div class="small text-muted">รวมจำนวนตรวจ</div>
                    <div class="fs-5 fw-bold text-primary">{{ $inspectors->sum('inspections_count') }} ครั้ง</div>
                </div>
            </div>

            <div class="table-responsive">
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
                                <td><code>{{ $inspector->username }}</code></td>
                                <td class="text-center"><x-ui.status-badge :active="$inspector->is_active" /></td>
                                <td class="text-end fw-bold">{{ $inspector->inspections_count }} ครั้ง</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">ยังไม่มีผู้ตรวจในสาขานี้</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
