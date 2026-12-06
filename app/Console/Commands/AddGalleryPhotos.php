<?php

namespace App\Console\Commands;

use App\Models\GalleryItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AddGalleryPhotos extends Command
{
    protected $signature = 'site:add-gallery-photos';

    protected $description = 'Add the photos bundled in database/content/gallery to the photo gallery (skips ones already added)';

    public function handle(): int
    {
        // Make the resized versions now, from the command line, instead of waiting for the
        // queue worker: the photos then load at the right size from the first page view.
        config(['media-library.queue_conversions_by_default' => false]);

        $photos = require database_path('content/gallery.php');
        $added = $this->alreadyAdded();
        $next = (int) GalleryItem::max('sort_order');
        $count = 0;

        foreach ($photos as $file => $caption) {
            if (in_array($file, $added, true)) {
                $this->line("Skipped {$file} (already in the gallery)");

                continue;
            }

            $path = database_path('content/gallery/'.$file);

            if (! is_file($path)) {
                $this->error("Missing file: database/content/gallery/{$file}");

                return self::FAILURE;
            }

            DB::transaction(function () use ($path, $file, $caption, &$next) {
                $item = GalleryItem::create([
                    'caption' => $caption,
                    'is_published' => true,
                    'sort_order' => ++$next,
                ]);

                $item->addMedia($path)
                    ->preservingOriginal()
                    ->withCustomProperties(['bundled' => $file])
                    ->toMediaCollection('image');
            });

            $this->line("Added {$file}");
            $count++;
        }

        $this->info("{$count} photo(s) added. Change the order or captions in Admin > Photo gallery.");

        return self::SUCCESS;
    }

    /** @return list<string> bundled file names that already have a gallery item */
    private function alreadyAdded(): array
    {
        return Media::query()
            ->where('model_type', (new GalleryItem)->getMorphClass())
            ->where('collection_name', 'image')
            ->get()
            ->map(fn (Media $media) => $media->getCustomProperty('bundled'))
            ->filter()
            ->values()
            ->all();
    }
}
