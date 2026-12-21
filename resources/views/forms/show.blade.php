<x-app-layout>
    <x-ui.page-header :title="$form->name" :subtitle="$form->description" icon="bi-ui-checks">
        <x-slot:actions>
            <a href="{{ auth()->user()->hasAnyRole(['super-admin', 'school-admin']) ? route('forms.index') : route('dashboard') }}" class="btn btn-light btn-touch px-3">
                <i class="bi bi-arrow-left"></i>กลับ
            </a>
            @can('update', $form)
                <a href="{{ route('forms.edit', $form) }}" class="btn btn-primary btn-touch px-3">
                    <i class="bi bi-pencil"></i>แก้ไขแบบฟอร์ม
                </a>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
        @if ($form->isCentral())
            <span class="badge rounded-pill cb-badge-central px-3 py-2">
                <i class="bi bi-globe2 me-1"></i>แบบฟอร์มกลาง (อ่านอย่างเดียวสำหรับโรงเรียน)
            </span>
        @else
            <span class="badge rounded-pill cb-badge-school px-3 py-2">
                <i class="bi bi-building me-1"></i>แบบฟอร์มของโรงเรียน
            </span>
        @endif
        <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
            <i class="bi {{ $form->vehicleTypeIcon() }} me-1"></i>{{ $form->vehicleTypeLabel() }}
        </span>
        <x-ui.status-badge :active="$form->is_active" />
    </div>

    @foreach ($form->categories as $catIndex => $category)
        <div class="card overflow-hidden mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0">{{ $catIndex + 1 }}. {{ $category->name }}</h2>
                <span class="badge rounded-pill bg-light text-muted border cb-stat-value">{{ $category->items->count() }} ข้อ</span>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($category->items as $itemIndex => $item)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3 py-3">
                        <div class="min-w-0">
                            <div class="fw-semibold">{{ $catIndex + 1 }}.{{ $itemIndex + 1 }} {{ $item->title }}</div>
                            @if ($item->description)
                                <div class="small text-muted mt-1">{{ $item->description }}</div>
                            @endif
                        </div>
                        @if ($item->imageUrl())
                            <img src="{{ $item->imageUrl() }}" data-lightbox class="thumb flex-shrink-0" alt="รูปประกอบ {{ $item->title }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</x-app-layout>
