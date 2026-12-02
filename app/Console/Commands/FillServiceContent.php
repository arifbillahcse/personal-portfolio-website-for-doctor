<?php

namespace App\Console\Commands;

use Database\Seeders\ServiceContentSeeder;
use Illuminate\Console\Command;

class FillServiceContent extends Command
{
    protected $signature = 'site:fill-service-content';

    protected $description = 'Add the draft English/Bangla page content to services whose fields are still empty (never overwrites)';

    public function handle(): int
    {
        $seeder = new ServiceContentSeeder;
        $seeder->setCommand($this)->run();

        $this->warn('This is draft content. Ask the doctor to review each page, then set "Content checked by the doctor on" in the admin panel.');

        return self::SUCCESS;
    }
}
