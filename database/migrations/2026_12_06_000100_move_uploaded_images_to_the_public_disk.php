<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGeneratorFactory;

/**
 * Images uploaded one at a time in the admin (gallery photo, cover, portrait) used to be saved on
 * the private "local" disk, because their collections did not name a disk and Filament fell back
 * to FILESYSTEM_DISK. Browsers can never load files from there. The collections now use the
 * public image disk; this moves the images already uploaded, with their resized versions.
 */
return new class extends Migration
{
    public function up(): void
    {
        $target = (string) config('media-library.disk_name', 'public');

        if ($target === 'local') {
            return;
        }

        $from = Storage::disk('local');
        $to = Storage::disk($target);

        Media::query()
            ->where(fn ($query) => $query->where('disk', 'local')->orWhere('conversions_disk', 'local'))
            ->each(function (Media $media) use ($from, $to, $target) {
                // Everything for one image (original, conversions, responsive images) sits under
                // its own folder, "{id}/" with the default path generator.
                $folder = rtrim(PathGeneratorFactory::create($media)->getPath($media), '/');

                if ($folder !== '' && $from->directoryExists($folder)) {
                    foreach ($from->allFiles($folder) as $file) {
                        if (! $to->exists($file)) {
                            $to->writeStream($file, $from->readStream($file));
                        }
                    }
                    $from->deleteDirectory($folder);
                }

                $media->forceFill(['disk' => $target, 'conversions_disk' => $target])->saveQuietly();
            });
    }

    public function down(): void
    {
        // Nothing to undo: the private disk was never a valid home for these images.
    }
};
