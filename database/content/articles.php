<?php

/*
|--------------------------------------------------------------------------
| Draft health articles (English + Bangla)
|--------------------------------------------------------------------------
|
| General patient education written from standard guidance. They are saved
| as DRAFTS: nothing is public until the doctor has read an article, set
| "Reviewed by the doctor on", and changed its status to Published in the
| admin panel. No medicine doses are given on purpose.
|
| Loaded by ArticleContentSeeder, which skips any slug that already exists.
|
*/

return [

    'how-to-use-an-inhaler-correctly' => [
        'category' => 'asthma',
        'title' => ['en' => 'How to use an inhaler correctly', 'bn' => 'ইনহেলার ব্যবহারের সঠিক নিয়ম'],
        'excerpt' => [
            'en' => 'Many people with asthma or COPD use their inhaler the wrong way, so the medicine never reaches the lungs. These simple steps make every puff count.',
            'bn' => 'অনেক অ্যাজমা ও সিওপিডি রোগী ভুল নিয়মে ইনহেলার নেন, ফলে ওষুধ ফুসফুস পর্যন্ত পৌঁছায় না। এই সহজ ধাপগুলো মেনে চললে প্রতিটি পাফ কাজে লাগবে।',
        ],
        'seo_title' => ['en' => 'How to Use an Inhaler Correctly – Step by Step', 'bn' => 'ইনহেলার ব্যবহারের সঠিক নিয়ম – ধাপে ধাপে'],
        'seo_description' => [
            'en' => 'Step-by-step guide to using an asthma or COPD inhaler correctly, with common mistakes and when to use a spacer. From a chest specialist in Dhaka.',
            'bn' => 'অ্যাজমা ও সিওপিডির ইনহেলার সঠিকভাবে ব্যবহারের ধাপ, সাধারণ ভুল এবং স্পেসার কখন দরকার — ঢাকার বক্ষব্যাধি বিশেষজ্ঞের পরামর্শ।',
        ],
        'body' => [
            'en' => '<p>An inhaler only works if the medicine reaches deep into the lungs. Studies around the world show that a large share of patients make at least one mistake when using their inhaler, which is a common reason asthma or COPD stays uncontrolled.</p>'
                .'<h2>Using a metered-dose (spray) inhaler</h2><ol><li>Remove the cap and shake the inhaler well.</li><li>Breathe out gently, away from the inhaler.</li><li>Put the mouthpiece between your teeth and close your lips around it.</li><li>Start breathing in slowly and deeply, and press the canister once at the same time.</li><li>Keep breathing in until your lungs are full, then hold your breath for about 10 seconds, or as long as is comfortable.</li><li>If a second puff is prescribed, wait about 30–60 seconds and repeat.</li></ol>'
                .'<h2>Common mistakes</h2><ul><li>Pressing the inhaler before or after breathing in, instead of at the same time</li><li>Breathing in too fast</li><li>Not holding the breath afterwards</li><li>Using an empty inhaler — check the counter or the expiry date</li></ul>'
                .'<h2>Tips</h2><ul><li>A <strong>spacer</strong> (a plastic chamber that fits on the inhaler) makes spray inhalers much easier to use, especially for children and older adults.</li><li>After a steroid (preventer) inhaler, rinse your mouth with water and spit it out, to help prevent a sore throat or thrush.</li><li>Dry-powder inhalers are used differently: they need a fast, deep breath in. Ask for a demonstration of your own device.</li></ul>'
                .'<p>Bring your inhaler to every visit to the chamber, so your technique can be checked.</p>',
            'bn' => '<p>ইনহেলারের ওষুধ ফুসফুসের গভীরে পৌঁছালে তবেই তা কাজ করে। সারা বিশ্বের গবেষণায় দেখা গেছে, বেশিরভাগ রোগীই ইনহেলার নেওয়ার সময় অন্তত একটি ভুল করেন — অ্যাজমা বা সিওপিডি নিয়ন্ত্রণে না থাকার এটি একটি সাধারণ কারণ।</p>'
                .'<h2>স্প্রে ইনহেলার (মিটারড-ডোজ) ব্যবহারের নিয়ম</h2><ol><li>ঢাকনা খুলে ইনহেলারটি ভালোভাবে ঝাঁকিয়ে নিন।</li><li>ইনহেলার থেকে মুখ সরিয়ে আস্তে শ্বাস ছেড়ে দিন।</li><li>মুখনলটি দাঁতের মাঝে রেখে ঠোঁট দিয়ে শক্ত করে চেপে ধরুন।</li><li>ধীরে ও গভীরভাবে শ্বাস টানা শুরু করুন, এবং একই সঙ্গে একবার ক্যানিস্টার চাপুন।</li><li>ফুসফুস ভরে না যাওয়া পর্যন্ত শ্বাস টানুন, তারপর প্রায় ১০ সেকেন্ড বা যতক্ষণ আরাম লাগে শ্বাস ধরে রাখুন।</li><li>দ্বিতীয় পাফ দেওয়া থাকলে ৩০–৬০ সেকেন্ড অপেক্ষা করে আবার একই নিয়মে নিন।</li></ol>'
                .'<h2>সাধারণ ভুল</h2><ul><li>শ্বাস টানার আগে বা পরে চাপ দেওয়া — একই সময়ে দিতে হবে</li><li>খুব দ্রুত শ্বাস টানা</li><li>পরে শ্বাস ধরে না রাখা</li><li>খালি ইনহেলার ব্যবহার — কাউন্টার বা মেয়াদের তারিখ দেখে নিন</li></ul>'
                .'<h2>কিছু পরামর্শ</h2><ul><li><strong>স্পেসার</strong> (ইনহেলারের সঙ্গে লাগানো প্লাস্টিকের চেম্বার) ব্যবহার করলে স্প্রে ইনহেলার নেওয়া অনেক সহজ হয়, বিশেষ করে শিশু ও বয়স্কদের জন্য।</li><li>স্টেরয়েড (প্রিভেন্টার) ইনহেলার নেওয়ার পর পানি দিয়ে কুলি করে ফেলে দিন; এতে গলাব্যথা বা মুখে ছত্রাক সংক্রমণ কম হয়।</li><li>ড্রাই-পাউডার ইনহেলারের নিয়ম আলাদা — এতে দ্রুত ও গভীর শ্বাস টানতে হয়। নিজের ইনহেলারটি কীভাবে নিতে হয় তা দেখিয়ে নিন।</li></ul>'
                .'<p>প্রতিবার চেম্বারে আসার সময় ইনহেলারটি সঙ্গে আনুন, যাতে আপনার নিয়ম ঠিক আছে কিনা দেখে নেওয়া যায়।</p>',
        ],
    ],

    'protecting-your-lungs-from-air-pollution-in-dhaka' => [
        'category' => 'lung-health',
        'title' => ['en' => 'Protecting your lungs from air pollution in Dhaka', 'bn' => 'ঢাকার বায়ুদূষণ থেকে ফুসফুসকে রক্ষা করুন'],
        'excerpt' => [
            'en' => 'Dhaka\'s air is often unhealthy, especially in the dry winter months. Practical steps to protect yourself and your family, particularly if you have asthma or COPD.',
            'bn' => 'ঢাকার বাতাস প্রায়ই অস্বাস্থ্যকর থাকে, বিশেষ করে শুষ্ক শীতের মাসগুলোতে। নিজেকে ও পরিবারকে, বিশেষ করে অ্যাজমা বা সিওপিডি থাকলে, সুরক্ষিত রাখার কার্যকর উপায়।',
        ],
        'seo_title' => ['en' => 'Air Pollution in Dhaka and Your Lungs – What to Do', 'bn' => 'ঢাকার বায়ুদূষণ ও ফুসফুস – করণীয়'],
        'seo_description' => [
            'en' => 'How Dhaka\'s air pollution affects the lungs, who is most at risk, and practical steps to protect yourself — advice from a chest specialist.',
            'bn' => 'ঢাকার বায়ুদূষণ ফুসফুসের কী ক্ষতি করে, কারা বেশি ঝুঁকিতে এবং সুরক্ষার কার্যকর উপায় — বক্ষব্যাধি বিশেষজ্ঞের পরামর্শ।',
        ],
        'body' => [
            'en' => '<p>Fine dust and smoke particles (PM2.5) in polluted air reach deep into the lungs. They can trigger asthma attacks, worsen COPD and raise the risk of chest infections. In Dhaka, air quality is usually at its worst in the dry winter months.</p>'
                .'<h2>Who is most at risk</h2><ul><li>People with asthma, COPD or other lung disease</li><li>Children, older adults and pregnant women</li><li>People with heart disease or diabetes</li><li>People who work outdoors or travel long hours in traffic</li></ul>'
                .'<h2>What you can do</h2><ul><li>Check the daily air quality index (AQI) on a phone app, and limit outdoor exercise on poor-air days.</li><li>On bad days, a well-fitting N95 or KN95 mask filters fine particles far better than a cloth or surgical mask.</li><li>Keep windows closed when the air outside is very bad, but make sure the kitchen is well ventilated while cooking.</li><li>Do not smoke, and do not allow smoking indoors. Avoid burning rubbish or leaves.</li><li>If you have asthma or COPD, keep taking your preventer medicines and carry your reliever inhaler.</li></ul>'
                .'<p><strong>See a doctor</strong> if you notice more coughing, wheezing or breathlessness than usual, or need your reliever inhaler more often.</p>',
            'bn' => '<p>দূষিত বাতাসের সূক্ষ্ম ধূলিকণা ও ধোঁয়ার কণা (পিএম২.৫) ফুসফুসের গভীরে পৌঁছে যায়। এগুলো অ্যাজমার টান বাড়াতে পারে, সিওপিডির অবনতি ঘটাতে পারে এবং বুকে সংক্রমণের ঝুঁকি বাড়ায়। ঢাকায় সাধারণত শুষ্ক শীতের মাসগুলোতে বাতাসের মান সবচেয়ে খারাপ থাকে।</p>'
                .'<h2>কারা বেশি ঝুঁকিতে</h2><ul><li>অ্যাজমা, সিওপিডি বা অন্য ফুসফুসের রোগে আক্রান্তরা</li><li>শিশু, বয়স্ক ও গর্ভবতী নারী</li><li>হৃদ্‌রোগ বা ডায়াবেটিসে আক্রান্তরা</li><li>যারা বাইরে কাজ করেন বা দীর্ঘ সময় যানজটে চলাচল করেন</li></ul>'
                .'<h2>আপনি যা করতে পারেন</h2><ul><li>মোবাইল অ্যাপে প্রতিদিনের বায়ুমান সূচক (একিউআই) দেখুন, এবং খারাপ দিনে বাইরে ব্যায়াম কমান।</li><li>খারাপ দিনে ভালোভাবে মুখে বসে এমন এন৯৫ বা কেএন৯৫ মাস্ক সূক্ষ্ম কণা আটকাতে কাপড় বা সার্জিক্যাল মাস্কের চেয়ে অনেক বেশি কার্যকর।</li><li>বাইরের বাতাস খুব খারাপ হলে জানালা বন্ধ রাখুন, তবে রান্নার সময় রান্নাঘরে বাতাস চলাচল নিশ্চিত করুন।</li><li>ধূমপান করবেন না, ঘরের ভেতরে কাউকে ধূমপান করতে দেবেন না। ময়লা বা পাতা পোড়ানো এড়িয়ে চলুন।</li><li>অ্যাজমা বা সিওপিডি থাকলে প্রতিরোধক ওষুধ নিয়মিত চালিয়ে যান এবং রিলিভার ইনহেলার সঙ্গে রাখুন।</li></ul>'
                .'<p><strong>চিকিৎসকের পরামর্শ নিন</strong> যদি স্বাভাবিকের চেয়ে বেশি কাশি, শ্বাসে শব্দ বা শ্বাসকষ্ট হয়, অথবা রিলিভার ইনহেলার বেশি বেশি লাগে।</p>',
        ],
    ],

    'copd-is-not-only-a-smokers-disease' => [
        'category' => 'copd',
        'title' => ['en' => 'COPD is not only a smoker\'s disease', 'bn' => 'সিওপিডি শুধু ধূমপায়ীদের রোগ নয়'],
        'excerpt' => [
            'en' => 'Years of breathing smoke from cooking fires can damage the lungs as much as cigarettes. Why women in rural Bangladesh are at risk, and the early signs to watch for.',
            'bn' => 'বছরের পর বছর রান্নার চুলার ধোঁয়া ফুসফুসের সিগারেটের মতোই ক্ষতি করতে পারে। কেন গ্রামের নারীরা ঝুঁকিতে, এবং কোন প্রাথমিক লক্ষণে সতর্ক হবেন।',
        ],
        'seo_title' => ['en' => 'COPD Without Smoking: Cooking Smoke and Your Lungs', 'bn' => 'ধূমপান ছাড়াও সিওপিডি: রান্নার ধোঁয়া ও ফুসফুস'],
        'seo_description' => [
            'en' => 'COPD can be caused by cooking-fire smoke, dust and air pollution, not only cigarettes. Early signs, diagnosis with spirometry, and prevention.',
            'bn' => 'শুধু সিগারেট নয়, রান্নার ধোঁয়া, ধুলা ও বায়ুদূষণেও সিওপিডি হতে পারে। প্রাথমিক লক্ষণ, স্পাইরোমেট্রিতে নির্ণয় ও প্রতিরোধ।',
        ],
        'body' => [
            'en' => '<p>Chronic obstructive pulmonary disease (COPD) is often thought of as a smoker\'s disease. Smoking is the biggest cause, but in Bangladesh many people — especially women — develop COPD after years of cooking over open fires that burn wood, straw, jute sticks or dung in poorly ventilated kitchens.</p>'
                .'<h2>Other causes</h2><ul><li>Second-hand smoke at home</li><li>Dust and fumes at work (factories, construction, brick kilns)</li><li>Long-term outdoor air pollution</li><li>Past lung damage, for example after tuberculosis</li></ul>'
                .'<h2>Early signs</h2><ul><li>Getting breathless on stairs or while walking faster</li><li>A cough with phlegm most mornings</li><li>Frequent chest infections, especially in winter</li></ul>'
                .'<p>These signs are often dismissed as "just age" or "a smoker\'s cough". A simple breathing test, <strong>spirometry</strong>, confirms COPD and shows how severe it is.</p>'
                .'<h2>Prevention and care</h2><ul><li>Stop smoking, at any age — it slows the damage.</li><li>Improve kitchen ventilation; use a chimney or a cleaner stove or fuel where possible.</li><li>Get vaccinated against influenza and pneumonia, as advised.</li><li>Use inhalers as prescribed and keep active.</li></ul>',
            'bn' => '<p>ক্রনিক অবস্ট্রাকটিভ পালমোনারি ডিজিজ (সিওপিডি)-কে সাধারণত ধূমপায়ীদের রোগ মনে করা হয়। ধূমপান সবচেয়ে বড় কারণ ঠিকই, কিন্তু বাংলাদেশে অনেকে — বিশেষ করে নারীরা — বছরের পর বছর বাতাস চলাচল কম এমন রান্নাঘরে লাকড়ি, খড়, পাটকাঠি বা গোবর জ্বালিয়ে রান্না করার ফলে সিওপিডিতে আক্রান্ত হন।</p>'
                .'<h2>অন্যান্য কারণ</h2><ul><li>বাসায় অন্যের ধূমপানের ধোঁয়া</li><li>কর্মস্থলের ধুলা ও ধোঁয়া (কারখানা, নির্মাণকাজ, ইটভাটা)</li><li>দীর্ঘদিনের বায়ুদূষণ</li><li>আগের ফুসফুসের ক্ষতি, যেমন যক্ষ্মার পরে</li></ul>'
                .'<h2>প্রাথমিক লক্ষণ</h2><ul><li>সিঁড়ি ভাঙতে বা একটু জোরে হাঁটলে হাঁপিয়ে যাওয়া</li><li>প্রায় প্রতিদিন সকালে কফসহ কাশি</li><li>বারবার বুকে সংক্রমণ, বিশেষ করে শীতকালে</li></ul>'
                .'<p>এই লক্ষণগুলোকে অনেকেই "বয়সের কারণে" বা "ধূমপানের কাশি" বলে এড়িয়ে যান। <strong>স্পাইরোমেট্রি</strong> নামের সহজ শ্বাসের পরীক্ষায় সিওপিডি নিশ্চিত হওয়া যায় এবং এর তীব্রতাও বোঝা যায়।</p>'
                .'<h2>প্রতিরোধ ও পরিচর্যা</h2><ul><li>যেকোনো বয়সে ধূমপান ছাড়ুন — এতে ক্ষতির গতি কমে।</li><li>রান্নাঘরে বাতাস চলাচল বাড়ান; সম্ভব হলে চিমনি বা উন্নত চুলা ও জ্বালানি ব্যবহার করুন।</li><li>পরামর্শ অনুযায়ী ইনফ্লুয়েঞ্জা ও নিউমোনিয়ার টিকা নিন।</li><li>নির্দেশমতো ইনহেলার ব্যবহার করুন এবং সক্রিয় থাকুন।</li></ul>',
        ],
    ],

    'tuberculosis-myths-and-facts' => [
        'category' => 'tuberculosis',
        'title' => ['en' => 'Tuberculosis: five common myths and the facts', 'bn' => 'যক্ষ্মা: পাঁচটি প্রচলিত ভুল ধারণা ও সত্য'],
        'excerpt' => [
            'en' => 'TB is common in Bangladesh, and so are misunderstandings about it. The facts that help patients get tested early and finish treatment.',
            'bn' => 'বাংলাদেশে যক্ষ্মা যেমন প্রচলিত, তেমনি এ নিয়ে ভুল ধারণাও অনেক। যে সত্যগুলো জানলে রোগী দ্রুত পরীক্ষা করান এবং চিকিৎসা শেষ করেন।',
        ],
        'seo_title' => ['en' => 'Tuberculosis (TB) Myths and Facts', 'bn' => 'যক্ষ্মা (টিবি): ভুল ধারণা ও সত্য'],
        'seo_description' => [
            'en' => 'Five common myths about tuberculosis in Bangladesh — and the facts about testing, free treatment and why the full course matters.',
            'bn' => 'বাংলাদেশে যক্ষ্মা নিয়ে পাঁচটি প্রচলিত ভুল ধারণা — এবং পরীক্ষা, বিনামূল্যে চিকিৎসা ও পূর্ণ কোর্সের গুরুত্ব সম্পর্কে সত্য।',
        ],
        'body' => [
            'en' => '<h2>Myth 1: "TB runs in families."</h2><p><strong>Fact:</strong> TB is an infection, not an inherited disease. It spreads through the air when someone with active lung TB coughs. Family members get it because they share the same air, which is why close contacts should be checked.</p>'
                .'<h2>Myth 2: "TB cannot be cured."</h2><p><strong>Fact:</strong> TB is curable. A standard course of medicines, taken daily for at least six months, cures most patients.</p>'
                .'<h2>Myth 3: "I can stop the medicines once I feel better."</h2><p><strong>Fact:</strong> Most people feel better within a few weeks, but the bacteria are still alive. Stopping early can bring TB back in a drug-resistant form that is much harder to treat. Always finish the full course.</p>'
                .'<h2>Myth 4: "TB only affects the lungs."</h2><p><strong>Fact:</strong> TB most often affects the lungs, but it can also affect the lining of the lungs (pleura), lymph nodes, spine, abdomen and other organs.</p>'
                .'<h2>Myth 5: "TB treatment is expensive."</h2><p><strong>Fact:</strong> In Bangladesh, TB tests and medicines are provided free of charge through the National Tuberculosis Control Programme.</p>'
                .'<p><strong>Get tested</strong> if you have a cough for more than two weeks, especially with fever, night sweats, weight loss or blood in the phlegm.</p>',
            'bn' => '<h2>ভুল ধারণা ১: "যক্ষ্মা বংশগত রোগ।"</h2><p><strong>সত্য:</strong> যক্ষ্মা একটি সংক্রমণ, বংশগত রোগ নয়। সক্রিয় ফুসফুসের যক্ষ্মায় আক্রান্ত ব্যক্তির কাশির মাধ্যমে এটি বাতাসে ছড়ায়। পরিবারের সদস্যরা একই বাতাসে থাকেন বলেই আক্রান্ত হন — তাই ঘনিষ্ঠজনদের পরীক্ষা করানো জরুরি।</p>'
                .'<h2>ভুল ধারণা ২: "যক্ষ্মা ভালো হয় না।"</h2><p><strong>সত্য:</strong> যক্ষ্মা সম্পূর্ণ ভালো হয়। অন্তত ছয় মাস প্রতিদিন নির্ধারিত ওষুধ খেলে বেশিরভাগ রোগী সুস্থ হয়ে যান।</p>'
                .'<h2>ভুল ধারণা ৩: "ভালো লাগলে ওষুধ বন্ধ করা যায়।"</h2><p><strong>সত্য:</strong> বেশিরভাগ রোগী কয়েক সপ্তাহের মধ্যেই ভালো বোধ করেন, কিন্তু জীবাণু তখনও বেঁচে থাকে। আগে ওষুধ বন্ধ করলে যক্ষ্মা ওষুধ প্রতিরোধী হয়ে ফিরে আসতে পারে, যার চিকিৎসা অনেক কঠিন। সবসময় পূর্ণ কোর্স শেষ করুন।</p>'
                .'<h2>ভুল ধারণা ৪: "যক্ষ্মা শুধু ফুসফুসে হয়।"</h2><p><strong>সত্য:</strong> যক্ষ্মা সবচেয়ে বেশি ফুসফুসে হয়, তবে ফুসফুসের আবরণ (প্লুরা), লসিকাগ্রন্থি, মেরুদণ্ড, পেটসহ শরীরের অন্যান্য অঙ্গেও হতে পারে।</p>'
                .'<h2>ভুল ধারণা ৫: "যক্ষ্মার চিকিৎসা ব্যয়বহুল।"</h2><p><strong>সত্য:</strong> বাংলাদেশে জাতীয় যক্ষ্মা নিয়ন্ত্রণ কর্মসূচির আওতায় যক্ষ্মার পরীক্ষা ও ওষুধ বিনামূল্যে দেওয়া হয়।</p>'
                .'<p><strong>পরীক্ষা করান</strong> যদি দুই সপ্তাহের বেশি কাশি থাকে, বিশেষ করে জ্বর, রাতে ঘাম, ওজন কমা বা কফে রক্তের সঙ্গে।</p>',
        ],
    ],

    'asthma-attack-what-to-do' => [
        'category' => 'asthma',
        'title' => ['en' => 'Asthma attack: what to do until help arrives', 'bn' => 'অ্যাজমার টান উঠলে কী করবেন'],
        'excerpt' => [
            'en' => 'Knowing the warning signs and the first steps of an asthma attack can save a life. Keep this guide where your family can find it.',
            'bn' => 'অ্যাজমার টানের লক্ষণ ও শুরুতেই কী করতে হবে জানা থাকলে জীবন বাঁচানো যায়। পরিবারের সবাই যেন জানেন, এমন জায়গায় এই পরামর্শগুলো রাখুন।',
        ],
        'seo_title' => ['en' => 'Asthma Attack: Warning Signs and What to Do', 'bn' => 'অ্যাজমার টান: লক্ষণ ও করণীয়'],
        'seo_description' => [
            'en' => 'Warning signs of an asthma attack, first steps at home, when to go to hospital and what to do afterwards. Advice from a chest specialist in Dhaka.',
            'bn' => 'অ্যাজমার টানের লক্ষণ, বাড়িতে প্রথম করণীয়, কখন হাসপাতালে যাবেন এবং পরে কী করবেন — ঢাকার বক্ষব্যাধি বিশেষজ্ঞের পরামর্শ।',
        ],
        'body' => [
            'en' => '<p>An asthma attack happens when the airways tighten and swell, making it hard to breathe. Most attacks build up over hours or days, so acting early on the warning signs matters.</p>'
                .'<h2>Warning signs</h2><ul><li>Coughing, wheezing or chest tightness that is getting worse</li><li>Needing the reliever inhaler (usually blue) more often than usual</li><li>Being too breathless to speak in full sentences, eat or sleep</li></ul>'
                .'<h2>What to do</h2><ol><li>Sit upright and try to stay calm. Loosen tight clothing. Do not lie down.</li><li>Take your reliever inhaler the way your doctor told you to use it during an attack, with a spacer if you have one.</li><li>If you do not feel better within a few minutes, or you are getting worse, get emergency help or go to the nearest hospital straight away.</li><li>Keep using the reliever as advised while you wait for help.</li></ol>'
                .'<h2>Go to hospital immediately if</h2><ul><li>The lips or fingertips turn blue or grey</li><li>The person becomes drowsy, confused or exhausted</li><li>The reliever inhaler is not helping</li></ul>'
                .'<h2>After an attack</h2><p>Book a review at the chamber within a few days, even if you feel better. An attack is a sign that the treatment or the inhaler technique needs checking. Ask for a written asthma action plan, so everyone at home knows what to do next time.</p>',
            'bn' => '<p>অ্যাজমার টান ওঠে যখন শ্বাসনালি সংকুচিত হয়ে ফুলে যায় এবং শ্বাস নিতে কষ্ট হয়। বেশিরভাগ টান কয়েক ঘণ্টা বা কয়েক দিন ধরে ধীরে ধীরে বাড়ে, তাই শুরুর লক্ষণ দেখেই ব্যবস্থা নেওয়া জরুরি।</p>'
                .'<h2>সতর্কতার লক্ষণ</h2><ul><li>কাশি, বুকে শোঁ শোঁ শব্দ বা বুক চেপে ধরা ভাব ক্রমশ বাড়ছে</li><li>রিলিভার ইনহেলার (সাধারণত নীল রঙের) স্বাভাবিকের চেয়ে বেশি বার লাগছে</li><li>শ্বাসকষ্টের কারণে পুরো বাক্য বলতে, খেতে বা ঘুমাতে পারছেন না</li></ul>'
                .'<h2>যা করবেন</h2><ol><li>সোজা হয়ে বসুন এবং শান্ত থাকার চেষ্টা করুন। আঁটসাঁট পোশাক ঢিলা করুন। শুয়ে পড়বেন না।</li><li>টান উঠলে চিকিৎসক যেভাবে বলেছেন সেভাবে রিলিভার ইনহেলার নিন; স্পেসার থাকলে সেটি ব্যবহার করুন।</li><li>কয়েক মিনিটের মধ্যে ভালো বোধ না করলে বা অবস্থা খারাপ হতে থাকলে দেরি না করে জরুরি সাহায্য নিন বা নিকটস্থ হাসপাতালে যান।</li><li>সাহায্যের অপেক্ষায় থাকার সময় পরামর্শ অনুযায়ী রিলিভার নিতে থাকুন।</li></ol>'
                .'<h2>এখনই হাসপাতালে যান যদি</h2><ul><li>ঠোঁট বা আঙুলের ডগা নীল বা ধূসর হয়ে যায়</li><li>রোগী ঝিমিয়ে পড়েন, এলোমেলো কথা বলেন বা একেবারে নিস্তেজ হয়ে পড়েন</li><li>রিলিভার ইনহেলারে কোনো উপকার হচ্ছে না</li></ul>'
                .'<h2>টান কমে যাওয়ার পর</h2><p>ভালো বোধ করলেও কয়েক দিনের মধ্যে চেম্বারে দেখিয়ে নিন। টান ওঠা মানে চিকিৎসা বা ইনহেলার নেওয়ার নিয়ম আবার দেখা দরকার। একটি লিখিত অ্যাজমা অ্যাকশন প্ল্যান চেয়ে নিন, যাতে পরের বার বাড়ির সবাই জানেন কী করতে হবে।</p>',
        ],
    ],

    'pneumonia-warning-signs' => [
        'category' => 'lung-health',
        'title' => ['en' => 'Pneumonia: warning signs you should not ignore', 'bn' => 'নিউমোনিয়া: যে লক্ষণগুলো অবহেলা করবেন না'],
        'excerpt' => [
            'en' => 'Pneumonia is a lung infection that can become serious quickly, especially in young children and older adults. Know the signs that need a doctor the same day.',
            'bn' => 'নিউমোনিয়া ফুসফুসের একটি সংক্রমণ, যা দ্রুত গুরুতর হতে পারে, বিশেষ করে শিশু ও বয়স্কদের ক্ষেত্রে। কোন লক্ষণে সেদিনই চিকিৎসকের কাছে যেতে হবে, জেনে রাখুন।',
        ],
        'seo_title' => ['en' => 'Pneumonia Symptoms and Warning Signs', 'bn' => 'নিউমোনিয়ার লক্ষণ ও সতর্কতা'],
        'seo_description' => [
            'en' => 'Common symptoms of pneumonia, the warning signs that need a doctor the same day, and how to lower the risk. From a chest specialist in Dhaka.',
            'bn' => 'নিউমোনিয়ার সাধারণ লক্ষণ, কোন লক্ষণে সেদিনই চিকিৎসকের কাছে যাবেন এবং ঝুঁকি কমানোর উপায় — ঢাকার বক্ষব্যাধি বিশেষজ্ঞের পরামর্শ।',
        ],
        'body' => [
            'en' => '<p>Pneumonia is an infection that inflames the air sacs in one or both lungs, which may fill with fluid. It can be caused by bacteria, viruses or fungi, and is a common reason for hospital admission in Bangladesh, especially among young children and older adults.</p>'
                .'<h2>Common symptoms</h2><ul><li>Cough, often with yellow, green or rust-coloured phlegm</li><li>Fever, sweating and shivering</li><li>Fast or difficult breathing</li><li>Chest pain that is worse when breathing in or coughing</li><li>Tiredness and loss of appetite</li></ul>'
                .'<p>In older adults, sudden confusion or a fall may be the main sign, sometimes without any fever.</p>'
                .'<h2>See a doctor the same day if</h2><ul><li>Breathing is fast or difficult, or the lower chest pulls in with each breath</li><li>A child cannot drink or breastfeed, is very sleepy, or has a fit</li><li>The lips or fingertips look bluish</li><li>A fever lasts more than three days, or a cough with fever is getting worse instead of better</li><li>The person is over 65, or has diabetes, heart, kidney or lung disease</li></ul>'
                .'<h2>Lowering the risk</h2><ul><li>Keep children\'s vaccinations up to date. Ask your doctor about pneumonia and flu vaccines if you are over 65 or have a long-term illness.</li><li>Wash hands often, and cover coughs and sneezes.</li><li>Avoid smoking and indoor smoke from cooking fires.</li><li>Take antibiotics only when prescribed, and finish the course exactly as advised.</li></ul>',
            'bn' => '<p>নিউমোনিয়া হলো ফুসফুসের বায়ুথলির সংক্রমণ, যাতে এক বা দুই ফুসফুসে প্রদাহ হয় এবং বায়ুথলিতে তরল জমতে পারে। ব্যাকটেরিয়া, ভাইরাস বা ছত্রাক থেকে এটি হতে পারে। বাংলাদেশে, বিশেষ করে শিশু ও বয়স্কদের হাসপাতালে ভর্তির একটি সাধারণ কারণ নিউমোনিয়া।</p>'
                .'<h2>সাধারণ লক্ষণ</h2><ul><li>কাশি, প্রায়ই হলুদ, সবুজ বা মরচে রঙের কফসহ</li><li>জ্বর, ঘাম ও কাঁপুনি</li><li>দ্রুত শ্বাস বা শ্বাস নিতে কষ্ট</li><li>বুকে ব্যথা, যা শ্বাস নিলে বা কাশলে বাড়ে</li><li>দুর্বলতা ও খাওয়ায় অরুচি</li></ul>'
                .'<p>বয়স্কদের ক্ষেত্রে হঠাৎ এলোমেলো আচরণ বা পড়ে যাওয়াই মূল লক্ষণ হতে পারে, কখনো জ্বর ছাড়াই।</p>'
                .'<h2>সেদিনই চিকিৎসকের কাছে যান যদি</h2><ul><li>শ্বাস দ্রুত হয় বা কষ্ট হয়, অথবা প্রতিবার শ্বাসে বুকের নিচের অংশ ভেতরে দেবে যায়</li><li>শিশু পানি বা বুকের দুধ খেতে পারছে না, খুব ঝিমিয়ে আছে বা খিঁচুনি হয়েছে</li><li>ঠোঁট বা আঙুলের ডগা নীলচে দেখায়</li><li>তিন দিনের বেশি জ্বর থাকে, অথবা জ্বরসহ কাশি কমার বদলে বাড়ছে</li><li>রোগীর বয়স ৬৫-এর বেশি, অথবা ডায়াবেটিস, হৃদ্‌রোগ, কিডনি বা ফুসফুসের রোগ আছে</li></ul>'
                .'<h2>ঝুঁকি কমানোর উপায়</h2><ul><li>শিশুর টিকা সময়মতো দিন। বয়স ৬৫-এর বেশি হলে বা দীর্ঘমেয়াদি রোগ থাকলে নিউমোনিয়া ও ফ্লু টিকার বিষয়ে চিকিৎসকের পরামর্শ নিন।</li><li>বারবার হাত ধুয়ে নিন এবং হাঁচি-কাশির সময় মুখ ঢাকুন।</li><li>ধূমপান ও রান্নার চুলার ধোঁয়া এড়িয়ে চলুন।</li><li>চিকিৎসকের পরামর্শ ছাড়া অ্যান্টিবায়োটিক খাবেন না, আর দেওয়া হলে পুরো কোর্স নিয়ম মেনে শেষ করুন।</li></ul>',
        ],
    ],

];
