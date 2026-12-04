<?php

namespace App\Console\Commands;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Database\Seeders\ArticleContentSeeder;
use Illuminate\Console\Command;

class SeedArticles extends Command
{
    protected $signature = 'site:seed-articles
        {--publish : Also publish the bundled articles that are still drafts, before the doctor\'s review}';

    protected $description = 'Add the bundled English/Bangla health articles as drafts (skips existing ones); --publish puts the drafts live';

    public function handle(): int
    {
        (new ArticleContentSeeder)->setCommand($this)->run();

        if (! $this->option('publish')) {
            $this->warn('Drafts only. The doctor reviews each one, sets "Reviewed by the doctor on", then publishes it in Admin > Articles.');

            return self::SUCCESS;
        }

        // Only the bundled articles, and only those still in draft: anything
        // the admin has published, unpublished or written is left alone.
        $slugs = array_keys(require database_path('content/articles.php'));
        $drafts = Article::whereIn('slug', $slugs)->where('status', ArticleStatus::Draft)->get()
            ->sortBy(fn (Article $a) => array_search($a->slug, $slugs, true))
            ->values();

        // Spread the dates a day apart, newest last in the file, so the list reads naturally.
        foreach ($drafts as $i => $article) {
            $article->update([
                'status' => ArticleStatus::Published,
                'published_at' => now()->subDays($drafts->count() - 1 - $i)->startOfMinute(),
            ]);
        }

        $this->info("Published {$drafts->count()} article(s).");
        $this->warn('Not yet reviewed by the doctor: once checked, set "Reviewed by the doctor on" for each in Admin > Articles.');

        return self::SUCCESS;
    }
}
