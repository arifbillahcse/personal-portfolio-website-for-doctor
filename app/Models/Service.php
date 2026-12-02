<?php

namespace App\Models;

use App\Models\Concerns\HasWebImages;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Service extends Model implements HasMedia
{
    use HasTranslations, HasWebImages, Publishable;

    /**
     * Line icons available for services (rendered from the site's SVG set).
     * Keys are stored in the `icon` column.
     */
    public const ICONS = [
        'lungs' => 'Lungs',
        'virus' => 'Infection / virus',
        'bacteria' => 'Bacteria (TB)',
        'cough' => 'Cough / sound waves',
        'airflow' => 'Airflow',
        'bronchi' => 'Airway branches',
        'allergy' => 'Allergy / pollen',
        'droplet' => 'Fluid / droplet',
        'clock' => 'Long-term / clock',
        'thermometer' => 'Fever / thermometer',
    ];

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'body', 'symptoms', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'reviewed_at' => 'date',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::WEB_IMAGE_TYPES);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
