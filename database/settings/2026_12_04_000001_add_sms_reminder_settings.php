<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Off until an SMS gateway is configured and the client agrees to the cost.
        $this->migrator->add('general.sms_reminders_enabled', false);
        // Dhaka time, the evening before the visit.
        $this->migrator->add('general.sms_reminder_time', '19:00');
    }
};
