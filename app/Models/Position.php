<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Position extends Model
{
    use HasTranslations, Publishable;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title', 'institution', 'description'];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'is_highlighted' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
