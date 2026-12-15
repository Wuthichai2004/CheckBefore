<x-app-layout>
    <x-ui.page-header :title="$form->name" :subtitle="$form->description" icon="bi-ui-checks">
        <x-slot:actions>
            <a href="{{ auth()->user()->hasAnyRole(['super-admin', 'school-admin']) ? route('forms.index') : route('dashboard') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>กลับ
            </a>
            @can('update', $form)
                <a href="{{ route('forms.edit', $form) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i>แก้ไขแบบฟอร์ม
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mb-3 d-flex flex-wrap gap-2">
        @if ($form->isCentral())
            <span class="badge bg-info-subtle text-info-emphasis">แบบฟอร์มกลาง (อ่านอย่างเดียวสำหรับโรงเรียน)</span>
        @else
            <span class="badge bg-primary-subtle text-primary">แบบฟอร์มของโรงเรียน</span>
        @endif
        <span class="badge bg-secondary-subtle text-dark">
            <i class="bi {{ $form->vehicleTypeIcon() }} me-1"></i>{{ $form->vehicleTypeLabel() }}
        </span>
        <x-ui.status-badge :active="$form->is_active" />
    </div>

    @foreach ($form->categories as $catIndex => $category)
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">{{ $catIndex + 1 }}. {{ $category->name }}</h2>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($category->items as $itemIndex => $item)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3 py-3">
                        <div>
                            <div class="fw-semibold">{{ $catIndex + 1 }}.{{ $itemIndex + 1 }} {{ $item->title }}</div>
                            @if ($item->description)
                                <div class="small text-muted">{{ $item->description }}</div>
                            @endif
                        </div>
                        @if ($item->imageUrl())
                            <img src="{{ $item->imageUrl() }}" data-lightbox class="thumb" alt="รูปประกอบ {{ $item->title }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</x-app-layout>
