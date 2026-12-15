<?php

namespace App\Livewire\Users;

use App\Models\Branch;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterScopeId = '';

    public bool $showModal = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $username = '';
    public string $phone = '';
    public string $password = '';
    public ?int $school_id = null;
    public ?int $branch_id = null;
    public bool $is_active = true;

    public function targetRole(): string
    {
        return match (Auth::user()->roleName()) {
            'super-admin' => 'school-admin',
            'school-admin' => 'branch-admin',
            default => 'inspector',
        };
    }

    public function pageMeta(): array
    {
        return match ($this->targetRole()) {
            'school-admin' => ['title' => 'บัญชี School Admin', 'subtitle' => 'สร้างและจัดการบัญชีผู้ดูแลแต่ละโรงเรียน', 'add' => 'เพิ่ม School Admin'],
            'branch-admin' => ['title' => 'บัญชี Branch Admin', 'subtitle' => 'สร้าง แก้ไข และปิดการใช้งานผู้ดูแลสาขา', 'add' => 'เพิ่ม Branch Admin'],
            default => ['title' => 'บัญชีผู้ตรวจ', 'subtitle' => 'สร้าง แก้ไข และปิดการใช้งานผู้ตรวจในสาขา', 'add' => 'เพิ่มผู้ตรวจ'],
        };
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterScopeId(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->username = '';
        $this->phone = '';
        $this->password = '';
        $this->school_id = Auth::user()->school_id;
        $this->branch_id = Auth::user()->branch_id;
        $this->is_active = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $user = $this->scopedQuery()->findOrFail($id);
        $this->resetValidation();
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->phone = (string) ($user->phone ?? '');
        $this->password = '';
        $this->school_id = $user->school_id;
        $this->branch_id = $user->branch_id;
        $this->is_active = $user->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->username = Str::lower(trim($this->username));
        $rawPhone = trim($this->phone);
        $normalizedPhone = $rawPhone === '' ? null : (User::normalizePhone($rawPhone) ?? $rawPhone);
        $this->phone = $normalizedPhone ?? '';
        $role = $this->targetRole();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($this->editingId)],
            'phone' => ['nullable', 'regex:/^0\d{8,9}$/', Rule::unique('users', 'phone')->ignore($this->editingId)],
            'password' => $this->editingId ? ['nullable', 'string', Password::defaults()] : ['required', 'string', Password::defaults()],
            'is_active' => ['boolean'],
        ];

        if ($role === 'school-admin') {
            $rules['school_id'] = ['required', 'exists:schools,id'];
        } elseif ($role === 'branch-admin') {
            $rules['branch_id'] = [
                'required',
                Rule::exists('branches', 'id')->where('school_id', Auth::user()->school_id),
            ];
        }

        $this->validate($rules, [
            'phone.regex' => 'กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง (เช่น 0812345678)',
        ], [
            'name' => 'ชื่อ-นามสกุล',
            'username' => 'ชื่อผู้ใช้',
            'phone' => 'เบอร์โทรศัพท์',
            'password' => 'รหัสผ่าน',
            'school_id' => 'โรงเรียน',
            'branch_id' => 'สาขา',
        ]);

        $data = [
            'name' => $this->name,
            'username' => $this->username,
            'phone' => $normalizedPhone,
            'is_active' => $this->is_active,
            'school_id' => $role === 'school-admin' ? $this->school_id : Auth::user()->school_id,
            'branch_id' => match ($role) {
                'school-admin' => null,
                'branch-admin' => $this->branch_id,
                default => Auth::user()->branch_id,
            },
        ];

        if ($this->password !== '') {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editingId) {
            $user = $this->scopedQuery()->findOrFail($this->editingId);
            $user->update($data);
            session()->flash('success', 'แก้ไขบัญชีผู้ใช้เรียบร้อยแล้ว');
        } else {
            $user = User::create($data);
            $user->syncRoles([$role]);
            session()->flash('success', 'สร้างบัญชีผู้ใช้เรียบร้อยแล้ว');
        }

        $this->showModal = false;
    }

    public function toggleActive(int $id): void
    {
        $user = $this->scopedQuery()->findOrFail($id);
        $user->update(['is_active' => ! $user->is_active]);
        session()->flash('success', $user->is_active ? 'เปิดใช้งานบัญชีแล้ว' : 'ปิดใช้งานบัญชีแล้ว');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    protected function scopedQuery()
    {
        $auth = Auth::user();
        $role = $this->targetRole();

        return User::role($role)
            ->with(['school', 'branch'])
            ->when($role === 'branch-admin', fn ($q) => $q->where('school_id', $auth->school_id))
            ->when($role === 'inspector', fn ($q) => $q->where('school_id', $auth->school_id)->where('branch_id', $auth->branch_id));
    }

    public function render()
    {
        $role = $this->targetRole();

        $users = $this->scopedQuery()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('username', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")))
            ->when($this->filterScopeId !== '' && $role === 'school-admin', fn ($q) => $q->where('school_id', $this->filterScopeId))
            ->when($this->filterScopeId !== '' && $role === 'branch-admin', fn ($q) => $q->where('branch_id', $this->filterScopeId))
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.users.user-manager', [
            'meta' => $this->pageMeta(),
            'role' => $role,
            'users' => $users,
            'schools' => $role === 'school-admin' ? School::orderBy('name')->get() : collect(),
            'branches' => $role === 'branch-admin' ? Branch::orderBy('name')->get() : collect(),
        ]);
    }
}
