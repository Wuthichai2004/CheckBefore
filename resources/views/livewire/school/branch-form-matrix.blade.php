<div>
    <x-ui.page-header
        title="กำหนดแบบฟอร์มให้สาขา"
        subtitle="เลือกว่าแต่ละสาขาสามารถใช้งานแบบฟอร์มกลางหรือแบบฟอร์มของโรงเรียนใดได้บ้าง"
        icon="bi-diagram-3"
    />

    <x-ui.flash />

    @if ($branches->isEmpty() || $forms->isEmpty())
        <div class="card">
            <div class="card-body">
                <x-ui.empty icon="bi-diagram-3" message="กรุณาสร้างสาขาและแบบฟอร์มที่เปิดใช้งานอย่างน้อย 1 รายการก่อนกำหนดสิทธิ์" />
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($branches as $branch)
                @php
                    $assignedIds = $branch->forms->pluck('id')->all();
                @endphp
                <div class="col-lg-6" wire:key="branch-matrix-{{ $branch->id }}">
                    <div class="card overflow-hidden h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="min-w-0">
                                <h2 class="h6 fw-bold mb-0 text-truncate">{{ $branch->name }}</h2>
                                <div class="small text-muted cb-stat-value">เปิดใช้แล้ว {{ count($assignedIds) }} จาก {{ $forms->count() }} ฟอร์ม</div>
                            </div>
                            <span class="flex-shrink-0"><x-ui.status-badge :active="$branch->is_active" /></span>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach ($forms as $form)
                                @php
                                    $checked = in_array($form->id, $assignedIds, true);
                                    $target = "toggleAssignment({$branch->id}, {$form->id})";
                                @endphp
                                <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-3 py-3"
                                       style="cursor: pointer"
                                       wire:key="bf-{{ $branch->id }}-{{ $form->id }}">
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $form->name }}</div>
                                        <div class="d-flex flex-wrap gap-1 mt-1">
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
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        <span wire:loading wire:target="{{ $target }}" class="spinner-border spinner-border-sm text-primary"></span>
                                        <div class="form-check form-switch m-0">
                                            <input type="checkbox"
                                                   class="form-check-input fs-5 m-0"
                                                   style="cursor: pointer"
                                                   wire:click="{{ $target }}"
                                                   wire:loading.attr="disabled"
                                                   wire:target="{{ $target }}"
                                                   @checked($checked)>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
