<?php

/*
 * Photos bundled with the site, added to the gallery by `php artisan site:add-gallery-photos`.
 * Files live in database/content/gallery/. Order matters: the first five published photos
 * fill the homepage "Moments" mosaic, and the first frame is a tall arch, so it gets the
 * portrait photo.
 */

return [
    'chest-examination.jpg' => [
        'en' => 'Chest examination',
        'bn' => 'বুক পরীক্ষা',
    ],
    'consultation.webp' => [
        'en' => 'Consultation at the chamber',
        'bn' => 'চেম্বারে রোগীর সঙ্গে পরামর্শ',
    ],
    'ward-round.jpg' => [
        'en' => 'Ward round',
        'bn' => 'ওয়ার্ড রাউন্ডে',
    ],
    'listening-to-the-lungs.webp' => [
        'en' => 'Listening to the lungs',
        'bn' => 'ফুসফুসের শব্দ পরীক্ষা',
    ],
    'explaining-an-x-ray.webp' => [
        'en' => 'Explaining a chest X-ray',
        'bn' => 'বুকের এক্স-রে বুঝিয়ে বলা',
    ],
];
