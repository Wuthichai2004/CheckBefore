<?php

namespace App\Livewire\Branch;

use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class VehicleManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterType = '';
    public bool $showModal = false;
    #[Locked]
    public ?int $editingId = null;
    public string $plate_no = '';
    public string $province = 'กรุงเทพมหานคร';
    public string $vehicle_type = '';
    public bool $is_active = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterType(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->plate_no = '';
        $this->province = 'กรุงเทพมหานคร';
        $this->vehicle_type = config('checkbefore.vehicle_types.0', 'รถยนต์เกียร์อัตโนมัติ');
        $this->is_active = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $vehicle = $this->scopedQuery()->findOrFail($id);
        $this->resetValidation();
        $this->editingId = $vehicle->id;
        $this->plate_no = $vehicle->plate_no;
        $this->province = $vehicle->province;
        $this->vehicle_type = $vehicle->vehicle_type;
        $this->is_active = $vehicle->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $auth = Auth::user();
        $this->plate_no = trim($this->plate_no);

        $validated = $this->validate([
            'plate_no' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_no')
                    ->where('school_id', $auth->school_id)
                    ->where('province', $this->province)
                    ->ignore($this->editingId),
            ],
            'province' => ['required', 'string', 'max:100'],
            'vehicle_type' => ['required', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ], [], [
            'plate_no' => 'ทะเบียนรถ',
            'province' => 'จังหวัด',
            'vehicle_type' => 'ประเภทรถ',
        ]);

        if ($this->editingId) {
            $this->scopedQuery()->findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'แก้ไขข้อมูลรถเรียบร้อยแล้ว');
        } else {
            Vehicle::create([
                ...$validated,
                'school_id' => $auth->school_id,
                'branch_id' => $auth->branch_id,
            ]);
            session()->flash('success', 'เพิ่มรถเรียบร้อยแล้ว');
        }

        $this->showModal = false;
    }

    public function toggleActive(int $id): void
    {
        $vehicle = $this->scopedQuery()->findOrFail($id);
        $vehicle->update(['is_active' => ! $vehicle->is_active]);
        session()->flash('success', $vehicle->is_active ? 'เปิดใช้งานรถแล้ว' : 'ปิดใช้งานรถแล้ว');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    protected function scopedQuery()
    {
        return Vehicle::where('branch_id', Auth::user()->branch_id);
    }

    public function render()
    {
        return view('livewire.branch.vehicle-manager', [
            'vehicles' => $this->scopedQuery()
                ->withCount('inspections')
                ->when($this->search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                    ->where('plate_no', 'like', "%{$this->search}%")
                    ->orWhere('province', 'like', "%{$this->search}%")
                    ->orWhere('vehicle_type', 'like', "%{$this->search}%")))
                ->when($this->filterType !== '', fn ($q) => $q->where('vehicle_type', 'like', $this->filterType.'%'))
                ->orderBy('plate_no')
                ->paginate(12),
            'provinces' => config('checkbefore.provinces', []),
            'vehicleTypes' => config('checkbefore.vehicle_types', []),
        ]);
    }
}
