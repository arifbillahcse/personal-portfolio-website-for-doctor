<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.primary_phone', '01790118855');
        $this->migrator->add('general.secondary_phone', '01790118866');
        $this->migrator->add('general.whatsapp_number', null); // confirm with client before enabling
        $this->migrator->add('general.public_email', null);
        $this->migrator->add('general.notification_emails', []);
        $this->migrator->add('general.emergency_number', '999');
        $this->migrator->add('general.facebook_url', 'https://www.facebook.com/MedinovaMalibaghDhaka');
        $this->migrator->add('general.youtube_url', null);
        $this->migrator->add('general.chamber_website_url', 'https://www.medinovamalibagh.com');
        $this->migrator->add('general.google_reviews_url', null);
        $this->migrator->add('general.announcement_en', null);
        $this->migrator->add('general.announcement_bn', null);
    }
};
