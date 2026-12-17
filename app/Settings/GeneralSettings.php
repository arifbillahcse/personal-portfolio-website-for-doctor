<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Contact details and links the client edits in Admin → Settings → General.
 */
class GeneralSettings extends Settings
{
    public string $primary_phone;

    public ?string $secondary_phone;

    /** @var list<string> Landline numbers for serials, digits only, e.g. "02226666814". */
    public array $landline_phones;

    public ?string $whatsapp_number;

    public ?string $public_email;

    /** @var list<string> Who receives an email for each new serial request. */
    public array $notification_emails;

    public string $emergency_number;

    /** Text patients their serial number when staff confirm (needs an SMS gateway). */
    public bool $sms_confirmations_enabled;

    /** Text confirmed patients a reminder the evening before their visit. */
    public bool $sms_reminders_enabled;

    /** When reminders start going out, "HH:MM" in Dhaka time. */
    public string $sms_reminder_time;

    public ?string $facebook_url;

    public ?string $youtube_url;

    public ?string $chamber_website_url;

    public ?string $google_reviews_url;

    /** Optional banner, e.g. "Chamber closed on 16 December". */
    public ?string $announcement_en;

    public ?string $announcement_bn;

    public static function group(): string
    {
        return 'general';
    }

    public function announcement(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? ($this->announcement_bn ?: $this->announcement_en) : $this->announcement_en;
    }
}
