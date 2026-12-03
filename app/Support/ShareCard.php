<?php

namespace App\Support;

use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Qualification;
use App\Settings\GeneralSettings;
use GdImage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * The 1200×630 image shown when the site is shared on Facebook, WhatsApp
 * or Messenger. Drawn with GD from live data (name, specialty, degrees,
 * chamber, phone, portrait), so it updates itself when the admin uploads
 * a new photo or edits the profile. Cached on the public disk by a hash
 * of its inputs; regenerated only when something changes.
 *
 * Text is English only: GD cannot shape Bangla script correctly.
 */
final class ShareCard
{
    public const WIDTH = 1200;

    public const HEIGHT = 630;

    private const NAVY = [8, 61, 115];

    private const NAVY_DEEP = [6, 44, 84];

    public const CACHE_KEY = 'share-card-url';

    /** Public URL of the card, or null if it cannot be drawn (falls back to the portrait). */
    public static function url(): ?string
    {
        // Cached for an hour; cleared whenever the profile, degrees, chamber
        // or any uploaded image changes (AppServiceProvider).
        return Cache::remember(self::CACHE_KEY, now()->addHour(), fn () => self::build()) ?: null;
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private static function build(): string
    {
        try {
            $data = self::data();
            $path = 'share/card-'.substr(hash('sha256', json_encode($data)), 0, 16).'.jpg';
            $disk = Storage::disk('public');

            if (! $disk->exists($path)) {
                foreach ($disk->files('share') as $old) {
                    $disk->delete($old); // keep only the current card
                }
                $disk->put($path, self::render($data));
            }

            return $disk->url($path);
        } catch (Throwable $e) {
            Log::warning('Share card could not be generated', ['error' => $e->getMessage()]);

            return ''; // cached as "no card" for the hour; the portrait is used instead
        }
    }

    /** @return array<string, mixed> */
    private static function data(): array
    {
        $doctor = DoctorProfile::current();
        $portrait = $doctor->getFirstMedia('portrait');
        $chamber = Chamber::published()->ordered()->first();
        $abbr = Qualification::published()->ordered()->get()
            ->map(fn ($q) => $q->getTranslation('abbreviation', 'en'))
            ->take(6)->implode(' · ');

        return [
            'v' => 2, // bump to force regeneration after design changes
            'name' => trim($doctor->getTranslation('title_prefix', 'en').' '.$doctor->getTranslation('name', 'en')),
            'specialty' => $doctor->getTranslation('specialty', 'en'),
            'degrees' => $abbr,
            'chamber' => $chamber ? Str::before($chamber->getTranslation('name', 'en'), ' —').', '.$chamber->getTranslation('room', 'en', false) : '',
            'phone' => BangladeshPhone::format(app(GeneralSettings::class)->primary_phone),
            'photo' => $portrait ? $portrait->getPath() : public_path('assets/img/doctor-placeholder.webp'),
            'photo_version' => $portrait?->updated_at?->timestamp ?? 0,
        ];
    }

    /** @param  array<string, mixed>  $d */
    private static function render(array $d): string
    {
        $w = self::WIDTH;
        $h = self::HEIGHT;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);

        // Navy background with a soft vertical gradient.
        for ($y = 0; $y < $h; $y++) {
            $t = $y / $h;
            $c = array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $t), self::NAVY, self::NAVY_DEEP);
            imageline($img, 0, $y, $w, $y, imagecolorallocate($img, ...$c));
        }

        // Portrait on the right, faded into the background on its left edge.
        $photoWidth = 440;
        if ($photo = self::loadImage($d['photo'])) {
            $sw = imagesx($photo);
            $sh = imagesy($photo);
            $scale = max($photoWidth / $sw, $h / $sh);
            $cw = (int) round($photoWidth / $scale);
            $ch = (int) round($h / $scale);
            $sx = (int) round(($sw - $cw) * 0.4);
            imagecopyresampled($img, $photo, $w - $photoWidth, 0, $sx, 0, $photoWidth, $h, $cw, min($ch, $sh));
            for ($x = 0; $x < 160; $x++) {
                $alpha = (int) round(127 * ($x / 160)); // 0 = opaque navy, 127 = transparent
                imageline($img, $w - $photoWidth + $x, 0, $w - $photoWidth + $x, $h, imagecolorallocatealpha($img, ...[...self::NAVY, $alpha]));
            }
        }

        $bold = resource_path('fonts/Inter-Bold.otf');
        $medium = resource_path('fonts/Inter-Medium.otf');
        $white = imagecolorallocate($img, 255, 255, 255);
        $soft = imagecolorallocate($img, 200, 216, 232);
        $mint = imagecolorallocate($img, 155, 224, 181);
        $green = imagecolorallocate($img, 26, 155, 75);

        $left = 64;
        $maxText = $w - $photoWidth - $left - 40;

        // Specialty pill.
        $pill = mb_strtoupper($d['specialty']);
        $box = imagettfbbox(15, 0, $medium, $pill);
        $pillW = min($maxText, $box[2] - $box[0] + 40);
        imagefilledrectangle($img, $left, 70, $left + $pillW, 110, imagecolorallocatealpha($img, 26, 155, 75, 90));
        imagefilledellipse($img, $left + 18, 90, 10, 10, $mint);
        imagettftext($img, 15, 0, $left + 32, 97, $mint, $medium, $pill);

        // Name (wrapped to at most two lines).
        $y = 190;
        foreach (array_slice(self::wrap($d['name'], $bold, 52, $maxText), 0, 2) as $line) {
            imagettftext($img, 52, 0, $left, $y, $white, $bold, $line);
            $y += 68;
        }
        imagefilledrectangle($img, $left, $y - 30, $left + 120, $y - 25, $green);

        // Degrees.
        $y += 20;
        foreach (array_slice(self::wrap($d['degrees'], $medium, 22, $maxText), 0, 2) as $line) {
            imagettftext($img, 22, 0, $left, $y, $soft, $medium, $line);
            $y += 34;
        }

        // Chamber and phone at the bottom.
        imagettftext($img, 20, 0, $left, $h - 92, $soft, $medium, Str::limit($d['chamber'], 52));
        imagettftext($img, 30, 0, $left, $h - 46, $white, $bold, 'Serial: '.$d['phone']);

        ob_start();
        imagejpeg($img, null, 86);

        return (string) ob_get_clean();
    }

    private static function loadImage(string $path): ?GdImage
    {
        if (! is_file($path)) {
            return null;
        }

        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'webp' => @imagecreatefromwebp($path) ?: null,
            'png' => @imagecreatefrompng($path) ?: null,
            'jpg', 'jpeg' => @imagecreatefromjpeg($path) ?: null,
            default => null,
        };
    }

    /** @return list<string> */
    private static function wrap(string $text, string $font, int $size, int $maxWidth): array
    {
        $lines = [];
        $line = '';
        foreach (preg_split('/\s+/', trim($text)) as $word) {
            $try = $line === '' ? $word : $line.' '.$word;
            $box = imagettfbbox($size, 0, $font, $try);
            if ($maxWidth < $box[2] - $box[0] && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $try;
            }
        }

        return $line === '' ? $lines : [...$lines, $line];
    }
}
