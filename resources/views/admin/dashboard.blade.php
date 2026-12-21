<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <span class="cb-hero-badge mb-2"><i class="bi bi-shield-check"></i>Super Admin</span>
                <h1 class="h4 fw-bold mb-1">ภาพรวมแพลตฟอร์ม Check Before</h1>
                <div class="small" style="color: #d4d4d8">จัดการโรงเรียนสอนขับรถ บัญชีผู้ดูแล และแบบฟอร์มกลางทั้งหมด</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('forms.create') }}" class="btn cb-btn-hero-ghost btn-touch px-3">
                    <i class="bi bi-plus-lg"></i>สร้างฟอร์มกลาง
                </a>
                <a href="{{ route('admin.schools') }}" class="btn btn-primary btn-touch px-3">
                    <i class="bi bi-building"></i>จัดการโรงเรียน
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="โรงเรียนทั้งหมด" :value="number_format($schoolCount)" :hint="'เปิดใช้งาน '.number_format($activeSchoolCount).' แห่ง'" icon="bi-building" color="primary" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="สาขา / รถทั้งหมด" :value="number_format($branchCount).' / '.number_format($vehicleCount)" hint="สาขา / คัน" icon="bi-car-front" color="dark" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="แบบฟอร์มกลาง" :value="number_format($centralFormCount)" hint="ใช้ร่วมกันทุกโรงเรียน" icon="bi-ui-checks" color="dark" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="การตรวจวันนี้" :value="number_format($inspectionToday)" :hint="'เดือนนี้ '.number_format($inspectionMonth).' ครั้ง'" icon="bi-clipboard-check" color="success" />
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">ภาพรวมแยกตามโรงเรียน</h2>
            <a href="{{ route('admin.schools') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>โรงเรียน</th>
                        <th class="text-center">สาขา</th>
                        <th class="text-center">รถ</th>
                        <th class="text-center">ผู้ใช้</th>
                        <th class="text-center">ตรวจทั้งหมด</th>
                        <th class="text-center">สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schools as $school)
                        <tr>
                            <td class="fw-semibold">{{ $school->name }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($school->branches_count) }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($school->vehicles_count) }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($school->users_count) }}</td>
                            <td class="text-center fw-semibold cb-stat-value">{{ number_format($school->inspections_count) }}</td>
                            <td class="text-center"><x-ui.status-badge :active="$school->is_active" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-ui.empty icon="bi-building" message="ยังไม่มีโรงเรียนในระบบ" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($schools as $school)
                <div class="cb-mobile-card">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="fw-bold">{{ $school->name }}</div>
                        <x-ui.status-badge :active="$school->is_active" />
                    </div>
                    <div class="d-flex flex-wrap gap-3 small text-muted cb-stat-value">
                        <span><i class="bi bi-shop me-1"></i>{{ number_format($school->branches_count) }} สาขา</span>
                        <span><i class="bi bi-car-front me-1"></i>{{ number_format($school->vehicles_count) }} รถ</span>
                        <span><i class="bi bi-people me-1"></i>{{ number_format($school->users_count) }} ผู้ใช้</span>
                        <span><i class="bi bi-clipboard-check me-1"></i>{{ number_format($school->inspections_count) }} ครั้ง</span>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="bi-building" message="ยังไม่มีโรงเรียนในระบบ" />
            @endforelse
        </div>
    </div>
</x-app-layout>
