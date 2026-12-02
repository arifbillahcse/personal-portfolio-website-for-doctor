<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Fills the draft page content for the conditions from
 * database/content/services.php — only into fields that are still empty,
 * so text edited in the admin panel is never overwritten.
 */
class ServiceContentSeeder extends Seeder
{
    /** @var list<string> */
    public const FIELDS = ['body', 'symptoms', 'seo_title', 'seo_description'];

    public int $filled = 0;

    public function run(): void
    {
        $content = require database_path('content/services.php');

        foreach ($content as $slug => $fields) {
            $service = Service::firstWhere('slug', $slug);
            if (! $service) {
                continue;
            }

            foreach (self::FIELDS as $field) {
                foreach ($fields[$field] ?? [] as $locale => $value) {
                    if (blank($service->getTranslation($field, $locale, false))) {
                        $service->setTranslation($field, $locale, $value);
                        $this->filled++;
                    }
                }
            }

            $service->save();
        }

        $this->command?->info("Filled {$this->filled} empty service fields.");
    }
}
