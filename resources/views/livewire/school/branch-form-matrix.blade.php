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
                    <div class="card h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="h6 fw-bold mb-0">{{ $branch->name }}</h2>
                                <div class="small text-muted">เปิดใช้แล้ว {{ count($assignedIds) }} ฟอร์ม</div>
                            </div>
                            <x-ui.status-badge :active="$branch->is_active" />
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach ($forms as $form)
                                @php
                                    $checked = in_array($form->id, $assignedIds, true);
                                @endphp
                                <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-3 py-3"
                                       style="cursor: pointer"
                                       wire:key="bf-{{ $branch->id }}-{{ $form->id }}-{{ $checked ? 1 : 0 }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="checkbox"
                                               class="form-check-input fs-5 m-0"
                                               wire:click="toggleAssignment({{ $branch->id }}, {{ $form->id }})"
                                               wire:loading.attr="disabled"
                                               @checked($checked)>
                                        <div>
                                            <div class="fw-semibold">{{ $form->name }}</div>
                                            @if ($form->isCentral())
                                                <span class="badge bg-info-subtle text-info-emphasis">แบบฟอร์มกลาง</span>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary">ฟอร์มของโรงเรียน</span>
                                            @endif
                                            @if ($form->vehicle_type)
                                                <span class="badge bg-secondary-subtle text-dark">
                                                    <i class="bi {{ $form->vehicleTypeIcon() }} me-1"></i>{{ $form->vehicle_type }}
                                                </span>
                                            @endif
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
