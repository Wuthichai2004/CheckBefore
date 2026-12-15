<x-app-layout>
    <div class="cb-hero-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative">
            <div>
                <div class="small text-uppercase fw-semibold mb-1" style="color: #ffb07c; letter-spacing: .05em">Super Admin</div>
                <h1 class="h4 fw-bold mb-1">ภาพรวมแพลตฟอร์ม Check Before</h1>
                <div class="small" style="color: #d4d4d8">จัดการโรงเรียนสอนขับรถ บัญชีผู้ดูแล และแบบฟอร์มกลางทั้งหมด</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.schools') }}" class="btn btn-primary btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-building me-1"></i>จัดการโรงเรียน
                </a>
                <a href="{{ route('forms.create') }}" class="btn btn-light btn-touch d-inline-flex align-items-center px-3">
                    <i class="bi bi-plus-lg me-1"></i>สร้างฟอร์มกลาง
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="โรงเรียนทั้งหมด" :value="$schoolCount" :hint="'เปิดใช้งาน '.$activeSchoolCount.' แห่ง'" icon="bi-building" color="primary" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="สาขา / รถทั้งหมด" :value="$branchCount.' / '.$vehicleCount" hint="สาขา / คัน" icon="bi-car-front" color="info" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="แบบฟอร์มกลาง" :value="$centralFormCount" hint="ใช้ร่วมกันทุกโรงเรียน" icon="bi-ui-checks" color="warning" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="การตรวจวันนี้" :value="$inspectionToday" :hint="'เดือนนี้ '.$inspectionMonth.' ครั้ง'" icon="bi-clipboard-check" color="success" />
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">ภาพรวมแยกตามโรงเรียน</h2>
            <a href="{{ route('admin.schools') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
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
                            <td class="text-center">{{ $school->branches_count }}</td>
                            <td class="text-center">{{ $school->vehicles_count }}</td>
                            <td class="text-center">{{ $school->users_count }}</td>
                            <td class="text-center fw-semibold">{{ $school->inspections_count }}</td>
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
    </div>
</x-app-layout>
