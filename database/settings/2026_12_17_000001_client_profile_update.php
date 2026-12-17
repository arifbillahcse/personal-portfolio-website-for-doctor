<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // The client's landline numbers for serials and appointments (17 December 2026),
        // shown beside the two mobile numbers. "02-58311812-13" is two numbers.
        $this->migrator->add('general.landline_phones', [
            '02226666814',
            '02226666815',
            '0258313811',
            '0258311812',
            '0258311813',
        ]);

        // The English name is now spelled "Mustafa Hussain". Text the admin rewrote is kept.
        $this->migrator->update('seo.default_title_en', fn (?string $title) => str_replace('Mostafa Hossain', 'Mustafa Hussain', (string) $title));

        $this->migrator->update('seo.default_description_en', fn (?string $text) => $text === 'Chest, asthma and medicine specialist in Dhaka. Former Director, NIDCH. Chamber at Medinova Malibagh, Saturday to Thursday, 4 PM to 9 PM.'
            ? 'Chest, asthma, respiratory medicine and TB specialist in Dhaka with 45+ years of experience. Former Director, NIDCH. Chamber at Medinova Malibagh, Saturday to Thursday, 4 PM to 9 PM.'
            : $text);

        $this->migrator->update('seo.default_description_bn', fn (?string $text) => $text === 'ঢাকার বক্ষব্যাধি, অ্যাজমা ও মেডিসিন বিশেষজ্ঞ। জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতালের প্রাক্তন পরিচালক। চেম্বার: মেডিনোভা মালিবাগ, শনি থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা।'
            ? 'ঢাকার বক্ষব্যাধি, অ্যাজমা, রেসপিরেটরি মেডিসিন ও যক্ষ্মা (টিবি) বিশেষজ্ঞ, ৪৫+ বছরের অভিজ্ঞতা। জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতালের প্রাক্তন পরিচালক। চেম্বার: মেডিনোভা মালিবাগ, শনি থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা।'
            : $text);
    }
};
