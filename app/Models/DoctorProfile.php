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
        $this->addWebImageCollection('portrait');
        $this->addWebImageCollection('about_photo');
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
        return $this->imageUrl('portrait', $conversion) ?? asset('assets/img/doctor-placeholder.webp');
    }

    /** Photo beside the homepage About text, or the bundled one until the admin uploads their own. */
    public function aboutPhotoUrl(string $conversion = 'large'): string
    {
        return $this->imageUrl('about_photo', $conversion) ?? asset('assets/img/about-photo.webp');
    }

    public function hasAboutPhoto(): bool
    {
        return $this->getFirstMedia('about_photo') !== null;
    }

    /** Whole years since "In practice since", or null when it is not set. */
    public function yearsInPractice(): ?int
    {
        if (! $this->practice_since_year) {
            return null;
        }

        $years = now()->year - (int) $this->practice_since_year;

        return $years > 0 ? $years : null;
    }

    public function fullName(): string
    {
        return trim($this->title_prefix.' '.$this->name);
    }
}
