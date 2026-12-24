<?php

namespace App\Livewire\Admin;

use App\Models\School;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class SchoolsTable extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    #[Locked]
    public ?int $editingId = null;
    public string $name = '';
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
        $this->is_active = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $school = School::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $school->id;
        $this->name = $school->name;
        $this->is_active = $school->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ], [], ['name' => 'ชื่อโรงเรียน']);

        if ($this->editingId) {
            School::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'แก้ไขข้อมูลโรงเรียนเรียบร้อยแล้ว');
        } else {
            School::create($validated);
            session()->flash('success', 'สร้างโรงเรียนเรียบร้อยแล้ว');
        }

        $this->showModal = false;
    }

    public function toggleActive(int $id): void
    {
        $school = School::findOrFail($id);
        $school->update(['is_active' => ! $school->is_active]);
        session()->flash('success', $school->is_active ? 'เปิดใช้งานโรงเรียนแล้ว' : 'ปิดใช้งานโรงเรียนแล้ว');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.admin.schools-table', [
            'schools' => School::withCount(['branches', 'users', 'vehicles'])
                ->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->orderBy('name')
                ->paginate(12),
        ]);
    }
}
