<?php

namespace App\Livewire\Inspections;

use App\Models\Branch;
use App\Models\Form;
use App\Models\Inspection;
use App\Models\School;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class InspectionHistory extends Component
{
    use WithPagination;

    public string $schoolId = '';
    public string $branchId = '';
    public string $formId = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    public function updatedSchoolId(): void
    {
        $this->branchId = '';
        $this->resetPage();
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['schoolId', 'branchId', 'formId', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('super-admin');
        $isSchoolAdmin = $user->hasRole('school-admin');
        $isInspector = $user->hasRole('inspector');

        $inspections = Inspection::visibleTo($user)
            ->with(['school', 'branch', 'vehicle', 'user'])
            ->when($isSuperAdmin && $this->schoolId !== '', fn ($q) => $q->where('school_id', $this->schoolId))
            ->when(($isSchoolAdmin || $isSuperAdmin) && $this->branchId !== '', fn ($q) => $q->where('branch_id', $this->branchId))
            ->when($this->formId !== '', fn ($q) => $q->where('form_id', $this->formId))
            ->when($this->dateFrom !== '', fn ($q) => $q->whereDate('inspected_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn ($q) => $q->whereDate('inspected_at', '<=', $this->dateTo))
            ->latest('inspected_at')
            ->paginate(15);

        $usedFormIds = Inspection::visibleTo($user)->distinct()->pluck('form_id');

        $forms = Form::withTrashed()
            ->when(
                $isSuperAdmin && $this->schoolId !== '',
                fn ($q) => $q->where(fn ($sub) => $sub->whereNull('school_id')->orWhere('school_id', $this->schoolId))
            )
            ->when(
                ! $isSchoolAdmin && ! $isSuperAdmin,
                fn ($q) => $q->where(fn ($sub) => $sub
                    ->whereIn('id', $usedFormIds)
                    ->orWhereHas('branches', fn ($b) => $b->where('branches.id', $user->branch_id)))
            )
            ->orderBy('name')
            ->get();

        $branches = match (true) {
            $isSuperAdmin => Branch::when($this->schoolId !== '', fn ($q) => $q->where('school_id', $this->schoolId))
                ->orderBy('name')
                ->get(),
            $isSchoolAdmin => Branch::orderBy('name')->get(),
            default => collect(),
        };

        return view('livewire.inspections.inspection-history', [
            'isSuperAdmin' => $isSuperAdmin,
            'isSchoolAdmin' => $isSchoolAdmin,
            'isInspector' => $isInspector,
            'inspections' => $inspections,
            'schools' => $isSuperAdmin ? School::orderBy('name')->get() : collect(),
            'branches' => $branches,
            'forms' => $forms,
        ]);
    }
}
