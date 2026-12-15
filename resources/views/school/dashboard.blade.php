<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <div class="small text-uppercase fw-semibold mb-1" style="color: #ffb07c; letter-spacing: .05em">School Admin</div>
                <h1 class="h4 fw-bold mb-1">{{ $school->name }}</h1>
                <div class="small" style="color: #d4d4d8">ภาพรวมสาขา รถ แบบฟอร์ม และประวัติการตรวจของโรงเรียน</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('school.reports') }}" class="btn btn-light btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-bar-chart me-1"></i>รายงานรายสาขา
                </a>
                <a href="{{ route('inspections.index') }}" class="btn btn-primary btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-clock-history me-1"></i>ประวัติการตรวจ
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="สาขาทั้งหมด" :value="$branchCount" :hint="'เปิดใช้งาน '.$activeBranchCount.' สาขา'" icon="bi-shop" color="primary" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="รถที่เปิดใช้งาน" :value="$vehicleCount" :hint="'ผู้ตรวจ '.$inspectorCount.' คน'" icon="bi-car-front" color="info" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="แบบฟอร์มที่พร้อมใช้" :value="$formCount" hint="รวมฟอร์มกลางและโรงเรียน" icon="bi-ui-checks" color="warning" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="การตรวจวันนี้" :value="$todayCount" :hint="'เดือนนี้ '.$monthCount.' ครั้ง'" icon="bi-clipboard-check" color="success" />
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">การตรวจล่าสุดของโรงเรียน</h2>
            <a href="{{ route('inspections.index') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>วัน-เวลา</th>
                        <th>สาขา</th>
                        <th>รถ</th>
                        <th>แบบฟอร์ม</th>
                        <th>ผู้ตรวจ</th>
                        <th class="text-center">ผลตรวจ</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentInspections as $row)
                        <tr>
                            <td class="text-nowrap small text-muted">{{ $row->inspected_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $row->branch?->name ?? '-' }}</td>
                            <td class="text-nowrap"><span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span></td>
                            <td class="fw-medium">{{ $row->form_name }}</td>
                            <td>{{ $row->user?->name ?? '-' }}</td>
                            <td class="text-center"><x-ui.result-badge :inspection="$row" /></td>
                            <td class="text-end">
                                <a href="{{ route('inspections.show', $row) }}" class="btn btn-sm btn-outline-primary">ดูรายละเอียด</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-ui.empty icon="bi-clipboard-x" message="ยังไม่มีประวัติการตรวจ" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
