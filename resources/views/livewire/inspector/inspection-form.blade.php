<div>
    <x-ui.page-header :title="$form->name" subtitle="กรอกข้อมูลรถและตอบแบบตรวจให้ครบทุกข้อ" :icon="$form->vehicleTypeIcon()">
        <x-slot:actions>
            <a href="{{ route('inspector.forms') }}" class="btn btn-light btn-touch px-3">
                <i class="bi bi-arrow-left"></i>กลับ
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($errors->any())
        <div class="alert alert-danger cb-alert mb-3" role="alert">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>กรุณาตรวจสอบข้อมูลให้ครบถ้วน</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="submit" novalidate>
        <div class="card mb-3">
            <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="cb-step-pill"><i class="bi bi-1-circle-fill"></i> ข้อมูลรถและเลขไมล์</span>
                @if ($recommendedType)
                    <span class="badge rounded-pill bg-light text-dark border">
                        <i class="bi {{ $form->vehicleTypeIcon() }} me-1"></i>{{ $recommendedType }}
                    </span>
                @endif
            </div>
            <div class="card-body p-3 p-lg-4">
                <div class="mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label fw-semibold mb-0">
                            เลือกรถในสาขา <span class="text-danger">*</span>
                            @if ($recommendedType && ! $showAllVehicles)
                                <span class="badge rounded-pill bg-primary-subtle text-primary ms-1">เฉพาะ {{ $recommendedType }}</span>
                            @endif
                        </label>
                        @if ($recommendedType && ($showAllVehicles || $allVehiclesCount > $vehicles->count()))
                            <button type="button" wire:click="$toggle('showAllVehicles')" wire:loading.attr="disabled" class="btn btn-sm btn-light">
                                {{ $showAllVehicles ? 'แสดงเฉพาะ '.$recommendedType : 'แสดงรถทุกประเภท ('.$allVehiclesCount.')' }}
                            </button>
                        @endif
                    </div>
                    @if ($vehicles->isEmpty())
                        <div class="alert alert-warning cb-alert mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span>ไม่พบ{{ $recommendedType && ! $showAllVehicles ? $recommendedType : 'รถ' }}ที่เปิดใช้งานในสาขานี้</span>
                            @if ($recommendedType && ! $showAllVehicles && $allVehiclesCount > 0)
                                <button type="button" wire:click="$set('showAllVehicles', true)" wire:loading.attr="disabled" class="btn btn-sm btn-light">
                                    แสดงรถทุกประเภท ({{ $allVehiclesCount }})
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="row g-2">
                            @foreach ($vehicles as $vehicle)
                                @php
                                    $isMoto = str_starts_with($vehicle->vehicle_type, 'รถจักรยานยนต์');
                                @endphp
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <input type="radio" class="btn-check" name="vehicle_id" id="veh-{{ $vehicle->id }}"
                                           value="{{ $vehicle->id }}" wire:model.live="vehicle_id">
                                    <label class="btn vehicle-option w-100 d-flex align-items-center gap-3 px-3 py-2" for="veh-{{ $vehicle->id }}">
                                        <span class="cb-vehicle-icon">
                                            <i class="bi {{ $isMoto ? 'cb-icon-moto' : 'bi-car-front-fill' }}"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold fs-6 text-truncate">{{ $vehicle->plate_no }} <span class="fw-normal text-muted small">{{ $vehicle->province }}</span></div>
                                            <div class="small text-muted text-truncate">{{ $vehicle->vehicle_type }}</div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @error('vehicle_id')<div class="invalid-feedback d-block mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-0">
                    <label for="mileage" class="form-label fw-semibold">เลขไมล์ปัจจุบัน (กม.) <span class="text-danger">*</span></label>
                    <input wire:model="mileage" id="mileage" type="number" inputmode="numeric" min="0"
                           class="form-control form-control-touch @error('mileage') is-invalid @enderror"
                           required>
                    @error('mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        @foreach ($form->categories as $catIndex => $category)
            <div class="card mb-3">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between gap-2">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-folder2-open text-primary me-1"></i>{{ $catIndex + 1 }}. {{ $category->name }}
                    </h2>
                    <span class="badge rounded-pill bg-light text-muted border flex-shrink-0 cb-stat-value">{{ $category->items->count() }} ข้อ</span>
                </div>
                <div class="card-body p-3">
                    @foreach ($category->items as $itemIndex => $item)
                        @php
                            $isMissing = in_array($item->id, $missingItemIds, true);
                            $val = $results[$item->id] ?? null;
                            $stateClass = $isMissing ? 'missing' : ($val === 'pass' ? 'answered-pass' : ($val === 'fail' ? 'answered-fail' : ''));
                        @endphp
                        <div class="inspect-item {{ $stateClass }}" wire:key="inspect-item-{{ $item->id }}">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div class="fw-bold fs-6">{{ $catIndex + 1 }}.{{ $itemIndex + 1 }} {{ $item->title }}</div>
                                @if ($val === 'pass')
                                    <span class="badge rounded-pill bg-success-subtle text-success flex-shrink-0">ผ่าน</span>
                                @elseif ($val === 'fail')
                                    <span class="badge rounded-pill bg-danger-subtle text-danger flex-shrink-0">ไม่ผ่าน</span>
                                @endif
                            </div>

                            @if ($item->description)
                                <div class="small text-muted mb-2">{{ $item->description }}</div>
                            @endif

                            @if ($item->imageUrl())
                                <div class="mb-3">
                                    <div class="small text-muted mb-1"><i class="bi bi-image me-1"></i>รูปประกอบจุดตรวจ (แตะเพื่อขยาย)</div>
                                    <img src="{{ $item->imageUrl() }}" data-lightbox class="thumb-lg" alt="รูปประกอบ {{ $item->title }}">
                                </div>
                            @endif

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="result_{{ $item->id }}" id="pass-{{ $item->id }}"
                                           value="pass" wire:model.live="results.{{ $item->id }}">
                                    <label class="btn btn-outline-success answer-btn w-100" for="pass-{{ $item->id }}">
                                        <i class="bi bi-check-circle-fill"></i> ผ่าน
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="result_{{ $item->id }}" id="fail-{{ $item->id }}"
                                           value="fail" wire:model.live="results.{{ $item->id }}">
                                    <label class="btn btn-outline-danger answer-btn w-100" for="fail-{{ $item->id }}">
                                        <i class="bi bi-x-circle-fill"></i> ไม่ผ่าน
                                    </label>
                                </div>
                            </div>

                            <div class="row g-2 align-items-start">
                                <div class="col-12 col-md-6">
                                    <input wire:model="itemNotes.{{ $item->id }}" type="text" class="form-control" style="min-height: 44px"
                                           placeholder="หมายเหตุข้อนี้ (ไม่บังคับ)">
                                </div>
                                <div class="col-12 col-md-6" x-data="photoUpload('photos.{{ $item->id }}', 1600)">
                                    <div class="cb-mobile-actions">
                                        <label class="btn btn-light mb-0 text-nowrap" style="cursor: pointer">
                                            <i class="bi bi-camera-fill text-primary"></i>
                                            <span>{{ ! empty($photos[$item->id]) ? 'ถ่ายใหม่' : 'ถ่ายรูป' }}</span>
                                            <input type="file" accept="image/*" capture="environment" @change="pick($event)" class="d-none">
                                        </label>
                                        <label class="btn btn-light mb-0 text-nowrap" style="cursor: pointer">
                                            <i class="bi bi-images text-dark"></i>
                                            <span>{{ ! empty($photos[$item->id]) ? 'เปลี่ยนรูป' : 'คลังรูปภาพ' }}</span>
                                            <input type="file" accept="image/*" @change="pick($event)" class="d-none">
                                        </label>
                                    </div>
                                    <div x-show="uploading" class="small text-primary mt-1">
                                        กำลังอัปโหลดรูป <span x-text="progress"></span>%...
                                    </div>
                                    <div x-show="error" x-text="error" class="small text-danger mt-1"></div>
                                    @error('photos.'.$item->id)
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if (! empty($photos[$item->id]))
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    @if (method_exists($photos[$item->id], 'isPreviewable') && $photos[$item->id]->isPreviewable())
                                        <img src="{{ $photos[$item->id]->temporaryUrl() }}" data-lightbox class="thumb" alt="รูปที่แนบ">
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">ไฟล์ไม่รองรับการแสดงตัวอย่าง</span>
                                    @endif
                                    <button type="button" wire:click="removePhoto({{ $item->id }})"
                                            wire:loading.attr="disabled" wire:target="removePhoto({{ $item->id }})"
                                            class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>ลบรูป
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="card mb-3">
            <div class="card-body p-3 p-lg-4">
                <label for="overallNote" class="form-label fw-semibold">หมายเหตุภาพรวม (ไม่บังคับ)</label>
                <textarea wire:model="note" id="overallNote" rows="2" class="form-control"></textarea>
            </div>
        </div>

        <div class="inspect-sticky">
            <div class="d-flex justify-content-between align-items-center small mb-1 cb-stat-value">
                <span class="fw-semibold">ความคืบหน้า: ตอบแล้ว {{ $answeredCount }} / {{ $totalItems }} ข้อ</span>
                <span class="fw-bold {{ $answeredCount === $totalItems ? 'text-success' : 'text-primary' }}">{{ $progressPercent }}%</span>
            </div>
            <div class="progress mb-2 rounded-pill" style="height: 7px">
                <div class="progress-bar {{ $answeredCount === $totalItems ? 'bg-success' : 'bg-primary' }}"
                     style="width: {{ $progressPercent }}%"></div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg btn-touch fw-bold" wire:loading.attr="disabled" wire:target="submit" @disabled($vehicles->isEmpty())>
                    <span wire:loading.remove wire:target="submit"><i class="bi bi-check2-circle me-1"></i>บันทึกผลการตรวจ</span>
                    <span wire:loading wire:target="submit"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
                </button>
            </div>
        </div>
    </form>
</div>
