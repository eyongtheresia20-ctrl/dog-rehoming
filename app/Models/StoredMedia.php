<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use MongoDB\BSON\Binary;
use MongoDB\Laravel\Eloquent\Model;

class StoredMedia extends Model
{
    /**
     * The collection associated with the model.
     *
     * @var string
     */
    protected $table = 'stored_media';

    /**
     * Disable auto-incrementing since UUID strings are used as `_id`.
     */
    public $incrementing = false;

    /**
     * The data type of the primary key ID.
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        '_id',
        'mime_type',
        'extension',
        'size',
        'data',
    ];

    /**
     * Store raw image bytes in MongoDB and return the public `/media/{id}.{ext}` URL.
     */
    public static function storeBinary(string $binary, string $mimeType, string $extension): string
    {
        $id = Str::uuid()->toString();
        $ext = ltrim(strtolower($extension), '.') ?: 'jpg';

        static::create([
            '_id' => $id,
            'mime_type' => $mimeType,
            'extension' => $ext,
            'size' => strlen($binary),
            'data' => new Binary($binary, Binary::TYPE_GENERIC),
        ]);

        return "/media/{$id}.{$ext}";
    }

    /**
     * Validate and store an uploaded image file directly in MongoDB.
     */
    public static function storeUploadedImage(UploadedFile $file): ?string
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            return null;
        }

        $binary = @file_get_contents($realPath);
        if ($binary === false || $binary === '') {
            return null;
        }

        return static::storeDetectedImageBinary($binary);
    }

    /**
     * Validate and store a base64 image data URL directly in MongoDB.
     */
    public static function storeImageDataUrl(string $dataUrl): ?string
    {
        if (! preg_match('/^data:image\/(?:jpeg|jpg|png|webp|gif);base64,([A-Za-z0-9+\/=\r\n]+)$/', trim($dataUrl), $matches)) {
            return null;
        }

        $binary = base64_decode($matches[1], true);
        if ($binary === false || $binary === '') {
            return null;
        }

        return static::storeDetectedImageBinary($binary);
    }

    /**
     * Inspect binary image bytes for a safe image type and persist them in MongoDB.
     */
    public static function storeDetectedImageBinary(string $binary): ?string
    {
        $allowedTypes = [
            IMAGETYPE_JPEG => ['image/jpeg', 'jpg'],
            IMAGETYPE_PNG => ['image/png', 'png'],
            IMAGETYPE_WEBP => ['image/webp', 'webp'],
            IMAGETYPE_GIF => ['image/gif', 'gif'],
        ];

        $imageInfo = @getimagesizefromstring($binary);
        if (! $imageInfo || ! isset($allowedTypes[$imageInfo[2]])) {
            return null;
        }

        [$mimeType, $extension] = $allowedTypes[$imageInfo[2]];

        return static::storeBinary($binary, $mimeType, $extension);
    }
}
