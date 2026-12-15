<?php

namespace App\Services;

use App\Models\Form;
use App\Models\FormCategory;
use App\Models\FormItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FormBuilderService
{
    public function save(?Form $existingForm, array $formData, array $categories, array $uploads = []): Form
    {
        return DB::transaction(function () use ($existingForm, $formData, $categories, $uploads) {
            if ($existingForm) {
                $existingForm->update([
                    'name' => $formData['name'],
                    'vehicle_type' => $formData['vehicle_type'],
                    'description' => $formData['description'],
                    'is_active' => $formData['is_active'],
                ]);
                $form = $existingForm;
            } else {
                $form = Form::create($formData);
            }

            $keptCategoryIds = [];

            foreach ($categories as $catIndex => $catData) {
                $category = $this->upsertCategory($form, $catData, $catIndex + 1);
                $keptCategoryIds[] = $category->id;

                $this->syncItems($category, $catData['items'], $uploads);
            }

            $this->deleteRemovedCategories($form, $keptCategoryIds);

            return $form;
        });
    }

    protected function upsertCategory(Form $form, array $catData, int $sortOrder): FormCategory
    {
        $category = ! empty($catData['id'])
            ? FormCategory::where('form_id', $form->id)->find($catData['id'])
            : null;

        if ($category) {
            $category->update([
                'name' => $catData['name'],
                'sort_order' => $sortOrder,
            ]);

            return $category;
        }

        return $form->categories()->create([
            'name' => $catData['name'],
            'sort_order' => $sortOrder,
        ]);
    }

    protected function syncItems(FormCategory $category, array $items, array $uploads): void
    {
        $keptItemIds = [];

        foreach ($items as $itemIndex => $itemData) {
            $item = ! empty($itemData['id'])
                ? FormItem::where('form_category_id', $category->id)->find($itemData['id'])
                : null;

            $imagePath = $this->resolveItemImagePath($item?->image_path, $itemData, $uploads);

            if ($item) {
                $item->update([
                    'title' => $itemData['title'],
                    'description' => $itemData['description'] ?: null,
                    'image_path' => $imagePath,
                    'sort_order' => $itemIndex + 1,
                ]);
            } else {
                $item = $category->items()->create([
                    'title' => $itemData['title'],
                    'description' => $itemData['description'] ?: null,
                    'image_path' => $imagePath,
                    'sort_order' => $itemIndex + 1,
                ]);
            }

            $keptItemIds[] = $item->id;
        }

        $category->items()->whereNotIn('id', $keptItemIds)->get()->each(function (FormItem $old) {
            if ($old->image_path) {
                Storage::disk('public')->delete($old->image_path);
            }
            $old->delete();
        });
    }

    protected function resolveItemImagePath(?string $currentPath, array $itemData, array $uploads): ?string
    {
        $uploadKey = $itemData['uid'];

        if (! empty($itemData['remove_image']) && $currentPath) {
            Storage::disk('public')->delete($currentPath);
            $currentPath = null;
        }

        if (! empty($uploads[$uploadKey])) {
            if ($currentPath) {
                Storage::disk('public')->delete($currentPath);
            }

            return $uploads[$uploadKey]->store('form-items', 'public');
        }

        return $currentPath;
    }

    protected function deleteRemovedCategories(Form $form, array $keptCategoryIds): void
    {
        $form->categories()->whereNotIn('id', $keptCategoryIds)->get()->each(function (FormCategory $oldCat) {
            $oldCat->items->each(function (FormItem $oldItem) {
                if ($oldItem->image_path) {
                    Storage::disk('public')->delete($oldItem->image_path);
                }
            });
            $oldCat->delete();
        });
    }
}
