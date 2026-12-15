<?php

namespace App\Livewire\School;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BranchReport extends Component
{
    public string $dateFrom = '';
    public string $dateTo = '';

    public function clearFilters(): void
    {
        $this->reset(['dateFrom', 'dateTo']);
    }

    public function render()
    {
        $schoolId = Auth::user()->school_id;

        $branches = Branch::with(['forms' => fn ($q) => $q->where('forms.is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $inspectorsByBranch = User::role('inspector')
            ->where('school_id', $schoolId)
            ->withCount(['inspections' => function ($q) {
                $q->when($this->dateFrom !== '', fn ($sub) => $sub->whereDate('inspected_at', '>=', $this->dateFrom))
                    ->when($this->dateTo !== '', fn ($sub) => $sub->whereDate('inspected_at', '<=', $this->dateTo));
            }])
            ->orderBy('name')
            ->get()
            ->groupBy('branch_id');

        return view('livewire.school.branch-report', [
            'branches' => $branches,
            'inspectorsByBranch' => $inspectorsByBranch,
        ]);
    }
}
