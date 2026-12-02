<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('seo.allow_indexing', false);
        $this->migrator->add('seo.default_title_en', 'Prof. Dr. A.K.M. Mostafa Hossain | Chest Specialist in Dhaka');
        $this->migrator->add('seo.default_title_bn', 'অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন | ঢাকার বক্ষব্যাধি বিশেষজ্ঞ');
        $this->migrator->add('seo.default_description_en', 'Chest, asthma and medicine specialist in Dhaka. Former Director, NIDCH. Chamber at Medinova Malibagh, Saturday to Thursday, 4 PM to 9 PM.');
        $this->migrator->add('seo.default_description_bn', 'ঢাকার বক্ষব্যাধি, অ্যাজমা ও মেডিসিন বিশেষজ্ঞ। জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতালের প্রাক্তন পরিচালক। চেম্বার: মেডিনোভা মালিবাগ, শনি থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা।');
        $this->migrator->add('seo.google_site_verification', null);
        $this->migrator->add('seo.ga4_measurement_id', null);
    }
};
