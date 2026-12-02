<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\Gender;
use App\Enums\VisitType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AppointmentRequest extends Model
{
    use HasFactory, MassPrunable;

    protected $guarded = ['id', 'reference'];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'confirmed_at' => 'datetime',
            'status' => AppointmentStatus::class,
            'visit_type' => VisitType::class,
            'gender' => Gender::class,
            'age' => 'integer',
            'serial_number' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AppointmentRequest $request): void {
            $request->reference ??= static::newReference();
        });

        static::saving(function (AppointmentRequest $request): void {
            if ($request->status === AppointmentStatus::Confirmed && $request->confirmed_at === null) {
                $request->confirmed_at = now();
            }
        });
    }

    /** Short, readable, unambiguous reference: SR-YYMMDD-XXXX (no 0/O/1/I). */
    public static function newReference(): string
    {
        do {
            $suffix = collect(range(1, 4))
                ->map(fn () => Str::of('ABCDEFGHJKLMNPQRSTUVWXYZ23456789')->charAt(random_int(0, 31)))
                ->implode('');
            $reference = 'SR-'.now(config('site.timezone'))->format('ymd').'-'.$suffix;
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }

    /** @return BelongsTo<Chamber, $this> */
    public function chamber(): BelongsTo
    {
        return $this->belongsTo(Chamber::class);
    }

    /** @return BelongsTo<User, $this> */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AppointmentStatus::Pending);
    }

    /** Closed requests past the retention window are deleted (privacy). */
    public function prunable(): Builder
    {
        return static::query()
            ->whereIn('status', AppointmentStatus::finalValues())
            ->where('updated_at', '<', now()->subDays(config('site.appointments.retention_days')));
    }
}
