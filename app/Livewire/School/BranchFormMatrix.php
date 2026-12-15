<?php

namespace App\Livewire\School;

use App\Models\Branch;
use App\Models\Form;
use Livewire\Component;

class BranchFormMatrix extends Component
{
    public function toggleAssignment(int $branchId, int $formId): void
    {
        $branch = Branch::findOrFail($branchId);
        $form = Form::active()->findOrFail($formId);

        $branch->forms()->toggle($form->id);
        session()->flash('success', "อัปเดตสิทธิ์ใช้แบบฟอร์มของ {$branch->name} แล้ว");
    }

    public function render()
    {
        return view('livewire.school.branch-form-matrix', [
            'branches' => Branch::with('forms')->orderBy('name')->get(),
            'forms' => Form::active()
                ->orderByRaw('CASE WHEN school_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
