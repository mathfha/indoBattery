<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BuildAssetController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const MIME_BY_EXTENSION = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'woff2' => 'font/woff2',
        'woff' => 'font/woff',
    ];

    /**
     * Serve compiled Vite assets when web root (e.g. split public_html) lags behind app/public/build.
     */
    public function __invoke(string $filename): BinaryFileResponse
    {
        if (
            $filename === ''
            || basename($filename) !== $filename
            || str_contains($filename, '..')
            || ! preg_match('/^[A-Za-z0-9._-]+$/', $filename)
        ) {
            abort(404);
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeType = self::MIME_BY_EXTENSION[$extension] ?? null;
        if ($mimeType === null) {
            abort(404);
        }

        $baseDir = realpath(public_path('build/assets'));
        $filePath = $baseDir !== false ? realpath($baseDir.DIRECTORY_SEPARATOR.$filename) : false;

        if (
            $baseDir === false
            || $filePath === false
            || ! str_starts_with($filePath, $baseDir.DIRECTORY_SEPARATOR)
            || ! is_file($filePath)
        ) {
            abort(404);
        }

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
