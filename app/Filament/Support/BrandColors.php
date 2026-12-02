<?php

namespace App\Filament\Support;

/**
 * Admin palettes built around the client's brand colours.
 *
 * Filament's Color::hex() spreads a palette evenly from any hex value, which
 * turns the deep navy into a light sky blue. These ladders pin shade 600
 * (what Filament uses for buttons) to the actual brand colour instead, so
 * buttons keep white text with good contrast.
 */
final class BrandColors
{
    /** @return array<int, string> */
    public static function navy(): array
    {
        return self::ladder(253.83, [
            50 => [0.97, 0.014], 100 => [0.93, 0.03], 200 => [0.87, 0.055], 300 => [0.76, 0.09],
            400 => [0.62, 0.13], 500 => [0.4764, 0.1448], // #0B5CAB
            600 => [0.3604, 0.1064], // #083D73 — brand navy
            700 => [0.32, 0.09], 800 => [0.28, 0.075], 900 => [0.24, 0.06], 950 => [0.19, 0.045],
        ]);
    }

    /** @return array<int, string> */
    public static function green(): array
    {
        return self::ladder(149.54, [
            50 => [0.97, 0.02], 100 => [0.94, 0.04], 200 => [0.88, 0.07], 300 => [0.80, 0.11],
            400 => [0.70, 0.15], 500 => [0.60, 0.15],
            600 => [0.5235, 0.1393], // #127F3A — brand CTA green
            700 => [0.45, 0.12], 800 => [0.38, 0.10], 900 => [0.32, 0.08], 950 => [0.24, 0.06],
        ]);
    }

    /** @return array<int, string> */
    public static function red(): array
    {
        return self::ladder(24.51, [
            50 => [0.97, 0.015], 100 => [0.94, 0.03], 200 => [0.89, 0.06], 300 => [0.81, 0.10],
            400 => [0.72, 0.15], 500 => [0.5966, 0.1818], // #D64545 — brand alert red
            600 => [0.54, 0.17], 700 => [0.47, 0.15], 800 => [0.41, 0.13], 900 => [0.35, 0.10], 950 => [0.26, 0.07],
        ]);
    }

    /**
     * @param  array<int, array{float, float}>  $shades  lightness, chroma
     * @return array<int, string>
     */
    private static function ladder(float $hue, array $shades): array
    {
        return array_map(fn (array $lc) => sprintf('oklch(%s %s %s)', $lc[0], $lc[1], $hue), $shades);
    }
}
