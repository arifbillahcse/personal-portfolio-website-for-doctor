<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Chamber extends Model
{
    use HasTranslations, Publishable;

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['name', 'room', 'address', 'notes'];

    protected function casts(): array
    {
        return [
            'phones' => 'array',
            'schedule' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Opening hours for a weekday (0 = Sunday … 6 = Saturday), or null if closed.
     *
     * @return array{opens: string, closes: string}|null
     */
    public function hoursFor(int $weekday): ?array
    {
        foreach ($this->schedule ?? [] as $slot) {
            if ((int) ($slot['day'] ?? -1) === $weekday) {
                // Time pickers may store seconds ("16:00:00"); compare as HH:MM.
                return ['opens' => substr((string) $slot['opens'], 0, 5), 'closes' => substr((string) $slot['closes'], 0, 5)];
            }
        }

        return null;
    }

    public function isOpenOn(int $weekday): bool
    {
        return $this->hoursFor($weekday) !== null;
    }

    /** Whether the chamber is open at the given moment, evaluated in the site timezone. */
    public function isOpenAt(CarbonInterface $moment): bool
    {
        $local = $moment->copy()->setTimezone(config('site.timezone'));
        $hours = $this->hoursFor($local->dayOfWeek);

        if ($hours === null) {
            return false;
        }

        $time = $local->format('H:i');

        return $time >= $hours['opens'] && $time < $hours['closes'];
    }
}
