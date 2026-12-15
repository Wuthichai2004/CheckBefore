<div>
    <x-ui.page-header title="จัดการข้อมูลรถ" subtitle="เพิ่ม แก้ไข และเปิด/ปิดการใช้งานรถในสาขา" icon="bi-car-front">
        <x-slot:actions>
            <button wire:click="create" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-plus-lg me-1"></i>เพิ่มรถ
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.flash />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2">
                <div class="col-md-8">
                    <div class="cb-search-wrap">
                        <i class="bi bi-search cb-search-icon"></i>
                        <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="ค้นหาทะเบียน จังหวัด หรือประเภทรถ...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select wire:model.live="filterType" class="form-select">
                        <option value="">ทุกประเภทรถ</option>
                        @foreach (config('checkbefore.form_vehicle_types', []) as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ทะเบียน</th>
                        <th>จังหวัด</th>
                        <th>ประเภทรถ</th>
                        <th class="text-center">จำนวนครั้งที่ตรวจ</th>
                        <th class="text-center">สถานะ</th>
                        <th class="text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehicles as $vehicle)
                        @php
                            $isMoto = str_starts_with($vehicle->vehicle_type, 'รถจักรยานยนต์');
                        @endphp
                        <tr>
                            <td>
                                <span class="cb-plate-chip">
                                    <i class="bi {{ $isMoto ? 'cb-icon-moto text-primary' : 'bi-car-front-fill text-primary' }}"></i>
                                    {{ $vehicle->plate_no }}
                                </span>
                            </td>
                            <td>{{ $vehicle->province }}</td>
                            <td>{{ $vehicle->vehicle_type }}</td>
                            <td class="text-center fw-semibold">{{ $vehicle->inspections_count }}</td>
                            <td class="text-center"><x-ui.status-badge :active="$vehicle->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <button wire:click="edit({{ $vehicle->id }})" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>แก้ไข
                                </button>
                                <button wire:click="toggleActive({{ $vehicle->id }})" class="btn btn-sm {{ $vehicle->is_active ? 'btn-light' : 'btn-outline-success' }}">
                                    {{ $vehicle->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-ui.empty icon="bi-car-front" message="ยังไม่มีข้อมูลรถในสาขานี้" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($vehicles as $vehicle)
                @php
                    $isMoto = str_starts_with($vehicle->vehicle_type, 'รถจักรยานยนต์');
                @endphp
                <div class="cb-mobile-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="cb-plate-chip mb-1">
                                <i class="bi {{ $isMoto ? 'cb-icon-moto text-primary' : 'bi-car-front-fill text-primary' }}"></i>
                                {{ $vehicle->plate_no }}
                            </span>
                            <div class="small text-muted">{{ $vehicle->province }} · {{ $vehicle->vehicle_type }}</div>
                        </div>
                        <x-ui.status-badge :active="$vehicle->is_active" />
                    </div>
                    <div class="small text-muted mb-2">ตรวจแล้ว {{ $vehicle->inspections_count }} ครั้ง</div>
                    <div class="d-flex gap-2">
                        <button wire:click="edit({{ $vehicle->id }})" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="bi bi-pencil me-1"></i>แก้ไข
                        </button>
                        <button wire:click="toggleActive({{ $vehicle->id }})" class="btn btn-sm {{ $vehicle->is_active ? 'btn-light' : 'btn-outline-success' }} flex-grow-1">
                            {{ $vehicle->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                        </button>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="bi-car-front" message="ยังไม่มีข้อมูลรถในสาขานี้" />
            @endforelse
        </div>

        @if ($vehicles->hasPages())
            <div class="card-footer bg-white">{{ $vehicles->links() }}</div>
        @endif
    </div>

    <x-ui.modal :show="$showModal" :title="$editingId ? 'แก้ไขข้อมูลรถ' : 'เพิ่มรถใหม่'">
        <form wire:submit="save">
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">ทะเบียนรถ <span class="text-danger">*</span></label>
                    <input wire:model="plate_no" type="text" class="form-control @error('plate_no') is-invalid @enderror" placeholder="เช่น 1กข 1234" required>
                    @error('plate_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">จังหวัด <span class="text-danger">*</span></label>
                    <select wire:model="province" class="form-select @error('province') is-invalid @enderror" required>
                        @foreach ($provinces as $prov)
                            <option value="{{ $prov }}">{{ $prov }}</option>
                        @endforeach
                    </select>
                    @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ประเภทรถ <span class="text-danger">*</span></label>
                    <select wire:model="vehicle_type" class="form-select @error('vehicle_type') is-invalid @enderror" required>
                        @foreach ($vehicleTypes as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('vehicle_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch">
                    <input wire:model="is_active" id="vehicleActive" type="checkbox" class="form-check-input">
                    <label for="vehicleActive" class="form-check-label">เปิดใช้งาน</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" wire:click="closeModal" class="btn btn-light">ยกเลิก</button>
                <button type="submit" class="btn btn-primary px-4">บันทึก</button>
            </div>
        </form>
    </x-ui.modal>
</div>
