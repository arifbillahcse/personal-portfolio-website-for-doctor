<?php

namespace App\Models;

use App\Models\Concerns\HasWebImages;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

/**
 * The single doctor this website is about. Always use DoctorProfile::current().
 */
class DoctorProfile extends Model implements HasMedia
{
    use HasTranslations, HasWebImages;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title_prefix', 'name', 'specialty', 'short_bio', 'bio'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('portrait')->singleFile();
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'title_prefix' => ['en' => 'Prof. Dr.', 'bn' => 'অধ্যাপক ডাঃ'],
            'name' => ['en' => 'Doctor name', 'bn' => 'চিকিৎসকের নাম'],
            'specialty' => ['en' => 'Specialist', 'bn' => 'বিশেষজ্ঞ'],
        ]);
    }

    /** Portrait URL (resized WebP), or the flyer crop until a real photo is uploaded. */
    public function portraitUrl(string $conversion = 'large'): string
    {
        $media = $this->getFirstMedia('portrait');

        return $media ? $media->getUrl($conversion) : asset('assets/img/doctor-placeholder.webp');
    }

    public function fullName(): string
    {
        return trim($this->title_prefix.' '.$this->name);
    }
}
