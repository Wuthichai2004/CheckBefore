<?php

namespace App\Livewire\School;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class SchoolSettings extends Component
{
    use WithFileUploads;

    public string $name = '';
    public $logo = null;
    #[Locked]
    public ?string $currentLogo = null;

    public function mount(): void
    {
        $school = Auth::user()->school;
        $this->name = $school->name;
        $this->currentLogo = $school->logo_path;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ], [], ['name' => 'ชื่อโรงเรียน', 'logo' => 'โลโก้โรงเรียน']);

        $school = Auth::user()->school;
        $data = ['name' => $this->name];

        if ($this->logo) {
            if ($school->logo_path && ! str_starts_with($school->logo_path, 'images/')) {
                Storage::disk('public')->delete($school->logo_path);
            }
            $data['logo_path'] = $this->logo->store('school-logos', 'public');
            $this->currentLogo = $data['logo_path'];
            $this->logo = null;
        }

        $school->update($data);
        $this->dispatch('school-brand-updated', name: $school->name, logoUrl: $school->logoUrl());
        session()->flash('success', 'บันทึกตั้งค่าโรงเรียนเรียบร้อยแล้ว');
    }

    public function removeLogo(): void
    {
        $school = Auth::user()->school;
        if ($school->logo_path) {
            if (! str_starts_with($school->logo_path, 'images/')) {
                Storage::disk('public')->delete($school->logo_path);
            }
            $school->update(['logo_path' => null]);
        }
        $this->currentLogo = null;
        $this->logo = null;
        $this->dispatch('school-brand-updated', name: $school->name, logoUrl: null);
        session()->flash('success', 'ลบโลโก้โรงเรียนแล้ว');
    }

    public function render()
    {
        return view('livewire.school.school-settings');
    }
}
