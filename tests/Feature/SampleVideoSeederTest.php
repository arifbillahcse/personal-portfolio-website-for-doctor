<?php

namespace Tests\Feature;

use App\Models\Video;
use Database\Seeders\SampleVideoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleVideoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_adds_six_who_videos_credited_to_who(): void
    {
        $this->seed(SampleVideoSeeder::class);

        $videos = Video::published()->ordered()->get();
        $this->assertCount(6, $videos);
        $this->assertSame('gjkChn9CsjM', $videos->first()->external_id);
        $this->assertTrue($videos->every(fn (Video $v) => $v->external_id && str_contains($v->description, 'World Health Organization (WHO)') && str_contains($v->description, 'In English')));

        $this->get('/videos')->assertOk()
            ->assertDontSee('Videos will be added soon.')
            ->assertSee('Asthma: what you need to know')
            ->assertSee('World Health Organization (WHO) · Science in 5, episode 123 · August 2024 · In English')
            ->assertSee('https://i.ytimg.com/vi/gjkChn9CsjM/hqdefault.jpg', false)
            ->assertSee('"@type":"VideoObject"', false);

        $this->get('/bn/videos')->assertOk()
            ->assertSee('অ্যাজমা: যা জানা দরকার')
            ->assertSee('বিশ্ব স্বাস্থ্য সংস্থা (WHO) · সায়েন্স ইন ৫, পর্ব ১২৩ · আগস্ট ২০২৪ · ইংরেজিতে');
    }

    public function test_running_it_again_adds_nothing_and_keeps_admin_edits(): void
    {
        $this->seed(SampleVideoSeeder::class);
        Video::where('external_id', 'uprCNUE-ob8')->update(['is_published' => false]);

        $this->seed(SampleVideoSeeder::class);

        $this->assertSame(6, Video::count());
        $this->assertFalse(Video::where('external_id', 'uprCNUE-ob8')->first()->is_published);
    }

    public function test_videos_added_in_the_admin_come_first(): void
    {
        $this->seed(SampleVideoSeeder::class);
        Video::create(['platform' => 'youtube', 'url' => 'https://youtu.be/AAAAAAAAAAA', 'title' => ['en' => 'Own talk']]);

        $this->assertSame('Own talk', Video::published()->ordered()->first()->title);
    }
}
