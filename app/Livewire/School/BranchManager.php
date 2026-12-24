<?php

namespace App\Livewire\School;

use App\Models\Branch;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class BranchManager extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    #[Locked]
    public ?int $editingId = null;
    public string $name = '';
    public string $address = '';
    public bool $is_active = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->address = '';
        $this->is_active = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $branch = Branch::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $branch->id;
        $this->name = $branch->name;
        $this->address = $branch->address ?? '';
        $this->is_active = $branch->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ], [], ['name' => 'ชื่อสาขา', 'address' => 'ที่อยู่']);

        if ($this->editingId) {
            Branch::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'แก้ไขข้อมูลสาขาเรียบร้อยแล้ว');
        } else {
            Branch::create([
                ...$validated,
                'school_id' => Auth::user()->school_id,
            ]);
            session()->flash('success', 'เพิ่มสาขาเรียบร้อยแล้ว');
        }

        $this->showModal = false;
    }

    public function toggleActive(int $id): void
    {
        $branch = Branch::findOrFail($id);
        $branch->update(['is_active' => ! $branch->is_active]);
        session()->flash('success', $branch->is_active ? 'เปิดใช้งานสาขาแล้ว' : 'ปิดใช้งานสาขาแล้ว');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.school.branch-manager', [
            'branches' => Branch::withCount(['vehicles', 'forms', 'inspections'])
                ->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->orderBy('name')
                ->paginate(12),
        ]);
    }
}
