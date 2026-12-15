<div>
    <x-ui.page-header title="จัดการโรงเรียน" subtitle="สร้าง แก้ไข และเปิด/ปิดการใช้งานโรงเรียน (Tenant)" icon="bi-building">
        <x-slot:actions>
            <button wire:click="create" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-plus-lg me-1"></i>เพิ่มโรงเรียน
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.flash />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="cb-search-wrap">
                <i class="bi bi-search cb-search-icon"></i>
                <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="ค้นหาชื่อโรงเรียน...">
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ชื่อโรงเรียน</th>
                        <th class="text-center">สาขา</th>
                        <th class="text-center">ผู้ใช้</th>
                        <th class="text-center">รถ</th>
                        <th class="text-center">สถานะ</th>
                        <th class="text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schools as $school)
                        <tr>
                            <td class="fw-semibold">{{ $school->name }}</td>
                            <td class="text-center">{{ $school->branches_count }}</td>
                            <td class="text-center">{{ $school->users_count }}</td>
                            <td class="text-center">{{ $school->vehicles_count }}</td>
                            <td class="text-center"><x-ui.status-badge :active="$school->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <button wire:click="edit({{ $school->id }})" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>แก้ไข
                                </button>
                                <button wire:click="toggleActive({{ $school->id }})" class="btn btn-sm {{ $school->is_active ? 'btn-light' : 'btn-outline-success' }}">
                                    {{ $school->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-ui.empty icon="bi-building" message="ไม่พบข้อมูลโรงเรียน" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($schools as $school)
                <div class="cb-mobile-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="fw-bold">{{ $school->name }}</div>
                        <x-ui.status-badge :active="$school->is_active" />
                    </div>
                    <div class="small text-muted mb-2 d-flex gap-3">
                        <span><i class="bi bi-shop me-1"></i>{{ $school->branches_count }} สาขา</span>
                        <span><i class="bi bi-people me-1"></i>{{ $school->users_count }} ผู้ใช้</span>
                        <span><i class="bi bi-car-front me-1"></i>{{ $school->vehicles_count }} คัน</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button wire:click="edit({{ $school->id }})" class="btn btn-sm btn-outline-primary flex-grow-1">แก้ไข</button>
                        <button wire:click="toggleActive({{ $school->id }})" class="btn btn-sm {{ $school->is_active ? 'btn-light' : 'btn-outline-success' }} flex-grow-1">
                            {{ $school->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                        </button>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="bi-building" message="ไม่พบข้อมูลโรงเรียน" />
            @endforelse
        </div>

        @if ($schools->hasPages())
            <div class="card-footer bg-white">{{ $schools->links() }}</div>
        @endif
    </div>

    <x-ui.modal :show="$showModal" :title="$editingId ? 'แก้ไขโรงเรียน' : 'เพิ่มโรงเรียนใหม่'">
        <form wire:submit="save">
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">ชื่อโรงเรียน <span class="text-danger">*</span></label>
                    <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check form-switch">
                    <input wire:model="is_active" id="schoolActive" type="checkbox" class="form-check-input">
                    <label for="schoolActive" class="form-check-label">เปิดใช้งาน</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" wire:click="closeModal" class="btn btn-light">ยกเลิก</button>
                <button type="submit" class="btn btn-primary px-4">บันทึก</button>
            </div>
        </form>
    </x-ui.modal>
</div>
