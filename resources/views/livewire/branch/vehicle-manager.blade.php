<div>
    <x-ui.page-header title="จัดการข้อมูลรถ" subtitle="เพิ่ม แก้ไข และเปิด/ปิดการใช้งานรถในสาขา" icon="bi-car-front">
        <x-slot:actions>
            <button wire:click="create" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-plus-lg"></i>เพิ่มรถ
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
                    <select wire:model.live="filterType" class="form-select" aria-label="กรองตามประเภทรถ">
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
                                    <i class="bi {{ $isMoto ? 'cb-icon-moto text-muted' : 'bi-car-front-fill text-muted' }}"></i>
                                    {{ $vehicle->plate_no }}
                                </span>
                            </td>
                            <td>{{ $vehicle->province }}</td>
                            <td>{{ $vehicle->vehicle_type }}</td>
                            <td class="text-center fw-semibold cb-stat-value">{{ number_format($vehicle->inspections_count) }}</td>
                            <td class="text-center"><x-ui.status-badge :active="$vehicle->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <div class="cb-action-group">
                                    <button wire:click="edit({{ $vehicle->id }})" wire:loading.attr="disabled" wire:target="edit({{ $vehicle->id }})" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>แก้ไข
                                    </button>
                                    <button wire:click="toggleActive({{ $vehicle->id }})" wire:loading.attr="disabled" wire:target="toggleActive({{ $vehicle->id }})"
                                            class="btn btn-sm {{ $vehicle->is_active ? 'btn-light' : 'btn-outline-success' }}">
                                        {{ $vehicle->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                                    </button>
                                </div>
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
                                <i class="bi {{ $isMoto ? 'cb-icon-moto text-muted' : 'bi-car-front-fill text-muted' }}"></i>
                                {{ $vehicle->plate_no }}
                            </span>
                            <div class="small text-muted">{{ $vehicle->province }} · {{ $vehicle->vehicle_type }}</div>
                        </div>
                        <x-ui.status-badge :active="$vehicle->is_active" />
                    </div>
                    <div class="small text-muted mb-3 cb-stat-value">ตรวจแล้ว {{ number_format($vehicle->inspections_count) }} ครั้ง</div>
                    <div class="cb-mobile-actions">
                        <button wire:click="edit({{ $vehicle->id }})" wire:loading.attr="disabled" wire:target="edit({{ $vehicle->id }})" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>แก้ไข
                        </button>
                        <button wire:click="toggleActive({{ $vehicle->id }})" wire:loading.attr="disabled" wire:target="toggleActive({{ $vehicle->id }})"
                                class="btn btn-sm {{ $vehicle->is_active ? 'btn-light' : 'btn-outline-success' }}">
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
                    <label for="vehiclePlateNo" class="form-label fw-semibold">ทะเบียนรถ <span class="text-danger">*</span></label>
                    <input id="vehiclePlateNo" wire:model="plate_no" type="text" class="form-control @error('plate_no') is-invalid @enderror" required>
                    @error('plate_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="vehicleProvince" class="form-label fw-semibold">จังหวัด <span class="text-danger">*</span></label>
                    <select id="vehicleProvince" wire:model="province" class="form-select @error('province') is-invalid @enderror" required>
                        @foreach ($provinces as $prov)
                            <option value="{{ $prov }}">{{ $prov }}</option>
                        @endforeach
                    </select>
                    @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="vehicleType" class="form-label fw-semibold">ประเภทรถ <span class="text-danger">*</span></label>
                    <select id="vehicleType" wire:model="vehicle_type" class="form-select @error('vehicle_type') is-invalid @enderror" required>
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
                <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">บันทึก</span>
                    <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>
