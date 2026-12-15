<?php

namespace App\Livewire\Forms;

use App\Models\Form;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class FormList extends Component
{
    public string $search = '';

    public function deleteForm(int $id): void
    {
        $form = Form::findOrFail($id);
        Gate::authorize('delete', $form);

        $form->delete();
        session()->flash('success', 'ลบแบบฟอร์มเรียบร้อยแล้ว');
    }

    public function toggleActive(int $id): void
    {
        $form = Form::findOrFail($id);
        Gate::authorize('update', $form);

        $form->update(['is_active' => ! $form->is_active]);
        session()->flash('success', $form->is_active ? 'เปิดใช้งานแบบฟอร์มแล้ว' : 'ปิดใช้งานแบบฟอร์มแล้ว');
    }

    public function render()
    {
        $isSuperAdmin = Auth::user()->hasRole('super-admin');

        $forms = Form::withCount(['categories', 'items'])
            ->when($isSuperAdmin, fn ($q) => $q->central())
            ->when(! $isSuperAdmin, fn ($q) => $q->where(fn ($sub) => $sub
                ->whereNotNull('school_id')
                ->orWhere(fn ($central) => $central->whereNull('school_id')->where('is_active', true))))
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderByRaw('CASE WHEN school_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();

        return view('livewire.forms.form-list', [
            'isSuperAdmin' => $isSuperAdmin,
            'forms' => $forms,
        ]);
    }
}
