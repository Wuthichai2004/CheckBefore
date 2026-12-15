<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <div class="small text-uppercase fw-semibold mb-1" style="color: #ffb07c; letter-spacing: .05em">Branch Admin</div>
                <h1 class="h4 fw-bold mb-1">{{ $branch->name }}</h1>
                <div class="small" style="color: #d4d4d8">ภาพรวมรถ ผู้ตรวจ และผลการตรวจสภาพรถประจำสาขา</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('branch.vehicles') }}" class="btn btn-light btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-car-front me-1"></i>จัดการรถ
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-primary btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-people me-1"></i>จัดการผู้ตรวจ
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="รถที่เปิดใช้งาน" :value="$activeVehicles" hint="คัน" icon="bi-car-front" color="primary" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="ยังไม่ตรวจวันนี้" :value="$uncheckedToday" hint="จากรถที่เปิดใช้งาน" icon="bi-exclamation-circle" color="warning" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="ผู้ตรวจที่เปิดใช้งาน" :value="$inspectorCount" hint="คน" icon="bi-people" color="info" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="การตรวจวันนี้" :value="$todayCount" hint="ครั้ง" icon="bi-clipboard-check" color="success" />
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">การตรวจล่าสุดของสาขา</h2>
            <a href="{{ route('inspections.index') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>วัน-เวลา</th>
                        <th>รถ</th>
                        <th>แบบฟอร์ม</th>
                        <th>ผู้ตรวจ</th>
                        <th class="text-end">เลขไมล์</th>
                        <th class="text-center">ผลตรวจ</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentInspections as $row)
                        <tr>
                            <td class="text-nowrap small text-muted">{{ $row->inspected_at->format('d/m/Y H:i') }}</td>
                            <td class="text-nowrap"><span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span></td>
                            <td class="fw-medium">{{ $row->form_name }}</td>
                            <td>{{ $row->user?->name ?? '-' }}</td>
                            <td class="text-end cb-stat-value">{{ number_format($row->mileage) }}</td>
                            <td class="text-center"><x-ui.result-badge :inspection="$row" /></td>
                            <td class="text-end">
                                <a href="{{ route('inspections.show', $row) }}" class="btn btn-sm btn-outline-primary">ดูรายละเอียด</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-ui.empty icon="bi-clipboard-x" message="ยังไม่มีประวัติการตรวจในสาขานี้" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
