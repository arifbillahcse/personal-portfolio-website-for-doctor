<?php

namespace App\Http\Controllers;

use App\Models\Concerns\HasWebImages;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\PathTraversalDetected;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves uploaded images at /storage/... when the public/storage link is missing.
 *
 * Normally `php artisan storage:link` makes public/storage point at storage/app/public and the web
 * server sends those files itself, so this never runs. On shared hosting the link is easy to lose
 * (a new clone, a moved folder, a host that forbids symlinks), and then every uploaded photo and
 * the social share card would answer 404. Only images on the public image disk are served, with
 * the same caching a static file would get.
 */
class PublicStorageController extends Controller
{
    /** Types that may be served: the upload types, plus the share card (JPEG). */
    private const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __invoke(string $path): BinaryFileResponse
    {
        $disk = Storage::disk(HasWebImages::imageDisk());

        try {
            abort_unless($disk->fileExists($path), 404);
            $type = $disk->mimeType($path);
        } catch (PathTraversalDetected) {
            abort(404);
        }

        abort_unless(in_array($type, self::TYPES, true), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $type,
            // File names are unique per upload, so a day of caching is safe; Cloudflare keeps it too.
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
