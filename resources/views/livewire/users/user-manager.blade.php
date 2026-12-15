<div>
    <x-ui.page-header :title="$meta['title']" :subtitle="$meta['subtitle']" icon="bi-people">
        <x-slot:actions>
            <button wire:click="create" class="btn btn-primary btn-touch px-3">
                <i class="bi bi-person-plus me-1"></i>{{ $meta['add'] }}
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.flash />

    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2">
                <div class="{{ $role === 'inspector' ? 'col-12' : 'col-md-7' }}">
                    <div class="cb-search-wrap">
                        <i class="bi bi-search cb-search-icon"></i>
                        <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="ค้นหาชื่อ, username หรือเบอร์โทร...">
                    </div>
                </div>
                @if ($role === 'school-admin')
                    <div class="col-md-5">
                        <select wire:model.live="filterScopeId" class="form-select">
                            <option value="">ทุกโรงเรียน</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($role === 'branch-admin')
                    <div class="col-md-5">
                        <select wire:model.live="filterScopeId" class="form-select">
                            <option value="">ทุกสาขา</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ชื่อ-นามสกุล</th>
                        <th>Username</th>
                        <th>เบอร์โทรศัพท์</th>
                        @if ($role === 'school-admin')
                            <th>โรงเรียน</th>
                        @elseif ($role === 'branch-admin')
                            <th>สาขา</th>
                        @endif
                        <th class="text-center">สถานะ</th>
                        <th class="text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cb-avatar cb-avatar-sm">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $user->username }}</span></td>
                            <td class="text-nowrap">
                                @if ($user->phone)
                                    <span class="small font-monospace"><i class="bi bi-telephone text-muted me-1"></i>{{ $user->phone }}</span>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                            @if ($role === 'school-admin')
                                <td>{{ $user->school?->name ?? '-' }}</td>
                            @elseif ($role === 'branch-admin')
                                <td>{{ $user->branch?->name ?? '-' }}</td>
                            @endif
                            <td class="text-center"><x-ui.status-badge :active="$user->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <button wire:click="edit({{ $user->id }})" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>แก้ไข
                                </button>
                                <button wire:click="toggleActive({{ $user->id }})" class="btn btn-sm {{ $user->is_active ? 'btn-light' : 'btn-outline-success' }}">
                                    {{ $user->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $role === 'inspector' ? 5 : 6 }}"><x-ui.empty icon="bi-people" message="ยังไม่มีบัญชีผู้ใช้" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            @forelse ($users as $user)
                <div class="cb-mobile-card">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="cb-avatar cb-avatar-sm">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <div class="fw-bold text-truncate">{{ $user->name }}</div>
                                <div class="small text-muted font-monospace">{{ $user->username }}</div>
                            </div>
                        </div>
                        <x-ui.status-badge :active="$user->is_active" />
                    </div>

                    @if ($user->phone)
                        <div class="small text-muted font-monospace mb-1"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</div>
                    @endif

                    @if ($role === 'school-admin' && $user->school)
                        <div class="small text-muted mb-2"><i class="bi bi-building me-1"></i>{{ $user->school->name }}</div>
                    @elseif ($role === 'branch-admin' && $user->branch)
                        <div class="small text-muted mb-2"><i class="bi bi-shop me-1"></i>{{ $user->branch->name }}</div>
                    @endif

                    <div class="d-flex gap-2 mt-2">
                        <button wire:click="edit({{ $user->id }})" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="bi bi-pencil me-1"></i>แก้ไข
                        </button>
                        <button wire:click="toggleActive({{ $user->id }})" class="btn btn-sm {{ $user->is_active ? 'btn-light' : 'btn-outline-success' }} flex-grow-1">
                            {{ $user->is_active ? 'ปิดใช้งาน' : 'เปิดใช้งาน' }}
                        </button>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="bi-people" message="ยังไม่มีบัญชีผู้ใช้" />
            @endforelse
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white">{{ $users->links() }}</div>
        @endif
    </div>

    <x-ui.modal :show="$showModal" :title="$editingId ? 'แก้ไขบัญชีผู้ใช้' : $meta['add']">
        <form wire:submit="save">
            <div class="modal-body">
                @if ($role === 'school-admin')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">โรงเรียน <span class="text-danger">*</span></label>
                        <select wire:model="school_id" class="form-select @error('school_id') is-invalid @enderror" required>
                            <option value="">-- เลือกโรงเรียน --</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                        @error('school_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @elseif ($role === 'branch-admin')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">สาขา <span class="text-danger">*</span></label>
                        <select wire:model="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                            <option value="">-- เลือกสาขา --</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                        @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                    <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input wire:model="username" type="text" class="form-control @error('username') is-invalid @enderror" placeholder="ภาษาอังกฤษ ตัวเลข - หรือ _" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
                    <input wire:model="phone" type="tel" inputmode="tel" class="form-control @error('phone') is-invalid @enderror" placeholder="เช่น 0812345678 (ใช้รับ OTP ลืมรหัสผ่าน)">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        รหัสผ่าน @if (! $editingId)<span class="text-danger">*</span>@endif
                    </label>
                    <input wire:model="password" type="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="{{ $editingId ? 'เว้นว่างไว้หากไม่ต้องการเปลี่ยน' : 'อย่างน้อย 8 ตัวอักษร' }}" {{ $editingId ? '' : 'required' }}>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch">
                    <input wire:model="is_active" id="userActive" type="checkbox" class="form-check-input">
                    <label for="userActive" class="form-check-label">เปิดใช้งาน</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" wire:click="closeModal" class="btn btn-light">ยกเลิก</button>
                <button type="submit" class="btn btn-primary px-4">บันทึก</button>
            </div>
        </form>
    </x-ui.modal>
</div>
