<div>
    <x-ui.page-header
        :title="$isSuperAdmin ? 'แบบฟอร์มกลาง' : 'แบบฟอร์มตรวจ'"
        :subtitle="$isSuperAdmin ? 'สร้างและจัดการแบบฟอร์มกลางเพื่อให้ทุกโรงเรียนนำไปใช้งาน' : 'แบบฟอร์มกลาง (ดูได้อย่างเดียว) และแบบฟอร์มของโรงเรียน'"
        icon="bi-ui-checks"
    >
        <x-slot:actions>
            <a href="{{ route('forms.create') }}" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-plus-lg"></i>{{ $isSuperAdmin ? 'สร้างแบบฟอร์มกลาง' : 'สร้างแบบฟอร์มของโรงเรียน' }}
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.flash />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="cb-search-wrap">
                <i class="bi bi-search cb-search-icon"></i>
                <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="ค้นหาชื่อแบบฟอร์ม...">
            </div>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($forms as $form)
            @php
                $canEdit = auth()->user()->can('update', $form);
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex flex-wrap gap-1 min-w-0">
                                @if ($form->isCentral())
                                    <span class="badge rounded-pill cb-badge-central">
                                        <i class="bi bi-globe2 me-1"></i>แบบฟอร์มกลาง
                                    </span>
                                @else
                                    <span class="badge rounded-pill cb-badge-school">
                                        <i class="bi bi-building me-1"></i>ฟอร์มของโรงเรียน
                                    </span>
                                @endif
                                @if ($form->vehicle_type)
                                    <span class="badge rounded-pill bg-light text-dark border">
                                        <i class="bi {{ $form->vehicleTypeIcon() }} me-1"></i>{{ $form->vehicle_type }}
                                    </span>
                                @endif
                            </div>
                            <span class="flex-shrink-0"><x-ui.status-badge :active="$form->is_active" /></span>
                        </div>

                        <h2 class="h6 fw-bold mt-1 {{ $form->description ? 'mb-1' : 'mb-3' }}">{{ $form->name }}</h2>

                        @if ($form->description)
                            <p class="text-muted small mb-3">{{ $form->description }}</p>
                        @endif

                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center small text-muted mb-3 cb-stat-value">
                            <span><i class="bi bi-folder me-1"></i>{{ $form->categories_count }} หมวดหมู่</span>
                            <span><i class="bi bi-list-check me-1"></i>{{ $form->items_count }} ข้อตรวจ</span>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <a href="{{ route('forms.show', $form) }}" class="btn btn-sm btn-light flex-grow-1">
                                <i class="bi bi-eye"></i>ดูรายละเอียด
                            </a>
                            @if ($canEdit)
                                <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>แก้ไข
                                </a>
                                <button wire:click="toggleActive({{ $form->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="toggleActive({{ $form->id }})"
                                        class="btn btn-sm btn-light cb-icon-btn-sm"
                                        title="{{ $form->is_active ? 'เปิดใช้งานอยู่ (คลิกเพื่อปิด)' : 'ปิดใช้งานอยู่ (คลิกเพื่อเปิด)' }}"
                                        aria-label="{{ $form->is_active ? 'ปิดใช้งานแบบฟอร์ม' : 'เปิดใช้งานแบบฟอร์ม' }}">
                                    <i class="bi {{ $form->is_active ? 'bi-pause-circle text-success' : 'bi-play-circle text-danger' }}"></i>
                                </button>
                                <button wire:click="deleteForm({{ $form->id }})"
                                        wire:confirm="ต้องการลบแบบฟอร์ม '{{ $form->name }}' ใช่หรือไม่? (ประวัติการตรวจเดิมจะยังถูกเก็บไว้)"
                                        wire:loading.attr="disabled"
                                        wire:target="deleteForm({{ $form->id }})"
                                        class="btn btn-sm btn-outline-danger cb-icon-btn-sm"
                                        title="ลบแบบฟอร์ม"
                                        aria-label="ลบแบบฟอร์ม">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <x-ui.empty icon="bi-ui-checks" message="ยังไม่มีแบบฟอร์มตรวจ" />
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
