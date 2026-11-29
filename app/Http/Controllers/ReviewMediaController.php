<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ReviewMedia;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ReviewMediaController extends Controller
{
    public function __invoke(string $filename): Response
    {
        if (
            $filename === ''
            || basename($filename) !== $filename
            || str_contains($filename, '..')
            || ! preg_match('/^[A-Za-z0-9._-]+$/', $filename)
        ) {
            abort(404);
        }

        $diskPath = 'reviews/'.$filename;

        $resolved = $this->resolveFromDatabase($diskPath) ?? $this->resolveFromDisk($diskPath);
        if ($resolved === null) {
            abort(404);
        }

        return response($resolved['bytes'], 200, [
            'Content-Type' => $resolved['mime'],
            'Content-Length' => (string) strlen($resolved['bytes']),
            'Cache-Control' => 'public, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * @return array{bytes: string, mime: string}|null
     */
    private function resolveFromDatabase(string $diskPath): ?array
    {
        if (! Schema::hasTable('review_media')) {
            return null;
        }

        $media = ReviewMedia::query()->where('path', $diskPath)->first();
        if ($media === null) {
            return null;
        }

        $bytes = base64_decode($media->data_base64, true);
        if (! is_string($bytes) || $bytes === '') {
            return null;
        }

        $mime = ReviewMedia::detectSafeImageMime($bytes);
        if ($mime === null) {
            return null;
        }

        return ['bytes' => $bytes, 'mime' => $mime];
    }

    /**
     * @return array{bytes: string, mime: string}|null
     */
    private function resolveFromDisk(string $diskPath): ?array
    {
        $disk = Storage::disk('public_reviews');
        if (! $disk->exists($diskPath)) {
            return null;
        }

        $bytes = $disk->get($diskPath);
        if (! is_string($bytes) || $bytes === '') {
            return null;
        }

        $mime = ReviewMedia::detectSafeImageMime($bytes);
        if ($mime === null) {
            return null;
        }

        return ['bytes' => $bytes, 'mime' => $mime];
    }
}
