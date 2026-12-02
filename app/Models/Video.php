<?php

namespace App\Models;

use App\Enums\VideoPlatform;
use App\Models\Concerns\Publishable;
use App\Support\VideoUrl;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Video extends Model
{
    use HasTranslations, Publishable;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'platform' => VideoPlatform::class,
            'recorded_at' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Video $video): void {
            $video->external_id = $video->platform === VideoPlatform::YouTube
                ? VideoUrl::youtubeId($video->url)
                : null;
        });
    }

    /** YouTube's own thumbnail, used for the click-to-play facade. */
    public function thumbnailUrl(): ?string
    {
        return $this->external_id
            ? "https://i.ytimg.com/vi/{$this->external_id}/hqdefault.jpg"
            : null;
    }
}
