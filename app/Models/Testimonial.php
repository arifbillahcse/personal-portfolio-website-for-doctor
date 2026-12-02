<?php

namespace App\Models;

use App\Enums\TestimonialSource;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use Publishable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'source' => TestimonialSource::class,
            'received_at' => 'date',
            'consent_given' => 'boolean',
            'is_published' => 'boolean',
            'rating' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Safety net behind the form validation: a review without recorded
        // patient consent can never be public.
        static::saving(function (Testimonial $testimonial): void {
            if (! $testimonial->consent_given) {
                $testimonial->is_published = false;
            }
        });
    }
}
