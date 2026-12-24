<?php

namespace App\Http\Controllers;

use App\Models\FormItem;
use App\Models\InspectionAnswer;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StorageFileController extends Controller
{
    private const ALLOWED_EXTENSIONS = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
    ];

    public function __invoke(Request $request, string $path): StreamedResponse
    {
        if (str_contains($path, '..')) {
            abort(404);
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! isset(self::ALLOWED_EXTENSIONS[$extension])) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            abort(404);
        }

        $this->authorizeMediaAccess($request->user(), $path);

        $detectedMime = (string) ($disk->mimeType($path) ?: '');
        $mime = str_starts_with($detectedMime, 'image/') && $detectedMime !== 'image/svg+xml'
            ? $detectedMime
            : self::ALLOWED_EXTENSIONS[$extension];

        return $disk->response($path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    protected function authorizeMediaAccess(User $user, string $path): void
    {
        [$directory] = explode('/', $path, 2);

        if ($directory === 'school-logos') {
            $school = School::where('logo_path', $path)->first();
            if (! $school) {
                abort(404);
            }
            abort_unless($user->hasRole('super-admin') || (int) $user->school_id === (int) $school->id, 403);

            return;
        }

        if ($directory === 'form-items') {
            $item = FormItem::with(['category.form' => fn ($q) => $q->withoutGlobalScopes()->withTrashed()])
                ->where('image_path', $path)
                ->first();
            $form = $item?->category?->form;

            if (! $form) {
                abort(404);
            }

            if ($form->isCentral()) {
                return;
            }

            abort_unless($user->hasRole('super-admin') || (int) $user->school_id === (int) $form->school_id, 403);

            return;
        }

        if ($directory === 'inspection-photos') {
            $answer = InspectionAnswer::with(['inspection' => fn ($q) => $q->withoutGlobalScopes()])
                ->where('photo_path', $path)
                ->first();
            $inspection = $answer?->inspection;

            if (! $inspection) {
                abort(404);
            }

            abort_unless(Gate::forUser($user)->allows('view', $inspection), 403);

            return;
        }

        abort(404);
    }
}
