<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Off until an SMS gateway is configured and the client agrees to the cost.
        $this->migrator->add('general.sms_confirmations_enabled', false);
    }
};
