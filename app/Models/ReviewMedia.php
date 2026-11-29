<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Persistent database mirror for uploaded customer review images.
 */
class ReviewMedia extends Model
{
    /**
     * @var list<string>
     */
    public const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'path',
        'mime_type',
        'size',
        'data_base64',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    /**
     * Detect and validate image MIME type directly from raw file bytes.
     */
    public static function detectSafeImageMime(string $bytes): ?string
    {
        if ($bytes === '') {
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($bytes);

        return is_string($mime) && in_array($mime, self::ALLOWED_MIME_TYPES, true)
            ? $mime
            : null;
    }
}
