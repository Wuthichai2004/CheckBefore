<?php

namespace App\Livewire\Inspections;

use App\Models\Branch;
use App\Models\Form;
use App\Models\Inspection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class InspectionHistory extends Component
{
    use WithPagination;

    public string $branchId = '';
    public string $formId = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['branchId', 'formId', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $isSchoolAdmin = $user->hasRole('school-admin');
        $isInspector = $user->hasRole('inspector');

        $inspections = Inspection::visibleTo($user)
            ->with(['branch', 'vehicle', 'user'])
            ->when($isSchoolAdmin && $this->branchId !== '', fn ($q) => $q->where('branch_id', $this->branchId))
            ->when($this->formId !== '', fn ($q) => $q->where('form_id', $this->formId))
            ->when($this->dateFrom !== '', fn ($q) => $q->whereDate('inspected_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn ($q) => $q->whereDate('inspected_at', '<=', $this->dateTo))
            ->latest('inspected_at')
            ->paginate(15);

        $usedFormIds = Inspection::visibleTo($user)->distinct()->pluck('form_id');

        $forms = Form::withTrashed()
            ->when(
                ! $isSchoolAdmin,
                fn ($q) => $q->where(fn ($sub) => $sub
                    ->whereIn('id', $usedFormIds)
                    ->orWhereHas('branches', fn ($b) => $b->where('branches.id', $user->branch_id)))
            )
            ->orderBy('name')
            ->get();

        return view('livewire.inspections.inspection-history', [
            'isSchoolAdmin' => $isSchoolAdmin,
            'isInspector' => $isInspector,
            'inspections' => $inspections,
            'branches' => $isSchoolAdmin ? Branch::orderBy('name')->get() : collect(),
            'forms' => $forms,
        ]);
    }
}
