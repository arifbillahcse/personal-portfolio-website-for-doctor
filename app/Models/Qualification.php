<?php

namespace App\Models;

use App\Enums\QualificationType;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Qualification extends Model
{
    use HasTranslations, Publishable;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['abbreviation', 'title', 'awarding_body', 'location'];

    protected function casts(): array
    {
        return [
            'type' => QualificationType::class,
            'is_published' => 'boolean',
        ];
    }
}
