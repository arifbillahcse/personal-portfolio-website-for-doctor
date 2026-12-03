<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;

/**
 * Adds the draft health articles from database/content/articles.php.
 * Articles whose slug already exists are skipped, so edits and deletions
 * made in the admin panel are respected. Everything is created as a
 * DRAFT: it only goes public once the doctor has reviewed and published it.
 */
class ArticleContentSeeder extends Seeder
{
    public int $created = 0;

    public function run(): void
    {
        $articles = require database_path('content/articles.php');

        foreach ($articles as $slug => $data) {
            if (Article::where('slug', $slug)->exists()) {
                continue;
            }

            Article::create([
                'slug' => $slug,
                'article_category_id' => ArticleCategory::where('slug', $data['category'])->value('id'),
                'title' => $data['title'],
                'excerpt' => $data['excerpt'],
                'body' => $data['body'],
                'seo_title' => $data['seo_title'],
                'seo_description' => $data['seo_description'],
                'status' => ArticleStatus::Draft,
                'published_at' => null,
                'medically_reviewed_at' => null,
            ]);
            $this->created++;
        }

        $this->command?->info("Added {$this->created} draft article(s).");
    }
}
