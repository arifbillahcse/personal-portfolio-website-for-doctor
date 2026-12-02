<?php

/*
|--------------------------------------------------------------------------
| Draft page content for the 10 conditions (English + Bangla)
|--------------------------------------------------------------------------
|
| General patient information based on standard medical guidance. It is a
| DRAFT: the doctor must read and approve each page, then set "Content
| checked by the doctor on" in the admin panel. Until then the site does not
| show "Medically reviewed". No medicine doses are given on purpose.
|
| Loaded by ServiceContentSeeder, which only fills fields that are empty.
|
*/

$seoDescription = fn (string $en, string $bn) => [
    'en' => $en.' in Dhaka by Prof. Dr. A.K.M. Mostafa Hossain, chest specialist, former Director of NIDCH.',
    'bn' => $bn.' — অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন, বক্ষব্যাধি বিশেষজ্ঞ, NIDCH-এর প্রাক্তন পরিচালক।',
];

return [

    'asthma' => [
        'seo_title' => ['en' => 'Asthma Specialist in Dhaka – Diagnosis & Treatment', 'bn' => 'ঢাকায় অ্যাজমা বিশেষজ্ঞ – নির্ণয় ও চিকিৎসা'],
        'seo_description' => $seoDescription('Asthma diagnosis and treatment', 'ঢাকায় অ্যাজমার নির্ণয় ও চিকিৎসা'),
        'symptoms' => [
            'en' => "Wheezing or a whistling sound when breathing\nShortness of breath, especially at night or early morning\nChest tightness\nCough that gets worse at night, with exercise or in cold air",
            'bn' => "শ্বাস নেওয়ার সময় বাঁশির মতো শোঁ শোঁ শব্দ\nশ্বাসকষ্ট, বিশেষ করে রাতে বা ভোরে\nবুকে চাপ বা আঁটসাঁট ভাব\nরাতে, ব্যায়ামে বা ঠান্ডা বাতাসে বেড়ে যাওয়া কাশি",
        ],
        'body' => [
            'en' => '<p>Asthma is a long-term condition in which the airways become inflamed and narrow, making it hard to breathe. With the right diagnosis and a clear treatment plan, most people with asthma can live, work and sleep normally.</p>'
                .'<h2>How asthma is diagnosed</h2><ul><li>A detailed history of symptoms and triggers such as dust, smoke, cold air or infections</li><li>Spirometry (a breathing test), often before and after an inhaler, to measure how open the airways are</li><li>Peak-flow monitoring and other tests when needed</li></ul>'
                .'<h2>Treatment and control</h2><ul><li>A personal plan with preventer and reliever inhalers</li><li>Checking inhaler technique — using an inhaler the wrong way is a common reason asthma stays uncontrolled</li><li>Finding and reducing triggers at home and at work</li><li>Regular follow-up to adjust treatment as symptoms improve</li></ul>'
                .'<p><strong>Get urgent help</strong> if breathlessness is severe, you cannot speak in full sentences, your reliever inhaler is not helping, or your lips turn blue.</p>',
            'bn' => '<p>অ্যাজমা বা হাঁপানি একটি দীর্ঘমেয়াদি রোগ, যেখানে শ্বাসনালিতে প্রদাহ হয়ে তা সরু হয়ে যায় এবং শ্বাস নিতে কষ্ট হয়। সঠিক রোগনির্ণয় ও সুনির্দিষ্ট চিকিৎসা পরিকল্পনা মেনে চললে বেশিরভাগ অ্যাজমা রোগী স্বাভাবিকভাবে কাজ, চলাফেরা ও ঘুমাতে পারেন।</p>'
                .'<h2>অ্যাজমা কীভাবে নির্ণয় করা হয়</h2><ul><li>লক্ষণ ও ট্রিগার (ধুলাবালি, ধোঁয়া, ঠান্ডা বাতাস, সংক্রমণ) সম্পর্কে বিস্তারিত ইতিহাস</li><li>স্পাইরোমেট্রি (শ্বাসের পরীক্ষা), প্রায়ই ইনহেলার নেওয়ার আগে ও পরে, যাতে শ্বাসনালি কতটা খোলা তা বোঝা যায়</li><li>প্রয়োজনে পিক-ফ্লো পর্যবেক্ষণ ও অন্যান্য পরীক্ষা</li></ul>'
                .'<h2>চিকিৎসা ও নিয়ন্ত্রণ</h2><ul><li>প্রতিরোধক (প্রিভেন্টার) ও উপশমকারী (রিলিভার) ইনহেলারসহ ব্যক্তিগত চিকিৎসা পরিকল্পনা</li><li>ইনহেলার নেওয়ার নিয়ম যাচাই — ভুল নিয়মে ইনহেলার নেওয়া অ্যাজমা নিয়ন্ত্রণে না থাকার একটি সাধারণ কারণ</li><li>বাসা ও কর্মস্থলে ট্রিগার চিহ্নিত করা ও কমানো</li><li>নিয়মিত ফলো-আপে উন্নতি অনুযায়ী চিকিৎসা সমন্বয়</li></ul>'
                .'<p><strong>জরুরি চিকিৎসা নিন</strong> যদি তীব্র শ্বাসকষ্ট হয়, পুরো বাক্য বলতে না পারেন, রিলিভার ইনহেলারে উপকার না পান, অথবা ঠোঁট নীলচে হয়ে যায়।</p>',
        ],
    ],

    'pneumonia-lung-infections' => [
        'seo_title' => ['en' => 'Pneumonia & Lung Infection Treatment in Dhaka', 'bn' => 'ঢাকায় নিউমোনিয়া ও ফুসফুসের সংক্রমণের চিকিৎসা'],
        'seo_description' => $seoDescription('Pneumonia and chest infection treatment', 'নিউমোনিয়া ও বুকের সংক্রমণের চিকিৎসা'),
        'symptoms' => [
            'en' => "Fever, chills or sweating\nCough, often with yellow, green or blood-stained phlegm\nShortness of breath\nChest pain that gets worse when breathing in or coughing\nTiredness and loss of appetite",
            'bn' => "জ্বর, শীত লাগা বা ঘাম\nকাশি, প্রায়ই হলুদ, সবুজ বা রক্তমিশ্রিত কফসহ\nশ্বাসকষ্ট\nশ্বাস নিলে বা কাশলে বেড়ে যাওয়া বুকে ব্যথা\nক্লান্তি ও ক্ষুধামান্দ্য",
        ],
        'body' => [
            'en' => '<p>Pneumonia is an infection that inflames the air sacs in one or both lungs, which may fill with fluid. It can be mild or serious, and is more dangerous for young children, older adults, smokers and people with diabetes, heart or lung disease.</p>'
                .'<h2>Assessment</h2><ul><li>Clinical examination, including the oxygen level</li><li>Chest X-ray and blood tests</li><li>Sputum tests when needed to find the cause, including tests for tuberculosis</li></ul>'
                .'<h2>Treatment</h2><ul><li>Treatment matched to the likely cause and severity, including antibiotics when a bacterial infection is suspected</li><li>Advice on fluids, rest and fever control</li><li>Referral for hospital care when oxygen levels are low or symptoms are severe</li><li>Follow-up to make sure the lungs have fully recovered, and advice on influenza and pneumococcal vaccines</li></ul>'
                .'<p><strong>Get urgent help</strong> for fast or difficult breathing, confusion, bluish lips, or chest pain with a high fever.</p>',
            'bn' => '<p>নিউমোনিয়া হলো ফুসফুসের সংক্রমণ, যাতে একটি বা দুটি ফুসফুসের বায়ুথলিতে প্রদাহ হয় এবং সেগুলোতে তরল জমতে পারে। এটি হালকা থেকে গুরুতর হতে পারে; শিশু, বয়স্ক, ধূমপায়ী এবং ডায়াবেটিস, হৃদ্‌রোগ বা ফুসফুসের রোগে আক্রান্তদের জন্য বেশি ঝুঁকিপূর্ণ।</p>'
                .'<h2>পরীক্ষা ও মূল্যায়ন</h2><ul><li>শারীরিক পরীক্ষা, রক্তে অক্সিজেনের মাত্রা মাপাসহ</li><li>বুকের এক্স-রে ও রক্ত পরীক্ষা</li><li>প্রয়োজনে কারণ নির্ণয়ে কফ পরীক্ষা, যক্ষ্মার পরীক্ষাসহ</li></ul>'
                .'<h2>চিকিৎসা</h2><ul><li>সম্ভাব্য কারণ ও তীব্রতা অনুযায়ী চিকিৎসা, ব্যাকটেরিয়াজনিত সংক্রমণের সন্দেহে অ্যান্টিবায়োটিকসহ</li><li>পর্যাপ্ত পানি, বিশ্রাম ও জ্বর নিয়ন্ত্রণের পরামর্শ</li><li>অক্সিজেন কম বা লক্ষণ গুরুতর হলে হাসপাতালে ভর্তির পরামর্শ</li><li>ফুসফুস পুরোপুরি সেরেছে কিনা দেখতে ফলো-আপ, এবং ইনফ্লুয়েঞ্জা ও নিউমোকক্কাল টিকার পরামর্শ</li></ul>'
                .'<p><strong>জরুরি চিকিৎসা নিন</strong> যদি দ্রুত বা কষ্টকর শ্বাস, বিভ্রান্তি, ঠোঁট নীলচে হওয়া, অথবা উচ্চ জ্বরের সঙ্গে বুকে ব্যথা থাকে।</p>',
        ],
    ],

    'tuberculosis' => [
        'seo_title' => ['en' => 'TB (Tuberculosis) Specialist in Dhaka', 'bn' => 'ঢাকায় যক্ষ্মা (টিবি) বিশেষজ্ঞ'],
        'seo_description' => $seoDescription('TB diagnosis and full-course treatment', 'যক্ষ্মা নির্ণয় ও পূর্ণ মেয়াদি চিকিৎসা'),
        'symptoms' => [
            'en' => "Cough lasting more than two weeks\nFever, often in the evening\nNight sweats\nWeight loss and loss of appetite\nCoughing up blood",
            'bn' => "দুই সপ্তাহের বেশি কাশি\nজ্বর, প্রায়ই সন্ধ্যায়\nরাতে ঘাম\nওজন কমে যাওয়া ও ক্ষুধামান্দ্য\nকাশির সঙ্গে রক্ত",
        ],
        'body' => [
            'en' => '<p>Tuberculosis (TB) is an infection caused by the bacterium <em>Mycobacterium tuberculosis</em>. It most often affects the lungs and spreads through the air when a person with active lung TB coughs. TB is curable when the full course of treatment is completed.</p>'
                .'<h2>Diagnosis</h2><ul><li>Sputum tests, including rapid molecular tests (such as GeneXpert) that also detect drug resistance</li><li>Chest X-ray and, when needed, other tests</li><li>Assessment for TB outside the lungs, for example in the pleura or lymph nodes</li></ul>'
                .'<h2>Treatment</h2><ul><li>A standard course of several TB medicines taken daily for at least six months</li><li>Close follow-up for side effects and progress</li><li>Guidance on the National Tuberculosis Control Programme, which provides TB medicines free of charge in Bangladesh</li><li>Screening advice for family members and close contacts</li></ul>'
                .'<p><strong>Never stop TB medicines early</strong>, even if you feel better. Stopping early can lead to drug-resistant TB, which is much harder to treat.</p>',
            'bn' => '<p>যক্ষ্মা (টিবি) <em>মাইকোব্যাকটেরিয়াম টিউবারকুলোসিস</em> নামের ব্যাকটেরিয়াজনিত সংক্রমণ। এটি সবচেয়ে বেশি ফুসফুসে হয় এবং সক্রিয় ফুসফুসের যক্ষ্মায় আক্রান্ত ব্যক্তির কাশির মাধ্যমে বাতাসে ছড়ায়। পূর্ণ মেয়াদে চিকিৎসা সম্পন্ন করলে যক্ষ্মা সম্পূর্ণ ভালো হয়।</p>'
                .'<h2>রোগনির্ণয়</h2><ul><li>কফ পরীক্ষা, দ্রুত মলিকুলার পরীক্ষা (যেমন জিন-এক্সপার্ট) সহ, যা ওষুধ প্রতিরোধী যক্ষ্মাও শনাক্ত করে</li><li>বুকের এক্স-রে এবং প্রয়োজনে অন্যান্য পরীক্ষা</li><li>ফুসফুসের বাইরের যক্ষ্মা, যেমন প্লুরা বা লসিকাগ্রন্থির যক্ষ্মার মূল্যায়ন</li></ul>'
                .'<h2>চিকিৎসা</h2><ul><li>অন্তত ছয় মাস প্রতিদিন কয়েকটি যক্ষ্মার ওষুধের নির্ধারিত কোর্স</li><li>পার্শ্বপ্রতিক্রিয়া ও উন্নতি দেখতে নিয়মিত ফলো-আপ</li><li>জাতীয় যক্ষ্মা নিয়ন্ত্রণ কর্মসূচি সম্পর্কে পরামর্শ — বাংলাদেশে এই কর্মসূচির আওতায় যক্ষ্মার ওষুধ বিনামূল্যে পাওয়া যায়</li><li>পরিবারের সদস্য ও ঘনিষ্ঠজনদের পরীক্ষার পরামর্শ</li></ul>'
                .'<p><strong>ভালো লাগলেও কখনো মাঝপথে যক্ষ্মার ওষুধ বন্ধ করবেন না।</strong> আগে বন্ধ করলে ওষুধ প্রতিরোধী যক্ষ্মা হতে পারে, যার চিকিৎসা অনেক কঠিন।</p>',
        ],
    ],

    'chronic-cough' => [
        'seo_title' => ['en' => 'Chronic Cough Specialist in Dhaka', 'bn' => 'দীর্ঘস্থায়ী কাশির চিকিৎসা – ঢাকা'],
        'seo_description' => $seoDescription('Finding and treating the cause of chronic cough', 'দীর্ঘস্থায়ী কাশির কারণ নির্ণয় ও চিকিৎসা'),
        'symptoms' => [
            'en' => "Cough lasting more than eight weeks\nDry cough or cough with phlegm\nCough that disturbs sleep\nHoarse voice or frequent throat clearing",
            'bn' => "আট সপ্তাহের বেশি কাশি\nশুকনো কাশি বা কফসহ কাশি\nঘুম ভেঙে যাওয়ার মতো কাশি\nগলা বসে যাওয়া বা বারবার গলা খাঁকারি",
        ],
        'body' => [
            'en' => '<p>A cough that lasts more than eight weeks in adults is called a chronic cough. It is not a disease in itself but a sign of an underlying problem, and finding that cause is the key to treating it.</p>'
                .'<h2>Common causes</h2><ul><li>Asthma and allergies</li><li>Post-nasal drip from the nose and sinuses</li><li>Acid reflux from the stomach</li><li>Smoking, COPD and air pollution</li><li>Tuberculosis and other infections</li><li>Some blood-pressure medicines (ACE inhibitors)</li><li>Less often, lung fibrosis or lung cancer</li></ul>'
                .'<h2>How the cause is found</h2><ul><li>A careful history and examination</li><li>Chest X-ray, spirometry and sputum tests</li><li>CT scan or other tests when needed</li></ul>'
                .'<p><strong>See a doctor promptly</strong> if you cough up blood, or the cough comes with weight loss, fever, night sweats or breathlessness.</p>',
            'bn' => '<p>প্রাপ্তবয়স্কদের আট সপ্তাহের বেশি স্থায়ী কাশিকে দীর্ঘস্থায়ী কাশি বলে। এটি নিজে কোনো রোগ নয়, বরং ভেতরের কোনো সমস্যার লক্ষণ — আর সেই কারণ খুঁজে বের করাই সঠিক চিকিৎসার মূল চাবি।</p>'
                .'<h2>সাধারণ কারণ</h2><ul><li>অ্যাজমা ও অ্যালার্জি</li><li>নাক ও সাইনাস থেকে গলায় শ্লেষ্মা নামা (পোস্ট-নেজাল ড্রিপ)</li><li>পাকস্থলীর অ্যাসিড রিফ্লাক্স</li><li>ধূমপান, সিওপিডি ও বায়ুদূষণ</li><li>যক্ষ্মা ও অন্যান্য সংক্রমণ</li><li>উচ্চ রক্তচাপের কিছু ওষুধ (এসিই ইনহিবিটর)</li><li>তুলনামূলক কম ক্ষেত্রে ফুসফুসের ফাইব্রোসিস বা ফুসফুসের ক্যান্সার</li></ul>'
                .'<h2>কারণ কীভাবে খোঁজা হয়</h2><ul><li>বিস্তারিত ইতিহাস ও শারীরিক পরীক্ষা</li><li>বুকের এক্স-রে, স্পাইরোমেট্রি ও কফ পরীক্ষা</li><li>প্রয়োজনে সিটি স্ক্যান বা অন্যান্য পরীক্ষা</li></ul>'
                .'<p><strong>দেরি না করে চিকিৎসকের পরামর্শ নিন</strong> যদি কাশির সঙ্গে রক্ত আসে, অথবা ওজন কমা, জ্বর, রাতে ঘাম বা শ্বাসকষ্ট থাকে।</p>',
        ],
    ],

    'copd' => [
        'seo_title' => ['en' => 'COPD Specialist in Dhaka – Treatment & Care', 'bn' => 'ঢাকায় সিওপিডি বিশেষজ্ঞ – চিকিৎসা ও পরিচর্যা'],
        'seo_description' => $seoDescription('COPD diagnosis, inhaler treatment and care', 'সিওপিডির নির্ণয়, চিকিৎসা ও পরিচর্যা'),
        'symptoms' => [
            'en' => "Breathlessness that slowly gets worse, especially with activity\nLong-standing cough with phlegm\nWheezing\nFrequent chest infections",
            'bn' => "ধীরে ধীরে বাড়তে থাকা শ্বাসকষ্ট, বিশেষ করে কাজের সময়\nদীর্ঘদিনের কফসহ কাশি\nশ্বাসে শোঁ শোঁ শব্দ\nবারবার বুকে সংক্রমণ",
        ],
        'body' => [
            'en' => '<p>Chronic obstructive pulmonary disease (COPD) is a long-term lung disease that makes breathing gradually harder. It includes chronic bronchitis and emphysema. The most common causes are smoking and long-term exposure to smoke from cooking fires (wood, straw or dung), dust and air pollution.</p>'
                .'<h2>Diagnosis</h2><ul><li>Spirometry to confirm airflow limitation and assess severity</li><li>Chest X-ray and oxygen measurement</li><li>Checking for other conditions such as asthma, heart disease or old TB damage</li></ul>'
                .'<h2>Treatment and care</h2><ul><li>Stopping smoking — the single most important step</li><li>Inhaled medicines to open the airways and reduce flare-ups</li><li>Breathing exercises and pulmonary rehabilitation</li><li>Influenza and pneumococcal vaccines</li><li>A written plan for flare-ups, and home oxygen when needed</li></ul>'
                .'<p>COPD cannot be cured, but good treatment eases breathlessness, reduces flare-ups and keeps people active for longer.</p>',
            'bn' => '<p>ক্রনিক অবস্ট্রাকটিভ পালমোনারি ডিজিজ (সিওপিডি) একটি দীর্ঘমেয়াদি ফুসফুসের রোগ, যাতে সময়ের সঙ্গে শ্বাস নেওয়া ক্রমশ কঠিন হয়ে পড়ে। ক্রনিক ব্রংকাইটিস ও এমফাইসিমা এর অন্তর্ভুক্ত। সবচেয়ে সাধারণ কারণ ধূমপান এবং দীর্ঘদিন রান্নার চুলার ধোঁয়া (লাকড়ি, খড়, গোবর ইত্যাদি), ধুলাবালি ও বায়ুদূষণের সংস্পর্শে থাকা।</p>'
                .'<h2>রোগনির্ণয়</h2><ul><li>শ্বাসপ্রবাহের বাধা নিশ্চিত করতে ও তীব্রতা নির্ণয়ে স্পাইরোমেট্রি</li><li>বুকের এক্স-রে ও অক্সিজেনের মাত্রা পরিমাপ</li><li>অ্যাজমা, হৃদ্‌রোগ বা পুরোনো যক্ষ্মার ক্ষতির মতো অন্যান্য সমস্যা আছে কিনা যাচাই</li></ul>'
                .'<h2>চিকিৎসা ও পরিচর্যা</h2><ul><li>ধূমপান ছাড়া — সবচেয়ে গুরুত্বপূর্ণ পদক্ষেপ</li><li>শ্বাসনালি খুলে দিতে ও হঠাৎ অবনতি কমাতে ইনহেলারের ওষুধ</li><li>শ্বাসের ব্যায়াম ও পালমোনারি রিহ্যাবিলিটেশন</li><li>ইনফ্লুয়েঞ্জা ও নিউমোকক্কাল টিকা</li><li>হঠাৎ অবনতির জন্য লিখিত পরিকল্পনা, এবং প্রয়োজনে বাসায় অক্সিজেন</li></ul>'
                .'<p>সিওপিডি পুরোপুরি সারে না, তবে সঠিক চিকিৎসায় শ্বাসকষ্ট কমে, হঠাৎ অবনতি কম হয় এবং রোগী দীর্ঘদিন সক্রিয় থাকতে পারেন।</p>',
        ],
    ],

    'bronchitis' => [
        'seo_title' => ['en' => 'Bronchitis Treatment in Dhaka', 'bn' => 'ঢাকায় ব্রংকাইটিসের চিকিৎসা'],
        'seo_description' => $seoDescription('Bronchitis assessment and treatment', 'ব্রংকাইটিসের মূল্যায়ন ও চিকিৎসা'),
        'symptoms' => [
            'en' => "Cough, with or without phlegm\nChest discomfort or tightness\nMild fever and tiredness\nWheezing or breathlessness",
            'bn' => "কফসহ বা কফ ছাড়া কাশি\nবুকে অস্বস্তি বা চাপ\nহালকা জ্বর ও ক্লান্তি\nশ্বাসে শোঁ শোঁ শব্দ বা শ্বাসকষ্ট",
        ],
        'body' => [
            'en' => '<p>Bronchitis is inflammation of the airways (bronchi). Acute bronchitis usually follows a cold or flu and gets better within one to three weeks. Chronic bronchitis — a cough with phlegm on most days for at least three months, two years in a row — is usually linked to smoking or smoke exposure and is part of COPD.</p>'
                .'<h2>Assessment</h2><ul><li>Examination to rule out pneumonia, asthma or TB</li><li>Chest X-ray or spirometry when symptoms last or keep coming back</li></ul>'
                .'<h2>Treatment</h2><ul><li>Acute bronchitis: rest, fluids and relief of cough and fever. Antibiotics are usually not needed, because most cases are caused by viruses</li><li>Chronic bronchitis: stopping smoking, inhaled medicines and long-term care as for COPD</li></ul>'
                .'<p><strong>See a doctor</strong> if the cough lasts more than three weeks, or you have a high fever, breathlessness, chest pain or blood in the phlegm.</p>',
            'bn' => '<p>ব্রংকাইটিস হলো শ্বাসনালির (ব্রংকাই) প্রদাহ। তীব্র (অ্যাকিউট) ব্রংকাইটিস সাধারণত সর্দি-কাশি বা ফ্লুর পরে হয় এবং এক থেকে তিন সপ্তাহের মধ্যে সেরে যায়। দীর্ঘমেয়াদি (ক্রনিক) ব্রংকাইটিস — পরপর দুই বছর, বছরে অন্তত তিন মাস প্রায় প্রতিদিন কফসহ কাশি — সাধারণত ধূমপান বা ধোঁয়ার সংস্পর্শের সঙ্গে সম্পর্কিত এবং এটি সিওপিডির অংশ।</p>'
                .'<h2>মূল্যায়ন</h2><ul><li>নিউমোনিয়া, অ্যাজমা বা যক্ষ্মা আছে কিনা দেখতে শারীরিক পরীক্ষা</li><li>লক্ষণ দীর্ঘস্থায়ী হলে বা বারবার হলে বুকের এক্স-রে বা স্পাইরোমেট্রি</li></ul>'
                .'<h2>চিকিৎসা</h2><ul><li>তীব্র ব্রংকাইটিস: বিশ্রাম, পর্যাপ্ত পানি এবং কাশি ও জ্বরের উপশম। বেশিরভাগ ক্ষেত্রে ভাইরাস দায়ী, তাই সাধারণত অ্যান্টিবায়োটিকের প্রয়োজন হয় না</li><li>দীর্ঘমেয়াদি ব্রংকাইটিস: ধূমপান ছাড়া, ইনহেলারের ওষুধ এবং সিওপিডির মতো দীর্ঘমেয়াদি পরিচর্যা</li></ul>'
                .'<p><strong>চিকিৎসকের পরামর্শ নিন</strong> যদি কাশি তিন সপ্তাহের বেশি থাকে, অথবা উচ্চ জ্বর, শ্বাসকষ্ট, বুকে ব্যথা বা কফে রক্ত দেখা যায়।</p>',
        ],
    ],

    'allergic-respiratory-problems' => [
        'seo_title' => ['en' => 'Allergy & Allergic Asthma Specialist in Dhaka', 'bn' => 'ঢাকায় অ্যালার্জি ও অ্যালার্জিক অ্যাজমার চিকিৎসা'],
        'seo_description' => $seoDescription('Allergic rhinitis and allergic asthma care', 'অ্যালার্জিক রাইনাইটিস ও অ্যালার্জিক অ্যাজমার চিকিৎসা'),
        'symptoms' => [
            'en' => "Sneezing, runny or blocked nose\nItchy, watery eyes\nCough or wheeze after exposure to dust or smoke\nSymptoms that come with the seasons or in particular places",
            'bn' => "হাঁচি, নাক দিয়ে পানি পড়া বা নাক বন্ধ\nচোখ চুলকানো ও পানি পড়া\nধুলা বা ধোঁয়ার সংস্পর্শে কাশি বা শ্বাসে শব্দ\nনির্দিষ্ট ঋতু বা জায়গায় লক্ষণ বেড়ে যাওয়া",
        ],
        'body' => [
            'en' => '<p>Allergies happen when the immune system overreacts to harmless substances. In the nose this causes allergic rhinitis; in the lungs it can trigger or worsen asthma. The two often occur together, and treating both gives the best results.</p>'
                .'<h2>Common triggers</h2><ul><li>House dust mites</li><li>Pollen and seasonal changes</li><li>Mould and damp</li><li>Pet hair and cockroaches</li><li>Smoke, strong smells and air pollution</li></ul>'
                .'<h2>Assessment and treatment</h2><ul><li>A detailed history to identify triggers, with spirometry to check the lungs</li><li>Allergy tests when they will change treatment</li><li>Practical advice to reduce exposure at home</li><li>Nasal sprays, antihistamines and inhalers as needed, with clear instructions on how to use them</li></ul>',
            'bn' => '<p>রোগ প্রতিরোধ ব্যবস্থা যখন ক্ষতিকর নয় এমন কোনো উপাদানের প্রতি অতিরিক্ত প্রতিক্রিয়া দেখায়, তখন অ্যালার্জি হয়। নাকে এটি অ্যালার্জিক রাইনাইটিস ঘটায়; ফুসফুসে এটি অ্যাজমা শুরু করতে বা বাড়িয়ে দিতে পারে। দুটি প্রায়ই একসঙ্গে থাকে, আর দুটিরই চিকিৎসা করলে সবচেয়ে ভালো ফল পাওয়া যায়।</p>'
                .'<h2>সাধারণ ট্রিগার</h2><ul><li>ঘরের ধুলার মাইট</li><li>ফুলের রেণু ও ঋতু পরিবর্তন</li><li>ছত্রাক ও স্যাঁতসেঁতে পরিবেশ</li><li>পোষা প্রাণীর লোম ও তেলাপোকা</li><li>ধোঁয়া, তীব্র গন্ধ ও বায়ুদূষণ</li></ul>'
                .'<h2>মূল্যায়ন ও চিকিৎসা</h2><ul><li>ট্রিগার চিহ্নিত করতে বিস্তারিত ইতিহাস, এবং ফুসফুস যাচাইয়ে স্পাইরোমেট্রি</li><li>চিকিৎসায় কাজে লাগলে অ্যালার্জি পরীক্ষা</li><li>বাসায় ট্রিগার এড়ানোর কার্যকর পরামর্শ</li><li>প্রয়োজন অনুযায়ী নাকের স্প্রে, অ্যান্টিহিস্টামিন ও ইনহেলার, ব্যবহারের স্পষ্ট নির্দেশনাসহ</li></ul>',
        ],
    ],

    'pleural-effusion' => [
        'seo_title' => ['en' => 'Fluid in the Lungs (Pleural Effusion) – Dhaka', 'bn' => 'ফুসফুসে পানি জমা (প্লুরাল ইফিউশন) – চিকিৎসা, ঢাকা'],
        'seo_description' => $seoDescription('Pleural effusion diagnosis and treatment', 'ফুসফুসে পানি জমার কারণ নির্ণয় ও চিকিৎসা'),
        'symptoms' => [
            'en' => "Shortness of breath\nChest pain, especially when breathing in deeply\nDry cough\nFever, if it is caused by an infection",
            'bn' => "শ্বাসকষ্ট\nবুকে ব্যথা, বিশেষ করে গভীর শ্বাস নিলে\nশুকনো কাশি\nসংক্রমণের কারণে হলে জ্বর",
        ],
        'body' => [
            'en' => '<p>A pleural effusion is a build-up of fluid between the lung and the chest wall. It is a sign of another condition, so treatment depends on finding the cause. In Bangladesh, tuberculosis and pneumonia are common causes; heart, kidney and liver disease and cancer are others.</p>'
                .'<h2>Diagnosis</h2><ul><li>Chest X-ray and ultrasound of the chest</li><li>Pleural aspiration (thoracentesis): taking a small sample of the fluid with a fine needle for laboratory tests</li><li>Further tests, such as a CT scan or pleural biopsy, when the cause is unclear</li></ul>'
                .'<h2>Treatment</h2><ul><li>Treating the underlying cause, for example with TB medicines or antibiotics</li><li>Draining larger effusions to relieve breathlessness</li><li>Follow-up X-rays to make sure the fluid has cleared</li></ul>',
            'bn' => '<p>ফুসফুস ও বুকের দেয়ালের মাঝখানে তরল জমাকে প্লুরাল ইফিউশন বা ফুসফুসে পানি জমা বলে। এটি অন্য কোনো রোগের লক্ষণ, তাই চিকিৎসা নির্ভর করে কারণ খুঁজে বের করার ওপর। বাংলাদেশে যক্ষ্মা ও নিউমোনিয়া এর সাধারণ কারণ; এছাড়া হৃদ্‌রোগ, কিডনি ও লিভারের রোগ এবং ক্যান্সারেও এটি হতে পারে।</p>'
                .'<h2>রোগনির্ণয়</h2><ul><li>বুকের এক্স-রে ও আল্ট্রাসনোগ্রাম</li><li>প্লুরাল অ্যাসপিরেশন (থোরাসেন্টেসিস): সূক্ষ্ম সুচ দিয়ে অল্প পরিমাণ তরল নিয়ে ল্যাবরেটরিতে পরীক্ষা</li><li>কারণ স্পষ্ট না হলে সিটি স্ক্যান বা প্লুরাল বায়োপসির মতো আরও পরীক্ষা</li></ul>'
                .'<h2>চিকিৎসা</h2><ul><li>মূল কারণের চিকিৎসা, যেমন যক্ষ্মার ওষুধ বা অ্যান্টিবায়োটিক</li><li>শ্বাসকষ্ট কমাতে বেশি পরিমাণ তরল বের করে দেওয়া</li><li>তরল সম্পূর্ণ সরেছে কিনা দেখতে ফলো-আপ এক্স-রে</li></ul>',
        ],
    ],

    'chronic-respiratory-diseases' => [
        'seo_title' => ['en' => 'Chronic Lung Disease Care in Dhaka', 'bn' => 'দীর্ঘমেয়াদি ফুসফুসের রোগের চিকিৎসা – ঢাকা'],
        'seo_description' => $seoDescription('Long-term care for chronic lung disease', 'দীর্ঘমেয়াদি ফুসফুসের রোগের পরিচর্যা'),
        'symptoms' => [
            'en' => "Breathlessness that limits daily activities\nCough or phlegm on most days\nFrequent chest infections\nTiredness and less ability to exercise",
            'bn' => "দৈনন্দিন কাজে বাধা দেওয়ার মতো শ্বাসকষ্ট\nপ্রায় প্রতিদিন কাশি বা কফ\nবারবার বুকে সংক্রমণ\nক্লান্তি ও পরিশ্রমের সক্ষমতা কমে যাওয়া",
        ],
        'body' => [
            'en' => '<p>Some lung conditions need care over many years. With regular follow-up, the right medicines and simple lifestyle measures, most people can keep their symptoms under control and avoid hospital admissions.</p>'
                .'<h2>Conditions followed up</h2><ul><li>Asthma and COPD</li><li>Bronchiectasis (widened, damaged airways with frequent infections)</li><li>Lung damage after tuberculosis</li><li>Interstitial lung disease and lung fibrosis</li><li>Long-standing breathlessness that needs investigation</li></ul>'
                .'<h2>What long-term care includes</h2><ul><li>Regular reviews with spirometry and oxygen checks</li><li>Adjusting inhalers and medicines as needs change</li><li>Pulmonary rehabilitation, breathing exercises and staying active</li><li>Vaccination and early treatment of chest infections</li><li>Assessment for home oxygen when needed</li></ul>',
            'bn' => '<p>কিছু ফুসফুসের রোগে বহু বছর ধরে নিয়মিত পরিচর্যা প্রয়োজন। নিয়মিত ফলো-আপ, সঠিক ওষুধ ও জীবনযাপনে সহজ কিছু পরিবর্তনের মাধ্যমে বেশিরভাগ রোগী লক্ষণ নিয়ন্ত্রণে রাখতে এবং হাসপাতালে ভর্তি এড়াতে পারেন।</p>'
                .'<h2>যেসব রোগের নিয়মিত ফলো-আপ করা হয়</h2><ul><li>অ্যাজমা ও সিওপিডি</li><li>ব্রংকিয়েকটেসিস (শ্বাসনালি প্রসারিত ও ক্ষতিগ্রস্ত হয়ে বারবার সংক্রমণ)</li><li>যক্ষ্মা-পরবর্তী ফুসফুসের ক্ষতি</li><li>ইন্টারস্টিশিয়াল লাং ডিজিজ ও ফুসফুসের ফাইব্রোসিস</li><li>দীর্ঘদিনের শ্বাসকষ্ট, যার কারণ অনুসন্ধান প্রয়োজন</li></ul>'
                .'<h2>দীর্ঘমেয়াদি পরিচর্যায় যা থাকে</h2><ul><li>স্পাইরোমেট্রি ও অক্সিজেন পরিমাপসহ নিয়মিত মূল্যায়ন</li><li>প্রয়োজন অনুযায়ী ইনহেলার ও ওষুধ সমন্বয়</li><li>পালমোনারি রিহ্যাবিলিটেশন, শ্বাসের ব্যায়াম ও সক্রিয় থাকা</li><li>টিকা এবং বুকের সংক্রমণের দ্রুত চিকিৎসা</li><li>প্রয়োজনে বাসায় অক্সিজেনের মূল্যায়ন</li></ul>',
        ],
    ],

    'fever-general-medicine' => [
        'seo_title' => ['en' => 'Fever & Medicine Specialist in Dhaka', 'bn' => 'ঢাকায় জ্বর ও মেডিসিন বিশেষজ্ঞ'],
        'seo_description' => $seoDescription('Fever and general medicine consultation', 'জ্বর ও সাধারণ মেডিসিন পরামর্শ'),
        'symptoms' => [
            'en' => "Fever lasting more than two or three days\nFever with cough, breathlessness or chest pain\nBody aches, headache and tiredness\nFever that keeps coming back",
            'bn' => "দুই-তিন দিনের বেশি জ্বর\nকাশি, শ্বাসকষ্ট বা বুকে ব্যথাসহ জ্বর\nশরীর ব্যথা, মাথাব্যথা ও ক্লান্তি\nবারবার ফিরে আসা জ্বর",
        ],
        'body' => [
            'en' => '<p>Alongside chest medicine, consultation is available for fever and other general (internal) medicine problems in adults, and for the conditions that often come with lung disease.</p>'
                .'<h2>Common reasons to visit</h2><ul><li>Fever and its causes, including viral fever, dengue, typhoid and urinary infections</li><li>Diabetes and high blood pressure, especially in people with lung disease</li><li>Tiredness, weight loss or general weakness that needs investigation</li></ul>'
                .'<h2>Approach</h2><ul><li>A careful history and examination</li><li>Only the tests that are needed, such as blood counts and cultures</li><li>Clear advice on treatment, fluids and when to come back</li></ul>'
                .'<p><strong>Seek urgent care</strong> for fever with severe abdominal pain, repeated vomiting, bleeding, confusion, breathlessness or drowsiness — these can be warning signs of serious illness such as severe dengue.</p>',
            'bn' => '<p>বক্ষব্যাধির পাশাপাশি প্রাপ্তবয়স্কদের জ্বর ও অন্যান্য সাধারণ মেডিসিন সমস্যা এবং ফুসফুসের রোগের সঙ্গে প্রায়ই থাকা অন্যান্য রোগের জন্য পরামর্শ দেওয়া হয়।</p>'
                .'<h2>সাধারণত যেসব কারণে রোগীরা আসেন</h2><ul><li>জ্বর ও এর কারণ, যেমন ভাইরাল জ্বর, ডেঙ্গু, টাইফয়েড ও প্রস্রাবের সংক্রমণ</li><li>ডায়াবেটিস ও উচ্চ রক্তচাপ, বিশেষ করে ফুসফুসের রোগীদের ক্ষেত্রে</li><li>ক্লান্তি, ওজন কমা বা সাধারণ দুর্বলতা, যার কারণ অনুসন্ধান প্রয়োজন</li></ul>'
                .'<h2>চিকিৎসা পদ্ধতি</h2><ul><li>বিস্তারিত ইতিহাস ও শারীরিক পরীক্ষা</li><li>শুধু প্রয়োজনীয় পরীক্ষা, যেমন রক্তের কাউন্ট ও কালচার</li><li>চিকিৎসা, পানি পান এবং কখন আবার আসতে হবে সে বিষয়ে স্পষ্ট পরামর্শ</li></ul>'
                .'<p><strong>জরুরি চিকিৎসা নিন</strong> যদি জ্বরের সঙ্গে তীব্র পেটব্যথা, বারবার বমি, রক্তপাত, বিভ্রান্তি, শ্বাসকষ্ট বা অতিরিক্ত ঘুমঘুম ভাব থাকে — এগুলো মারাত্মক ডেঙ্গুর মতো গুরুতর রোগের সতর্কসংকেত হতে পারে।</p>',
        ],
    ],

];
