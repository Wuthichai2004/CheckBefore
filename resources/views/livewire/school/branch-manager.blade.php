<div>
    <x-ui.page-header title="จัดการสาขา" subtitle="สร้าง แก้ไข และเปิด/ปิดการใช้งานสาขาของโรงเรียน" icon="bi-shop">
        <x-slot:actions>
            <button wire:click="create" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-plus-lg"></i>เพิ่มสาขา
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.flash />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="cb-search-wrap">
                <i class="bi bi-search cb-search-icon"></i>
                <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="ค้นหาชื่อสาขา...">
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ชื่อสาขา</th>
                        <th>ที่อยู่</th>
                        <th class="text-center">รถ</th>
                        <th class="text-center">ฟอร์มที่ใช้</th>
                        <th class="text-center">ตรวจแล้ว</th>
                        <th class="text-center">สถานะ</th>
                        <th class="text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($branches as $branch)
                        <tr>
                            <td class="fw-semibold">{{ $branch->name }}</td>
                            <td class="small text-muted">{{ $branch->address ?: '-' }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($branch->vehicles_count) }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($branch->forms_count) }}</td>
                            <td class="text-center cb-stat-value">{{ number_format($branch->inspections_count) }}</td>
                            <td class="text-center"><x-ui.status-badge :active="$branch->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <div class="cb-action-group">
                                    <button wire:click="edit({{ $branch->id }})" wire:loading.attr="disabled" wire:target="edit({{ $branch->id }})" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>แก้ไข
                                    </button>
                                    <button wire:click="toggleActive({{ $branch->id }})" wire:loading.attr="disabled" wire:target="toggleActive({{ $branch->id }})"
                                            class="btn btn-sm {{ $branch->is_active ? 'btn-light' : 'btn-outline-success' }}">
                                        {{ $branch->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-ui.empty icon="bi-shop" message="ยังไม่มีข้อมูลสาขา" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($branches as $branch)
                <div class="cb-mobile-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div class="fw-bold">{{ $branch->name }}</div>
                        <x-ui.status-badge :active="$branch->is_active" />
                    </div>
                    @if ($branch->address)
                        <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $branch->address }}</div>
                    @endif
                    <div class="small text-muted mb-3 d-flex flex-wrap gap-3 cb-stat-value">
                        <span><i class="bi bi-car-front me-1"></i>{{ number_format($branch->vehicles_count) }} คัน</span>
                        <span><i class="bi bi-ui-checks me-1"></i>{{ number_format($branch->forms_count) }} ฟอร์ม</span>
                        <span><i class="bi bi-clipboard-check me-1"></i>{{ number_format($branch->inspections_count) }} ครั้ง</span>
                    </div>
                    <div class="cb-mobile-actions">
                        <button wire:click="edit({{ $branch->id }})" wire:loading.attr="disabled" wire:target="edit({{ $branch->id }})" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>แก้ไข
                        </button>
                        <button wire:click="toggleActive({{ $branch->id }})" wire:loading.attr="disabled" wire:target="toggleActive({{ $branch->id }})"
                                class="btn btn-sm {{ $branch->is_active ? 'btn-light' : 'btn-outline-success' }}">
                            {{ $branch->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                        </button>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="bi-shop" message="ยังไม่มีข้อมูลสาขา" />
            @endforelse
        </div>

        @if ($branches->hasPages())
            <div class="card-footer bg-white">{{ $branches->links() }}</div>
        @endif
    </div>

    <x-ui.modal :show="$showModal" :title="$editingId ? 'แก้ไขสาขา' : 'เพิ่มสาขาใหม่'">
        <form wire:submit="save">
            <div class="modal-body">
                <div class="mb-3">
                    <label for="branchName" class="form-label fw-semibold">ชื่อสาขา <span class="text-danger">*</span></label>
                    <input id="branchName" wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="branchAddress" class="form-label fw-semibold">ที่อยู่ (ไม่บังคับ)</label>
                    <textarea id="branchAddress" wire:model="address" rows="2" class="form-control @error('address') is-invalid @enderror"></textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check form-switch">
                    <input wire:model="is_active" id="branchActive" type="checkbox" class="form-check-input">
                    <label for="branchActive" class="form-check-label">เปิดใช้งาน</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" wire:click="closeModal" class="btn btn-light">ยกเลิก</button>
                <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">บันทึก</span>
                    <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>
