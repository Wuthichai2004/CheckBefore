<?php

namespace App\Services;

use App\Models\Form;
use App\Models\Inspection;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InspectionRecorder
{
    public function record(
        User $inspector,
        Form $form,
        int $vehicleId,
        int $mileage,
        ?string $note,
        array $results,
        array $itemNotes = [],
        array $photos = []
    ): Inspection {
        return DB::transaction(function () use ($inspector, $form, $vehicleId, $mileage, $note, $results, $itemNotes, $photos) {
            $passCount = 0;
            $failCount = 0;
            $answerRows = [];
            $order = 1;

            foreach ($form->categories as $category) {
                foreach ($category->items as $item) {
                    $result = $results[$item->id];
                    $result === 'pass' ? $passCount++ : $failCount++;

                    $photoPath = ! empty($photos[$item->id])
                        ? $photos[$item->id]->store('inspection-photos', 'public')
                        : null;

                    $answerRows[] = [
                        'form_item_id' => $item->id,
                        'category_name' => $category->name,
                        'item_title' => $item->title,
                        'result' => $result,
                        'note' => trim((string) ($itemNotes[$item->id] ?? '')) ?: null,
                        'photo_path' => $photoPath,
                        'sort_order' => $order++,
                    ];
                }
            }

            $inspection = Inspection::create([
                'school_id' => $inspector->school_id,
                'branch_id' => $inspector->branch_id,
                'form_id' => $form->id,
                'vehicle_id' => $vehicleId,
                'user_id' => $inspector->id,
                'form_name' => $form->name,
                'mileage' => $mileage,
                'note' => trim((string) $note) ?: null,
                'pass_count' => $passCount,
                'fail_count' => $failCount,
                'inspected_at' => now(),
            ]);

            $inspection->answers()->createMany($answerRows);

            return $inspection;
        });
    }
}
