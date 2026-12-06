<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Uploads are kept as the original and served as resized WebP versions,
 * so a 5 MB phone photo never reaches a patient's mobile data plan.
 */
trait HasWebImages
{
    use InteractsWithMedia;

    /** Upload types accepted everywhere (no SVG: it can carry scripts). */
    public const WEB_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /** Target widths of the conversions below, for srcset. */
    public const IMAGE_WIDTHS = ['thumb' => 400, 'card' => 900, 'large' => 1800];

    /** The disk every uploaded image lives on (MEDIA_DISK, "public" by default). */
    public static function imageDisk(): string
    {
        return (string) config('media-library.disk_name', 'public');
    }

    /**
     * A one-image collection on the public image disk. The disk is set on the collection, not
     * left to the uploader: Filament's form uploads otherwise follow FILESYSTEM_DISK, which is
     * the private "local" disk, and those images could never be shown on the site.
     */
    protected function addWebImageCollection(string $name): MediaCollection
    {
        return $this->addMediaCollection($name)
            ->singleFile()
            ->acceptsMimeTypes(self::WEB_IMAGE_TYPES)
            ->useDisk(self::imageDisk());
    }

    /**
     * URL of a resized version, falling back to the original while the
     * queued conversion has not run yet (so pages never show a broken image).
     */
    public function imageUrl(string $collection, string $conversion = 'card'): ?string
    {
        $media = $this->getFirstMedia($collection);

        if (! $media) {
            return null;
        }

        return $media->hasGeneratedConversion($conversion) ? $media->getUrl($conversion) : $media->getUrl();
    }

    /** srcset built only from conversions that exist; null if none do yet. */
    public function imageSrcset(string $collection): ?string
    {
        $media = $this->getFirstMedia($collection);

        if (! $media) {
            return null;
        }

        $sources = collect(self::IMAGE_WIDTHS)
            ->filter(fn (int $w, string $name) => $media->hasGeneratedConversion($name))
            ->map(fn (int $w, string $name) => $media->getUrl($name).' '.$w.'w');

        return $sources->isEmpty() ? null : $sources->implode(', ');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Max, 400, 400)
            ->format('webp')
            ->quality(80);

        $this->addMediaConversion('card')
            ->fit(Fit::Max, 900, 900)
            ->format('webp')
            ->quality(80);

        $this->addMediaConversion('large')
            ->fit(Fit::Max, 1800, 1800)
            ->format('webp')
            ->quality(82);
    }
}
