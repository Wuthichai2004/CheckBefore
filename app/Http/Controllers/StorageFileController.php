<?php

namespace App\Http\Controllers;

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

    public function __invoke(string $path): StreamedResponse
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

        $detectedMime = (string) ($disk->mimeType($path) ?: '');
        $mime = str_starts_with($detectedMime, 'image/') && $detectedMime !== 'image/svg+xml'
            ? $detectedMime
            : self::ALLOWED_EXTENSIONS[$extension];

        return $disk->response($path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
