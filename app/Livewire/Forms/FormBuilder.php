<?php

namespace App\Livewire\Forms;

use App\Models\Form;
use App\Services\FormBuilderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormBuilder extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Form $formModel = null;
    public string $name = '';
    public string $vehicle_type = '';
    public string $description = '';
    public bool $is_active = true;

    public array $categories = [];

    public array $uploads = [];

    public function mount(?Form $form = null): void
    {
        if ($form && $form->exists) {
            Gate::authorize('update', $form);
            $this->loadExistingForm($form);
        }

        if (empty($this->categories)) {
            $this->categories[] = $this->blankCategory();
        }
    }

    protected function blankCategory(): array
    {
        return [
            'uid' => 'cat_'.Str::lower(Str::random(8)),
            'id' => null,
            'name' => '',
            'items' => [$this->blankItem()],
        ];
    }

    protected function loadExistingForm(Form $form): void
    {
        $this->formModel = $form->load('categories.items');
        $this->name = $form->name;
        $this->vehicle_type = $form->vehicle_type ?? '';
        $this->description = $form->description ?? '';
        $this->is_active = $form->is_active;

        foreach ($form->categories as $category) {
            $items = $category->items->map(fn ($item) => [
                'uid' => 'item_'.$item->id,
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description ?? '',
                'image_path' => $item->image_path,
                'remove_image' => false,
            ])->all();

            $this->categories[] = [
                'uid' => 'cat_'.$category->id,
                'id' => $category->id,
                'name' => $category->name,
                'items' => $items ?: [$this->blankItem()],
            ];
        }
    }

    protected function blankItem(): array
    {
        return [
            'uid' => 'new_'.Str::lower(Str::random(8)),
            'id' => null,
            'title' => '',
            'description' => '',
            'image_path' => null,
            'remove_image' => false,
        ];
    }

    public function addCategory(): void
    {
        $this->categories[] = $this->blankCategory();
    }

    public function removeCategory(int $catIndex): void
    {
        if (count($this->categories) <= 1) {
            return;
        }
        foreach ($this->categories[$catIndex]['items'] as $item) {
            unset($this->uploads[$item['uid']]);
        }
        unset($this->categories[$catIndex]);
        $this->categories = array_values($this->categories);
    }

    public function addItem(int $catIndex): void
    {
        $this->categories[$catIndex]['items'][] = $this->blankItem();
    }

    public function removeItem(int $catIndex, int $itemIndex): void
    {
        if (count($this->categories[$catIndex]['items']) <= 1) {
            return;
        }
        $uid = $this->categories[$catIndex]['items'][$itemIndex]['uid'];
        unset($this->uploads[$uid]);
        unset($this->categories[$catIndex]['items'][$itemIndex]);
        $this->categories[$catIndex]['items'] = array_values($this->categories[$catIndex]['items']);
    }

    public function removeItemImage(int $catIndex, int $itemIndex): void
    {
        $uid = $this->categories[$catIndex]['items'][$itemIndex]['uid'];
        $this->categories[$catIndex]['items'][$itemIndex]['remove_image'] = true;
        unset($this->uploads[$uid]);
    }

    public function save(FormBuilderService $service): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*.name' => ['required', 'string', 'max:255'],
            'categories.*.items' => ['required', 'array', 'min:1'],
            'categories.*.items.*.title' => ['required', 'string', 'max:255'],
            'categories.*.items.*.description' => ['nullable', 'string', 'max:500'],
            'uploads.*' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'name' => 'ชื่อแบบฟอร์ม',
            'categories.*.name' => 'ชื่อหมวดหมู่',
            'categories.*.items.*.title' => 'หัวข้อตรวจ',
            'uploads.*' => 'รูปประกอบ',
        ]);

        if ($this->formModel) {
            Gate::authorize('update', $this->formModel);
        }

        $service->save(
            existingForm: $this->formModel,
            formData: [
                'school_id' => Auth::user()->hasRole('super-admin') ? null : Auth::user()->school_id,
                'name' => $this->name,
                'vehicle_type' => $this->vehicle_type ?: null,
                'description' => $this->description ?: null,
                'is_active' => $this->is_active,
            ],
            categories: $this->categories,
            uploads: $this->uploads
        );

        session()->flash('success', $this->formModel ? 'บันทึกการแก้ไขแบบฟอร์มแล้ว' : 'สร้างแบบฟอร์มเรียบร้อยแล้ว');
        $this->redirect(route('forms.index'));
    }

    public function render()
    {
        return view('livewire.forms.form-builder');
    }
}
