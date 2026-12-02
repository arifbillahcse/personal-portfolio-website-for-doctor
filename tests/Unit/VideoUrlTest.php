<?php

namespace Tests\Unit;

use App\Support\VideoUrl;
use PHPUnit\Framework\TestCase;

class VideoUrlTest extends TestCase
{
    public function test_extracts_youtube_ids_from_common_url_forms(): void
    {
        foreach ([
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://www.youtube.com/watch?feature=share&v=dQw4w9WgXcQ',
            'https://youtu.be/dQw4w9WgXcQ?t=42',
            'https://www.youtube.com/shorts/dQw4w9WgXcQ',
            'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'https://m.youtube.com/live/dQw4w9WgXcQ',
        ] as $url) {
            $this->assertSame('dQw4w9WgXcQ', VideoUrl::youtubeId($url), $url);
        }

        $this->assertNull(VideoUrl::youtubeId('https://www.facebook.com/watch/?v=123'));
        $this->assertNull(VideoUrl::youtubeId(null));
    }
}
