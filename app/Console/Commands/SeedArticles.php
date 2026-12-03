<?php

namespace App\Console\Commands;

use Database\Seeders\ArticleContentSeeder;
use Illuminate\Console\Command;

class SeedArticles extends Command
{
    protected $signature = 'site:seed-articles';

    protected $description = 'Add the draft English/Bangla health articles (skips any that already exist; nothing is published)';

    public function handle(): int
    {
        (new ArticleContentSeeder)->setCommand($this)->run();
        $this->warn('Drafts only. The doctor reviews each one, sets "Reviewed by the doctor on", then publishes it in Admin > Health articles.');

        return self::SUCCESS;
    }
}
