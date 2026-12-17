<?php

namespace App\Support;

/**
 * The doctor's honours, from the photos and printed captions the client sent on
 * 17 December 2026. Dates, names and places are copied from those captions; where
 * a caption was not readable the detail is left out rather than guessed.
 *
 * Images live in public/assets/img/honours/{slug}-sm.webp (640 px wide) and
 * {slug}-lg.webp (up to 1280 px), cropped clear of their frames and caption strips.
 */
final class Honours
{
    /**
     * Newest first after the two fellowships. "roll" marks the ones listed in the
     * homepage and About page section; the rest appear in the photo gallery only.
     */
    private const ITEMS = [
        'frcp-ceremony' => [
            'roll' => true,
            'size' => [[640, 851], [985, 1310]],
            'mark' => ['en' => 'FRCP', 'bn' => 'FRCP'],
            'title' => ['en' => 'Fellow, Royal College of Physicians', 'bn' => 'ফেলো, রয়্যাল কলেজ অব ফিজিশিয়ানস'],
            'note' => ['en' => 'Edinburgh, UK', 'bn' => 'এডিনবরা, যুক্তরাজ্য'],
            'caption' => [
                'en' => 'Admission to the Fellowship of the Royal College of Physicians of Edinburgh (FRCP).',
                'bn' => 'রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরার ফেলোশিপ (এফআরসিপি) প্রদান অনুষ্ঠান।',
            ],
        ],
        'fccp' => [
            'roll' => true,
            'size' => [[640, 855], [1085, 1450]],
            'mark' => ['en' => 'FCCP', 'bn' => 'FCCP'],
            'title' => ['en' => 'Fellow, American College of Chest Physicians', 'bn' => 'ফেলো, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস'],
            'note' => ['en' => 'USA', 'bn' => 'যুক্তরাষ্ট্র'],
            'caption' => [
                'en' => 'Fellow of the American College of Chest Physicians (FCCP).',
                'bn' => 'আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানসের ফেলো (এফসিসিপি)।',
            ],
        ],
        'atish-dipankar-2012' => [
            'roll' => true,
            'size' => [[640, 480], [1280, 960]],
            'mark' => ['en' => '2012', 'bn' => '২০১২'],
            'title' => ['en' => 'Atish Dipankar Gold Medal', 'bn' => 'অতীশ দীপঙ্কর গোল্ড মেডেল'],
            'note' => ['en' => 'Memorial ceremony, Dhaka', 'bn' => 'স্মারক অনুষ্ঠান, ঢাকা'],
            'caption' => [
                'en' => 'Atish Dipankar Gold Medal 2012, received at the Atish Dipankar memorial ceremony in Dhaka.',
                'bn' => 'অতীশ দীপঙ্কর স্মারক আলোচনা অনুষ্ঠানে অতীশ দীপঙ্কর গোল্ড মেডেল ২০১২ গ্রহণ, ঢাকা।',
            ],
        ],
        'sher-e-bangla-2008' => [
            'roll' => true,
            'size' => [[640, 441], [1268, 874]],
            'mark' => ['en' => '2008', 'bn' => '২০০৮'],
            'title' => ['en' => 'Sher-e-Bangla Padak', 'bn' => 'শেরে বাংলা পদক'],
            'note' => ['en' => 'National Press Club, Dhaka', 'bn' => 'জাতীয় প্রেস ক্লাব, ঢাকা'],
            'caption' => [
                'en' => 'Sher-e-Bangla Padak 2008, received at a ceremony honouring distinguished citizens at the National Press Club, Dhaka, on 29 October 2008.',
                'bn' => 'জাতীয় প্রেস ক্লাবে দেশপ্রেমিক গুণীজন সম্মাননা অনুষ্ঠানে শেরে বাংলা পদক ২০০৮ গ্রহণ, ২৯ অক্টোবর ২০০৮।',
            ],
        ],
        'distinguished-physician-2008' => [
            'roll' => true,
            'size' => [[640, 440], [1280, 880]],
            'mark' => ['en' => '2008', 'bn' => '২০০৮'],
            'title' => ['en' => 'Honoured as a distinguished physician', 'bn' => 'প্রখ্যাত চিকিৎসক হিসেবে সংবর্ধনা'],
            'note' => ['en' => 'From Justice Habibur Rahman Khan', 'bn' => 'বিচারপতি হাবিবুর রহমান খানের হাত থেকে'],
            'caption' => [
                'en' => 'Award received from Justice Habibur Rahman Khan as one of the country’s distinguished physicians, at a reception on 8 July 2008.',
                'bn' => 'দেশের অন্যতম প্রখ্যাত চিকিৎসক হিসেবে সংবর্ধনা সভায় বিচারপতি হাবিবুর রহমান খানের হাত থেকে পুরস্কার গ্রহণ, ৮ জুলাই ২০০৮।',
            ],
        ],
        'bishishto-chikitshok-2003' => [
            'roll' => true,
            'size' => [[640, 420], [1280, 840]],
            'mark' => ['en' => '2003', 'bn' => '২০০৩'],
            'title' => ['en' => 'Bishishto Chikitshok award', 'bn' => 'বিশিষ্ট চিকিৎসক সম্মাননা'],
            'note' => ['en' => 'Mohanagari Sangskritik Forum', 'bn' => 'মহানগরী সাংস্কৃতিক ফোরাম'],
            'caption' => [
                'en' => 'Honoured as “Bishishto Chikitshok 2003” (distinguished physician) by Mohanagari Sangskritik Forum for special contribution to medicine, Osmani Memorial Auditorium, 15 May 2003.',
                'bn' => 'চিকিৎসা ক্ষেত্রে বিশেষ অবদানের স্বীকৃতিস্বরূপ মহানগরী সাংস্কৃতিক ফোরামের “বিশিষ্ট চিকিৎসক ২০০৩” সম্মাননা, ওসমানী স্মৃতি মিলনায়তন, ১৫ মে ২০০৩।',
            ],
        ],
        'desh-borenno-2002' => [
            'roll' => true,
            'size' => [[640, 425], [1280, 851]],
            'mark' => ['en' => '2002', 'bn' => '২০০২'],
            'title' => ['en' => 'Desh Borenno Chikitshok award', 'bn' => 'দেশ বরেণ্য চিকিৎসক পুরস্কার'],
            'note' => ['en' => 'For special contribution to medicine', 'bn' => 'চিকিৎসায় বিশেষ অবদানের স্বীকৃতি'],
            'caption' => [
                'en' => '“Desh Borenno Chikitshok 2002” award for special contribution to medicine, presented by educationist Begum Shaheda Obayed on 23 June 2003.',
                'bn' => 'চিকিৎসা ক্ষেত্রে বিশেষ অবদানের স্বীকৃতিস্বরূপ “দেশ বরেণ্য চিকিৎসক ২০০২” পুরস্কার গ্রহণ, বিশিষ্ট শিক্ষাবিদ বেগম সাহেদা ওবায়েদের হাত থেকে, ২৩ জুন ২০০৩।',
            ],
        ],
        'frcp-robes' => [
            'roll' => false,
            'size' => [[640, 850], [990, 1315]],
            'caption' => [
                'en' => 'With the FRCP (Edinburgh) fellowship diploma.',
                'bn' => 'এফআরসিপি (এডিনবরা) ফেলোশিপের সনদ হাতে।',
            ],
        ],
        'congress' => [
            'roll' => false,
            'size' => [[640, 493], [1277, 984]],
            'caption' => [
                'en' => 'With colleagues at an international medical congress.',
                'bn' => 'আন্তর্জাতিক চিকিৎসা সম্মেলনে সহকর্মীদের সঙ্গে।',
            ],
        ],
        'convocation' => [
            'roll' => false,
            'size' => [[640, 855], [1085, 1450]],
            'caption' => [
                'en' => 'At a convocation.',
                'bn' => 'সমাবর্তনে।',
            ],
        ],
    ];

    /**
     * Every honour photo in the given language.
     *
     * @return list<array{slug: string, roll: bool, mark: ?string, title: ?string, note: ?string, caption: string, src: string, full: string, srcset: string, width: int, height: int, portrait: bool}>
     */
    public static function all(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $pick = fn (?array $text): ?string => $text === null ? null : ($text[$locale] ?? $text['en']);

        $items = [];
        foreach (self::ITEMS as $slug => $item) {
            [[$smW, $smH], [$lgW]] = $item['size'];
            $sm = asset('assets/img/honours/'.$slug.'-sm.webp');
            $lg = asset('assets/img/honours/'.$slug.'-lg.webp');

            $items[] = [
                'slug' => $slug,
                'roll' => $item['roll'],
                'mark' => $pick($item['mark'] ?? null),
                'title' => $pick($item['title'] ?? null),
                'note' => $pick($item['note'] ?? null),
                'caption' => (string) $pick($item['caption']),
                'src' => $sm,
                'full' => $lg,
                'srcset' => $sm.' 640w, '.$lg.' '.$lgW.'w',
                'width' => $smW,
                'height' => $smH,
                'portrait' => $smH > $smW,
            ];
        }

        return $items;
    }

    /** The honours listed in the homepage and About page section. */
    public static function roll(?string $locale = null): array
    {
        return array_values(array_filter(self::all($locale), fn (array $item) => $item['roll']));
    }
}
