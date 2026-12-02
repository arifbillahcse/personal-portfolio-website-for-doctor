<?php

namespace App\Support;

final class VideoUrl
{
    /** Extract the 11-character video ID from any common YouTube URL form. */
    public static function youtubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $pattern = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $url, $m) === 1 ? $m[1] : null;
    }
}
