<?php

namespace Database\Seeders;

use App\Enums\VideoPlatform;
use App\Models\Video;
use Illuminate\Database\Seeder;

/**
 * Six short WHO explainers from its "Science in 5" series, one per condition the chamber sees, so the
 * Videos page (and the homepage strip) has something to show until the doctor's own talks are added.
 * Each card credits WHO and says the video is in English; none is presented as the doctor's talk.
 *
 * Not part of DatabaseSeeder. Run it once on the server:
 *     php artisan db:seed --class=SampleVideoSeeder --force
 * Running it again adds nothing and never undoes an edit made in the admin (matched by URL).
 * They sort after anything added in the admin (sort order 100+); remove or unpublish them under Videos.
 */
class SampleVideoSeeder extends Seeder
{
    /** YouTube ID, WHO's date for the episode, episode number, English title, Bangla title, month in English and Bangla */
    private const VIDEOS = [
        ['gjkChn9CsjM', '2024-08-02', ['123', '১২৩'], 'Asthma: what you need to know', 'অ্যাজমা: যা জানা দরকার', ['August 2024', 'আগস্ট ২০২৪']],
        ['9bS-8b8oA_k', '2024-11-21', ['129', '১২৯'], 'Is pollution causing your COPD?', 'দূষণ থেকেই কি আপনার সিওপিডি?', ['November 2024', 'নভেম্বর ২০২৪']],
        ['WiQmLO-Fk-U', '2025-03-21', ['135', '১৩৫'], 'Facing the TB crisis', 'যক্ষ্মা (টিবি) সংকটের মোকাবিলা', ['March 2025', 'মার্চ ২০২৫']],
        ['AJ0Q1FY__C0', '2023-05-12', ['99', '৯৯'], 'Three things to keep in mind when taking antibiotics', 'অ্যান্টিবায়োটিক খাওয়ার সময় যে তিনটি কথা মনে রাখবেন', ['May 2023', 'মে ২০২৩']],
        ['8zktuV75u4U', '2022-02-14', ['66', '৬৬'], 'Air pollution, a public health emergency', 'বায়ুদূষণ: জনস্বাস্থ্যের জরুরি অবস্থা', ['February 2022', 'ফেব্রুয়ারি ২০২২']],
        ['uprCNUE-ob8', '2025-05-29', ['139', '১৩৯'], 'Exposing big tobacco: smoke and spin', 'তামাক কোম্পানির ধোঁয়া ও ছলচাতুরী', ['May 2025', 'মে ২০২৫']],
    ];

    public function run(): void
    {
        foreach (self::VIDEOS as $i => [$id, $date, [$episode, $episodeBn], $en, $bn, [$month, $monthBn]]) {
            Video::firstOrCreate(['url' => 'https://www.youtube.com/watch?v='.$id], [
                'platform' => VideoPlatform::YouTube,
                'title' => ['en' => $en, 'bn' => $bn],
                'description' => [
                    'en' => "World Health Organization (WHO) · Science in 5, episode {$episode} · {$month} · In English",
                    'bn' => "বিশ্ব স্বাস্থ্য সংস্থা (WHO) · সায়েন্স ইন ৫, পর্ব {$episodeBn} · {$monthBn} · ইংরেজিতে",
                ],
                'recorded_at' => $date,
                'is_featured' => false,
                'sort_order' => 100 + $i,
                'is_published' => true,
            ]);
        }
    }
}
