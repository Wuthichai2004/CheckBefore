<?php

namespace App\Livewire\Inspector;

use App\Models\Form;
use App\Models\Vehicle;
use App\Services\InspectionRecorder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class InspectionForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public Form $form;
    public ?int $vehicle_id = null;
    public bool $showAllVehicles = false;
    public string $mileage = '';
    public string $note = '';

    public array $results = [];
    public array $itemNotes = [];
    public array $photos = [];
    public array $missingItemIds = [];

    public function mount(Form $form): void
    {
        Gate::authorize('inspect', $form);
        $this->form = $form->load('categories.items');
    }

    public function updatedShowAllVehicles(): void
    {
        if (! $this->showAllVehicles && $this->vehicle_id && $this->form->vehicle_type) {
            $vehicle = Vehicle::where('branch_id', Auth::user()->branch_id)->find($this->vehicle_id);
            if (! $vehicle || ! str_starts_with($vehicle->vehicle_type, $this->form->vehicle_type)) {
                $this->vehicle_id = null;
            }
        }
    }

    public function updatedResults(): void
    {
        if (! empty($this->missingItemIds)) {
            $this->missingItemIds = array_values(array_filter(
                $this->missingItemIds,
                fn (int $id) => empty($this->results[$id])
            ));
        }
    }

    public function removePhoto(int $itemId): void
    {
        unset($this->photos[$itemId]);
    }

    public function submit(InspectionRecorder $recorder): void
    {
        Gate::authorize('inspect', $this->form);

        $user = Auth::user();
        $allItems = $this->form->categories->flatMap(fn ($cat) => $cat->items);

        $this->missingItemIds = $allItems
            ->filter(fn ($item) => empty($this->results[$item->id]) || ! in_array($this->results[$item->id], ['pass', 'fail'], true))
            ->pluck('id')
            ->values()
            ->all();

        $this->validate([
            'vehicle_id' => [
                'required',
                Rule::exists('vehicles', 'id')
                    ->where('school_id', $user->school_id)
                    ->where('branch_id', $user->branch_id)
                    ->where('is_active', true),
            ],
            'mileage' => ['required', 'integer', 'min:0', 'max:9999999'],
            'note' => ['nullable', 'string', 'max:1000'],
            'itemNotes.*' => ['nullable', 'string', 'max:500'],
            'photos.*' => ['nullable', 'image', 'max:5120'],
        ], [], [
            'vehicle_id' => 'รถที่ตรวจ',
            'mileage' => 'เลขไมล์',
            'photos.*' => 'รูปถ่ายประกอบ',
        ]);

        if (! empty($this->missingItemIds)) {
            $this->addError('results', 'กรุณาตอบข้อตรวจให้ครบทุกข้อ (เหลืออีก '.count($this->missingItemIds).' ข้อ)');
            $this->dispatch('scroll-to-missing');

            return;
        }

        $inspection = $recorder->record(
            inspector: $user,
            form: $this->form,
            vehicleId: (int) $this->vehicle_id,
            mileage: (int) $this->mileage,
            note: $this->note,
            results: $this->results,
            itemNotes: $this->itemNotes,
            photos: $this->photos
        );

        session()->flash('success', 'บันทึกผลการตรวจเรียบร้อยแล้ว');
        $this->redirect(route('inspections.show', $inspection));
    }

    public function render()
    {
        $allVehicles = Vehicle::where('branch_id', Auth::user()->branch_id)
            ->where('is_active', true)
            ->orderBy('plate_no')
            ->get();

        $recommendedType = $this->form->vehicle_type;
        $vehicles = ($recommendedType && ! $this->showAllVehicles)
            ? $allVehicles->filter(fn (Vehicle $v) => str_starts_with($v->vehicle_type, $recommendedType))->values()
            : $allVehicles;

        $totalItems = $this->form->categories->sum(fn ($c) => $c->items->count());
        $answeredCount = collect($this->results)->filter(fn ($v) => in_array($v, ['pass', 'fail'], true))->count();

        return view('livewire.inspector.inspection-form', [
            'vehicles' => $vehicles,
            'allVehiclesCount' => $allVehicles->count(),
            'recommendedType' => $recommendedType,
            'totalItems' => $totalItems,
            'answeredCount' => $answeredCount,
            'progressPercent' => $totalItems > 0 ? (int) round(($answeredCount / $totalItems) * 100) : 0,
        ]);
    }
}
