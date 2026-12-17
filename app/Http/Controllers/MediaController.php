<?php

namespace App\Http\Controllers;

use App\Models\StoredMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use MongoDB\BSON\Binary;

class MediaController extends Controller
{
    /**
     * Stream a stored media binary directly from MongoDB with immutable browser caching.
     */
    public function show(Request $request, string $media): Response
    {
        $id = pathinfo($media, PATHINFO_FILENAME);
        if ($id === '' || ! preg_match('/^[a-f0-9\-]{8,64}$/i', $id)) {
            abort(404);
        }

        $etag = '"'.$id.'"';
        if ($request->header('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        $record = StoredMedia::find($id);
        if (! $record) {
            abort(404);
        }

        $raw = $record->data instanceof Binary
            ? $record->data->getData()
            : (string) $record->data;

        $mimeType = (string) ($record->mime_type ?: 'image/jpeg');

        return response($raw, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => (string) strlen($raw),
            'ETag' => $etag,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
