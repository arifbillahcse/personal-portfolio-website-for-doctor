<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use App\Settings\SeoSettings;
use App\Support\Locales;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * /sitemap.xml and /robots.txt, generated from live content.
 *
 * Every page is listed once per language, each with hreflang alternates,
 * as Google recommends for multilingual sites. Listing pages that are
 * still empty (no videos, photos, articles or reviews yet) are left out
 * and marked noindex, so thin pages never reach the index.
 */
class SeoController extends Controller
{
    public function robots(SeoSettings $seo): Response
    {
        $lines = $seo->allow_indexing
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', 'Allow: /', '', 'Sitemap: '.route('sitemap')]
            : ['# Indexing is switched off (Admin > Settings > SEO).', 'User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Forget the cached sitemap (called when content changes). */
    public static function flush(): void
    {
        Cache::forget('sitemap.xml');
    }

    private function build(): string
    {
        $pages = collect([
            ['home', [], null, '1.0'],
            ['about', [], null, '0.8'],
            ['services.index', [], Service::published()->max('updated_at'), '0.9'],
            ['chamber', [], null, '0.8'],
            ['appointment', [], null, '0.7'],
            ['faq', [], null, '0.6'],
        ]);

        foreach (Service::published()->ordered()->get(['slug', 'updated_at']) as $service) {
            $pages->push(['services.show', ['slug' => $service->slug], $service->updated_at, '0.9']);
        }

        $articles = Article::live()->latest('published_at')->get(['slug', 'updated_at']);
        if ($articles->isNotEmpty()) {
            $pages->push(['articles.index', [], $articles->max('updated_at'), '0.6']);
            foreach ($articles as $article) {
                $pages->push(['articles.show', ['slug' => $article->slug], $article->updated_at, '0.6']);
            }
        }

        foreach ([
            'videos' => Video::published(),
            'reviews' => Testimonial::published(),
        ] as $route => $query) {
            if ($query->exists()) {
                $pages->push([$route, [], $query->max('updated_at'), '0.5']);
            }
        }

        // Never empty: the honours photos are always there, uploads come on top.
        $pages->push(['gallery', [], GalleryItem::published()->whereHas('media')->max('updated_at') ?? '2026-12-17', '0.5']);

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'];

        foreach ($pages as [$name, $params, $lastmod, $priority]) {
            $alternates = collect(Locales::codes())->mapWithKeys(fn ($l) => [$l => route("$l.$name", $params)]);

            foreach ($alternates as $locale => $loc) {
                $xml[] = '  <url>';
                $xml[] = '    <loc>'.e($loc).'</loc>';
                foreach ($alternates as $alt => $href) {
                    $xml[] = '    <xhtml:link rel="alternate" hreflang="'.e(config("site.locales.$alt.hreflang")).'" href="'.e($href).'"/>';
                }
                $xml[] = '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($alternates[Locales::default()]).'"/>';
                if ($lastmod) {
                    $xml[] = '    <lastmod>'.Carbon::parse($lastmod)->toDateString().'</lastmod>';
                }
                $xml[] = '    <priority>'.$priority.'</priority>';
                $xml[] = '  </url>';
            }
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml)."\n";
    }
}
