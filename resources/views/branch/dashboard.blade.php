<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <span class="cb-hero-badge mb-2"><i class="bi bi-shop"></i>Branch Admin</span>
                <h1 class="h4 fw-bold mb-1">{{ $branch->name }}</h1>
                <div class="small" style="color: #d4d4d8">ภาพรวมรถ ผู้ตรวจ และผลการตรวจสภาพรถประจำสาขา</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('branch.vehicles') }}" class="btn cb-btn-hero-ghost btn-touch px-3">
                    <i class="bi bi-car-front"></i>จัดการรถ
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-primary btn-touch px-3">
                    <i class="bi bi-people"></i>จัดการผู้ตรวจ
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="รถที่เปิดใช้งาน" :value="number_format($activeVehicles)" hint="คัน" icon="bi-car-front" color="primary" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="ยังไม่ตรวจวันนี้" :value="number_format($uncheckedToday)" hint="จากรถที่เปิดใช้งาน" icon="bi-exclamation-circle" :color="$uncheckedToday > 0 ? 'warning' : 'success'" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="ผู้ตรวจที่เปิดใช้งาน" :value="number_format($inspectorCount)" hint="คน" icon="bi-people" color="dark" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="การตรวจวันนี้" :value="number_format($todayCount)" hint="ครั้ง" icon="bi-clipboard-check" color="success" />
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">การตรวจล่าสุดของสาขา</h2>
            <a href="{{ route('inspections.index') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>วัน-เวลา</th>
                        <th>รถ</th>
                        <th>แบบฟอร์ม</th>
                        <th>ผู้ตรวจ</th>
                        <th class="text-end">เลขไมล์</th>
                        <th class="text-center">ผลตรวจ</th>
                        <th class="text-end">รายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentInspections as $row)
                        <tr>
                            <td class="text-nowrap small text-muted">{{ $row->inspected_at->format('d/m/Y H:i') }}</td>
                            <td class="text-nowrap"><span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span></td>
                            <td class="fw-medium">{{ $row->form_name }}</td>
                            <td>{{ $row->user?->name ?? '-' }}</td>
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
                            <td colspan="7"><x-ui.empty icon="bi-clipboard-x" message="ยังไม่มีประวัติการตรวจในสาขานี้" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($recentInspections as $row)
                <a href="{{ route('inspections.show', $row) }}" class="cb-mobile-card cb-mobile-card-link">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span class="cb-plate-chip">{{ $row->vehicle?->plate_no ?? '-' }}</span>
                        <x-ui.result-badge :inspection="$row" />
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mt-2">
                        <div class="min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $row->form_name }}</div>
                            <div class="small text-muted mt-1 d-flex flex-wrap gap-2">
                                <span><i class="bi bi-clock me-1"></i>{{ $row->inspected_at->format('d/m/Y H:i') }}</span>
                                <span class="cb-stat-value"><i class="bi bi-speedometer2 me-1"></i>{{ number_format($row->mileage) }} กม.</span>
                                @if ($row->user)
                                    <span><i class="bi bi-person me-1"></i>{{ $row->user->name }}</span>
                                @endif
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
                    </div>
                </a>
            @empty
                <x-ui.empty icon="bi-clipboard-x" message="ยังไม่มีประวัติการตรวจในสาขานี้" />
            @endforelse
        </div>
    </div>
</x-app-layout>
