<div>
    <x-ui.page-header
        :title="$formModel ? 'แก้ไขแบบฟอร์มตรวจ' : (auth()->user()->hasRole('super-admin') ? 'สร้างแบบฟอร์มกลาง' : 'สร้างแบบฟอร์มของโรงเรียน')"
        subtitle="กำหนดชื่อฟอร์ม หมวดหมู่ ข้อตรวจ และรูปประกอบแต่ละข้อ (ข้อละ 1 รูป)"
        icon="bi-ui-checks"
    >
        <x-slot:actions>
            <a href="{{ route('forms.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>กลับรายการฟอร์ม
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="save">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">ชื่อแบบฟอร์ม <span class="text-danger">*</span></label>
                        <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" placeholder="เช่น แบบตรวจสภาพรถจักรยานยนต์ก่อนใช้งาน" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ประเภทรถที่แนะนำ (ไม่บังคับ)</label>
                        <select wire:model="vehicle_type" class="form-select">
                            <option value="">ใช้ได้กับทุกประเภทรถ</option>
                            @foreach (config('checkbefore.form_vehicle_types', []) as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input wire:model="is_active" id="formActive" type="checkbox" class="form-check-input">
                            <label for="formActive" class="form-check-label fw-semibold">เปิดใช้งานแบบฟอร์ม</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">คำอธิบาย (ไม่บังคับ)</label>
                        <textarea wire:model="description" rows="2" class="form-control" placeholder="รายละเอียดเพิ่มเติมเกี่ยวกับแบบฟอร์มนี้"></textarea>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($categories as $catIndex => $category)
            <div class="card mb-3" wire:key="cat-{{ $category['uid'] }}">
                <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-primary">หมวด {{ $catIndex + 1 }}</span>
                    <div class="flex-grow-1">
                        <input wire:model="categories.{{ $catIndex }}.name" type="text"
                               class="form-control form-control-sm @error('categories.'.$catIndex.'.name') is-invalid @enderror"
                               placeholder="ชื่อหมวดหมู่ เช่น ภายนอกและยางรถ" required>
                        @error('categories.'.$catIndex.'.name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @if (count($categories) > 1)
                        <button type="button" wire:click="removeCategory({{ $catIndex }})" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> ลบหมวด
                        </button>
                    @endif
                </div>

                <div class="card-body">
                    @foreach ($category['items'] as $itemIndex => $item)
                        @php
                            $uploadKey = $item['uid'];
                        @endphp
                        <div class="border rounded-3 p-3 mb-3 bg-light bg-opacity-50" wire:key="item-{{ $uploadKey }}">
                            <div class="row g-3 align-items-start">
                                <div class="col-lg-7">
                                    <label class="form-label small fw-semibold mb-1">ข้อที่ {{ $itemIndex + 1 }} <span class="text-danger">*</span></label>
                                    <input wire:model="categories.{{ $catIndex }}.items.{{ $itemIndex }}.title" type="text"
                                           class="form-control mb-2 @error('categories.'.$catIndex.'.items.'.$itemIndex.'.title') is-invalid @enderror"
                                           placeholder="หัวข้อตรวจ เช่น ไฟหน้า ไฟเลี้ยว และไฟเบรกติดครบ" required>
                                    @error('categories.'.$catIndex.'.items.'.$itemIndex.'.title')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <input wire:model="categories.{{ $catIndex }}.items.{{ $itemIndex }}.description" type="text"
                                           class="form-control form-control-sm"
                                           placeholder="คำแนะนำเพิ่มเติมสำหรับผู้ตรวจ (ไม่บังคับ)">
                                </div>

                                <div class="col-lg-4">
                                    <label class="form-label small fw-semibold mb-1">รูปประกอบข้อตรวจ (ข้อละ 1 รูป)</label>
                                    <div x-data="photoUpload('uploads.{{ $uploadKey }}', 1200)">
                                        <input type="file" accept="image/*" @change="pick($event)" class="form-control form-control-sm">
                                        <div x-show="uploading" class="small text-primary mt-1">
                                            กำลังอัปโหลด <span x-text="progress"></span>%...
                                        </div>
                                        <div x-show="error" x-text="error" class="small text-danger mt-1"></div>
                                    </div>
                                    @error('uploads.'.$uploadKey)
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror

                                    @if (! empty($uploads[$uploadKey]))
                                        <div class="mt-2 d-flex align-items-center gap-2">
                                            @if (method_exists($uploads[$uploadKey], 'isPreviewable') && $uploads[$uploadKey]->isPreviewable())
                                                <img src="{{ $uploads[$uploadKey]->temporaryUrl() }}" class="thumb" alt="ตัวอย่างรูป">
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis">ไฟล์ไม่รองรับการแสดงตัวอย่าง</span>
                                            @endif
                                            <button type="button" wire:click="removeItemImage({{ $catIndex }}, {{ $itemIndex }})" class="btn btn-sm btn-outline-danger">ลบรูป</button>
                                        </div>
                                    @elseif (! empty($item['image_path']) && empty($item['remove_image']))
                                        <div class="mt-2 d-flex align-items-center gap-2">
                                            <img src="{{ asset('storage/'.$item['image_path']) }}" data-lightbox class="thumb" alt="รูปประกอบ">
                                            <button type="button" wire:click="removeItemImage({{ $catIndex }}, {{ $itemIndex }})" class="btn btn-sm btn-outline-danger">ลบรูป</button>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-lg-1 text-end">
                                    @if (count($category['items']) > 1)
                                        <button type="button" wire:click="removeItem({{ $catIndex }}, {{ $itemIndex }})" class="btn btn-sm btn-outline-danger" title="ลบข้อนี้">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" wire:click="addItem({{ $catIndex }})" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-lg me-1"></i>เพิ่มข้อตรวจในหมวดนี้
                    </button>
                </div>
            </div>
        @endforeach

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <button type="button" wire:click="addCategory" class="btn btn-outline-secondary btn-touch">
                <i class="bi bi-folder-plus me-1"></i>เพิ่มหมวดหมู่
            </button>
            <button type="submit" class="btn btn-primary btn-touch px-4 fw-semibold" wire:loading.attr="disabled">
                <i class="bi bi-check-lg me-1"></i>บันทึกแบบฟอร์ม
            </button>
        </div>
    </form>
</div>
