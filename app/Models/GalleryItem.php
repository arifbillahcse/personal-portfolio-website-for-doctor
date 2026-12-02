<?php

namespace App\Models;

use App\Models\Concerns\HasWebImages;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class GalleryItem extends Model implements HasMedia
{
    use HasTranslations, HasWebImages, Publishable;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['caption'];

    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile()->acceptsMimeTypes(self::WEB_IMAGE_TYPES);
    }
}
