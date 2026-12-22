<div>
    <x-ui.page-header
        title="ตั้งค่าโรงเรียน"
        subtitle="ชื่อและโลโก้จะแสดงบนหัวกระดาษหน้าพิมพ์ผลตรวจ"
        icon="bi-gear"
    />

    <x-ui.flash />

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="schoolSettingName" class="form-label fw-semibold">ชื่อโรงเรียน <span class="text-danger">*</span></label>
                            <input id="schoolSettingName" wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="schoolSettingLogo" class="form-label fw-semibold">โลโก้โรงเรียน</label>
                            <div x-data="photoUpload('logo', 800)">
                                <input id="schoolSettingLogo" type="file" accept="image/*" @change="pick($event)" class="form-control">
                                <div x-show="uploading" class="small text-primary mt-1">
                                    กำลังอัปโหลด <span x-text="progress"></span>%...
                                </div>
                                <div x-show="error" x-text="error" class="small text-danger mt-1"></div>
                            </div>
                            <div class="form-text">รองรับ PNG, JPG ขนาดไม่เกิน 2MB</div>
                            @error('logo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                            @php
                                $currentLogoUrl = \App\Models\School::resolveLogoUrl($currentLogo);
                            @endphp
                            @if ($logo)
                                <div class="mt-3">
                                    @if (method_exists($logo, 'isPreviewable') && $logo->isPreviewable())
                                        <img src="{{ $logo->temporaryUrl() }}" data-lightbox alt="ตัวอย่างโลโก้" class="border rounded-3 p-2 bg-white" style="max-height: 110px; cursor: zoom-in">
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">ไฟล์นี้ไม่รองรับการแสดงตัวอย่าง</span>
                                    @endif
                                </div>
                            @elseif ($currentLogoUrl)
                                <div class="mt-3 d-flex flex-wrap align-items-center gap-3">
                                    <img src="{{ $currentLogoUrl }}" data-lightbox alt="โลโก้ปัจจุบัน" class="border rounded-3 p-2 bg-white" style="max-height: 110px; cursor: zoom-in">
                                    <button type="button" wire:click="removeLogo" wire:confirm="ต้องการลบโลโก้โรงเรียนใช่หรือไม่?"
                                            wire:loading.attr="disabled" wire:target="removeLogo"
                                            class="btn btn-outline-danger btn-touch px-3">
                                        <span wire:loading.remove wire:target="removeLogo"><i class="bi bi-trash me-1"></i>ลบโลโก้</span>
                                        <span wire:loading wire:target="removeLogo"><span class="spinner-border spinner-border-sm me-1"></span>กำลังลบ...</span>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary btn-touch px-4" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save"><i class="bi bi-check-lg me-1"></i>บันทึกการตั้งค่า</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
