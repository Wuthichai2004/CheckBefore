<div>
    <x-ui.page-header
        :title="$formModel ? 'แก้ไขแบบฟอร์มตรวจ' : (auth()->user()->hasRole('super-admin') ? 'สร้างแบบฟอร์มกลาง' : 'สร้างแบบฟอร์มของโรงเรียน')"
        subtitle="กำหนดชื่อฟอร์ม หมวดหมู่ ข้อตรวจ และรูปประกอบแต่ละข้อ (ข้อละ 1 รูป)"
        icon="bi-ui-checks"
    >
        <x-slot:actions>
            <a href="{{ route('forms.index') }}" class="btn btn-light btn-touch px-3">
                <i class="bi bi-arrow-left"></i>กลับรายการฟอร์ม
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($errors->any())
        <div class="alert alert-danger cb-alert mb-3" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>กรุณาตรวจสอบข้อมูลแบบฟอร์มให้ครบถ้วน</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save">
        <div class="card mb-3">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="formBuilderName" class="form-label fw-semibold">ชื่อแบบฟอร์ม <span class="text-danger">*</span></label>
                        <input id="formBuilderName" wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="formBuilderVehicleType" class="form-label fw-semibold">ประเภทรถที่แนะนำ (ไม่บังคับ)</label>
                        <select id="formBuilderVehicleType" wire:model="vehicle_type" class="form-select">
                            <option value="">ใช้ได้กับทุกประเภทรถ</option>
                            @foreach (config('checkbefore.form_vehicle_types', []) as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check form-switch d-flex align-items-center gap-2" style="min-height: 42px">
                            <input wire:model="is_active" id="formActive" type="checkbox" class="form-check-input mt-0">
                            <label for="formActive" class="form-check-label fw-semibold">เปิดใช้งานแบบฟอร์ม</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="formBuilderDesc" class="form-label fw-semibold">คำอธิบาย (ไม่บังคับ)</label>
                        <textarea id="formBuilderDesc" wire:model="description" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($categories as $catIndex => $category)
            <div class="card mb-3" wire:key="cat-{{ $category['uid'] }}">
                <div class="card-header bg-white py-3 d-flex flex-wrap align-items-start gap-2">
                    <span class="cb-step-pill flex-shrink-0 mt-1">หมวด {{ $catIndex + 1 }}</span>
                    <div class="flex-grow-1 min-w-0">
                        <input wire:model="categories.{{ $catIndex }}.name" type="text"
                               class="form-control form-control-sm @error('categories.'.$catIndex.'.name') is-invalid @enderror"
                               placeholder="ชื่อหมวดหมู่" required>
                        @error('categories.'.$catIndex.'.name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @if (count($categories) > 1)
                        <button type="button" wire:click="removeCategory({{ $catIndex }})"
                                wire:confirm="ต้องการลบหมวดที่ {{ $catIndex + 1 }} และข้อตรวจทั้งหมดในหมวดนี้ใช่หรือไม่?"
                                wire:loading.attr="disabled" wire:target="removeCategory({{ $catIndex }})"
                                class="btn btn-sm btn-outline-danger flex-shrink-0">
                            <i class="bi bi-trash"></i>ลบหมวด
                        </button>
                    @endif
                </div>

                <div class="card-body p-3">
                    @foreach ($category['items'] as $itemIndex => $item)
                        @php
                            $uploadKey = $item['uid'];
                        @endphp
                        <div class="cb-form-item-box mb-3" wire:key="item-{{ $uploadKey }}">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <label for="item-title-{{ $uploadKey }}" class="form-label small fw-semibold mb-0">
                                    ข้อที่ {{ $catIndex + 1 }}.{{ $itemIndex + 1 }} <span class="text-danger">*</span>
                                </label>
                                @if (count($category['items']) > 1)
                                    <button type="button" wire:click="removeItem({{ $catIndex }}, {{ $itemIndex }})"
                                            wire:loading.attr="disabled" wire:target="removeItem({{ $catIndex }}, {{ $itemIndex }})"
                                            class="btn btn-sm btn-light text-danger" title="ลบข้อนี้" aria-label="ลบข้อนี้">
                                        <i class="bi bi-x-lg"></i><span class="d-none d-sm-inline">ลบข้อ</span>
                                    </button>
                                @endif
                            </div>

                            <div class="row g-3 align-items-start">
                                <div class="col-lg-7">
                                    <input id="item-title-{{ $uploadKey }}"
                                           wire:model="categories.{{ $catIndex }}.items.{{ $itemIndex }}.title" type="text"
                                           class="form-control @error('categories.'.$catIndex.'.items.'.$itemIndex.'.title') is-invalid @enderror"
                                           placeholder="หัวข้อตรวจ" required>
                                    @error('categories.'.$catIndex.'.items.'.$itemIndex.'.title')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <input wire:model="categories.{{ $catIndex }}.items.{{ $itemIndex }}.description" type="text"
                                           class="form-control form-control-sm mt-2"
                                           placeholder="คำแนะนำเพิ่มเติม (ไม่บังคับ)">
                                </div>

                                <div class="col-lg-5">
                                    <label for="item-file-{{ $uploadKey }}" class="form-label small text-muted mb-1">รูปประกอบข้อตรวจ (ข้อละ 1 รูป)</label>
                                    <div x-data="photoUpload('uploads.{{ $uploadKey }}', 1200)">
                                        <input id="item-file-{{ $uploadKey }}" type="file" accept="image/*" @change="pick($event)" class="form-control form-control-sm">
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
                                                <img src="{{ $uploads[$uploadKey]->temporaryUrl() }}" data-lightbox class="thumb" alt="ตัวอย่างรูป">
                                            @else
                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">ไฟล์ไม่รองรับการแสดงตัวอย่าง</span>
                                            @endif
                                            <button type="button" wire:click="removeItemImage({{ $catIndex }}, {{ $itemIndex }})"
                                                    wire:loading.attr="disabled" wire:target="removeItemImage({{ $catIndex }}, {{ $itemIndex }})"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>ลบรูป
                                            </button>
                                        </div>
                                    @elseif (! empty($item['image_path']) && empty($item['remove_image']))
                                        <div class="mt-2 d-flex align-items-center gap-2">
                                            <img src="{{ \App\Models\FormItem::resolveImageUrl($item['image_path']) }}" data-lightbox class="thumb" alt="รูปประกอบ">
                                            <button type="button" wire:click="removeItemImage({{ $catIndex }}, {{ $itemIndex }})"
                                                    wire:loading.attr="disabled" wire:target="removeItemImage({{ $catIndex }}, {{ $itemIndex }})"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>ลบรูป
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" wire:click="addItem({{ $catIndex }})" wire:loading.attr="disabled" wire:target="addItem({{ $catIndex }})" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-lg"></i>เพิ่มข้อตรวจในหมวดนี้
                    </button>
                </div>
            </div>
        @endforeach

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mt-3">
            <button type="button" wire:click="addCategory" wire:loading.attr="disabled" wire:target="addCategory" class="btn btn-light btn-touch px-3">
                <i class="bi bi-folder-plus"></i>เพิ่มหมวดหมู่
            </button>
            <button type="submit" class="btn btn-primary btn-touch px-4 fw-semibold" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save"><i class="bi bi-check-lg me-1"></i>บันทึกแบบฟอร์ม</span>
                <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
            </button>
        </div>
    </form>
</div>
