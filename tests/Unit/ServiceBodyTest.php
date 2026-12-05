<?php

namespace Tests\Unit;

use App\Support\ServiceBody;
use Tests\TestCase;

class ServiceBodyTest extends TestCase
{
    public function test_it_splits_intro_sections_and_notice(): void
    {
        $parts = ServiceBody::split(
            '<p>Intro text.</p><h2>How it is diagnosed</h2><ul><li>History</li></ul>'
            .'<h2>Treatment</h2><p>Plan.</p><ul><li>Inhalers</li></ul><p><strong>Get urgent help</strong> if it is severe.</p>'
        );

        $this->assertSame('<p>Intro text.</p>', $parts['intro']);
        $this->assertCount(2, $parts['sections']);
        $this->assertSame('How it is diagnosed', $parts['sections'][0]['title']);
        $this->assertStringContainsString('<li>History</li>', $parts['sections'][0]['html']);
        $this->assertStringContainsString('<p>Plan.</p>', $parts['sections'][1]['html']);
        $this->assertStringNotContainsString('urgent', $parts['sections'][1]['html']);
        $this->assertSame('<strong>Get urgent help</strong> if it is severe.', $parts['notice']);
    }

    public function test_it_keeps_bangla_text_intact(): void
    {
        $parts = ServiceBody::split('<p>অ্যাজমা একটি দীর্ঘমেয়াদি রোগ।</p><h2>চিকিৎসা ও নিয়ন্ত্রণ</h2><ul><li>ইনহেলার</li></ul>');

        $this->assertSame('<p>অ্যাজমা একটি দীর্ঘমেয়াদি রোগ।</p>', $parts['intro']);
        $this->assertSame('চিকিৎসা ও নিয়ন্ত্রণ', $parts['sections'][0]['title']);
        $this->assertStringContainsString('ইনহেলার', $parts['sections'][0]['html']);
        $this->assertNull($parts['notice']);
    }

    public function test_a_body_without_headings_stays_one_article(): void
    {
        $parts = ServiceBody::split('<p>Only text.</p><p><strong>Note</strong> stays inside.</p>');

        $this->assertSame([], $parts['sections']);
        $this->assertNull($parts['notice']);
        $this->assertStringContainsString('stays inside', $parts['intro']);
    }

    public function test_it_sanitises_the_body(): void
    {
        $parts = ServiceBody::split('<p>Safe</p><script>alert(1)</script><h2 onclick="x()">Title</h2><p>Body</p>');

        $this->assertStringNotContainsString('<script', $parts['intro']);
        $this->assertSame('Title', $parts['sections'][0]['title']);
    }

    public function test_an_empty_body_gives_empty_parts(): void
    {
        $this->assertSame(['intro' => '', 'sections' => [], 'notice' => null], ServiceBody::split(null));
    }
}
