<?php

// Interface text for the public site. Content (names, services, bio, …)
// comes from the database and is edited in the admin panel.

return [
    'skip' => 'Skip to content',
    'home' => 'Home',
    'menu' => 'Menu',
    'main_nav' => 'Main navigation',
    'quick_actions' => 'Quick actions',

    'nav' => [
        'about' => 'About',
        'services' => 'Services',
        'chamber' => 'Chamber',
        'videos' => 'Videos',
        'reviews' => 'Reviews',
        'articles' => 'Health tips',
        'gallery' => 'Gallery',
        'faq' => 'FAQ',
    ],

    'cta' => [
        'book' => 'Book appointment',
        'call' => 'Call now',
        'call_serial' => 'Call for a serial',
        'directions' => 'Get directions',
        'learn_more' => 'Learn more',
        'all_services' => 'All services',
        'view_qualifications' => 'View qualifications',
        'read_more' => 'Read more',
        'all_articles' => 'All articles',
        'google_reviews' => 'Read reviews on Google',
        'back_home' => 'Back to the homepage',
    ],

    'top' => ['appointment' => 'Appointment:'],

    'status' => [
        'open' => 'Chamber open now · until :time',
        'opens_today' => 'Opens today at :time',
        'opens_tomorrow' => 'Closed now · opens tomorrow at :time',
        'opens_on' => 'Closed now · opens :day at :time',
        'closed' => 'Chamber hours',
    ],

    'days' => [
        'short' => [0 => 'Sun', 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat'],
        'long' => [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'],
    ],

    'hero' => [
        'years' => 'Years of experience',
        // The vertical label on the night block behind the hero portrait.
        'rail' => 'Respiratory medicine · Dhaka',
        'lung_title' => 'Breathe easier',
        'lung_text' => 'Specialist care for asthma, COPD & lung disease',
    ],

    'creds' => [
        'eyebrow' => 'Qualifications',
        'title' => 'Trained at home. Recognised worldwide.',
    ],

    'visit' => [
        'eyebrow' => 'Your visit',
        'title' => 'What to expect at the chamber',
        'lead' => 'Four simple steps, from booking a serial to going home with a clear plan.',
        'gallery' => 'View the gallery',
        'ticket' => 'Serial',
        'confirmed' => 'Confirmed by phone',
        'steps' => [
            [
                'kicker' => 'Before you come',
                'title' => 'Book a serial',
                'text' => 'Request online or call the chamber; the team confirms your serial by phone.',
            ],
            [
                'kicker' => 'At the chamber',
                'title' => 'Your story, heard in full',
                'text' => 'Your symptoms and history, heard without hurry. Bring old prescriptions, X-rays and reports.',
            ],
            [
                'kicker' => 'Examination',
                'title' => 'A careful chest examination',
                'text' => 'Your chest and breathing are checked; tests are asked for only when needed.',
            ],
            [
                'kicker' => 'Before you leave',
                'title' => 'A clear plan to go home with',
                'text' => 'Medicines, inhaler use and your next visit, explained in plain words.',
            ],
        ],
    ],

    'services' => [
        'eyebrow' => 'Services',
        'title' => 'Conditions treated & consultation',
        'lead' => 'Focused care for the lungs and airways, together with general internal medicine.',
        // Under the lungs at the centre of the services plate.
        'plate_caption' => ':count conditions · one specialist',
        'symptoms' => 'Common symptoms',
        'cta_title' => 'Need a consultation?',
        'cta_text' => 'Request a serial online or call the chamber.',
        'other' => 'Other conditions',
        'body_pending' => 'Detailed information about this condition will be added soon. For advice about your own situation, please visit the chamber.',
        'overview' => 'Overview',
        'signs_cta' => 'If these sound familiar, book a visit. Early care makes treatment easier.',
        'care_eyebrow' => 'Diagnosis & treatment',
        'care_title' => 'Your care, step by step',
        'on_page' => 'On this page',
    ],

    'symptom_index' => [
        'eyebrow' => 'Start with a symptom',
        'title' => 'What are you',
        'title_em' => 'feeling?',
        'lead' => 'Find the symptom that troubles you most to see the conditions it is often linked to. The cause is confirmed at the visit, with an examination and tests where needed.',
        'urgent_title' => 'Needs care now',
        'urgent_text' => 'Severe breathlessness, chest pain that does not ease, or coughing up a lot of blood: go to the nearest hospital emergency department now. Do not wait for a serial.',
        'list_label' => 'Common symptoms and the conditions they are often linked to',
        'items' => [
            'cough' => 'A cough that will not go away',
            'breath' => 'Shortness of breath',
            'wheeze' => 'Wheezing or a tight chest',
            'fever' => 'Fever with a cough',
            'chest_pain' => 'Chest pain when you breathe in',
            'blood' => 'Coughing up blood',
            'sweats' => 'Night sweats or weight loss',
            'triggers' => 'Sneezing, or a cough set off by dust or smoke',
        ],
    ],

    // Inner-page banners (resources/views/site/partials/page-hero/): labels on the pictures.
    'page_hero' => [
        'xray' => 'Chest X-ray · PA view',
        'air' => 'Air in · oxygen to every alveolus',
        'breathe' => 'Breathe',
        'breath' => ['in' => 'in', 'hold' => 'hold', 'out' => 'out'],
        'legend' => ['in' => 'Inhale 4s', 'hold' => 'Hold 1s', 'out' => 'Exhale 5s'],
    ],

    'about' => [
        'eyebrow' => 'About',
        'title' => 'A career devoted to chest medicine',
        'education' => 'Medical education',
        'fellowships' => 'International fellowships',
        'today' => 'Today',
        'career' => 'Career',
        'seeing_patients' => 'Seeing patients :hours.',
        'registration' => 'BMDC registration no. :number',
        'years' => 'years of experience',
        'expertise' => 'Areas of expertise',
        'seal' => 'Respiratory medicine • Chest specialist • ',
    ],

    'chamber' => [
        'eyebrow' => 'Chamber',
        'title' => 'Visit the chamber',
        'serial' => 'Serial',
        'map_title' => 'Map: :place',
        'hours' => 'Chamber hours',
        'closed' => 'Closed',
        'map_caption' => 'Location',
    ],

    'videos' => [
        'eyebrow' => 'Videos',
        'title' => 'Health talks & interviews',
        'lead' => 'Selected talks from YouTube and Facebook. Each video loads only when you press play, so the page stays fast on mobile data.',
        'play' => 'Play video: :title',
        'empty' => 'Videos will be added soon.',
    ],

    'reviews' => [
        'eyebrow' => 'Patient stories',
        'title' => 'What patients say',
        'lead' => 'Words from patients and their families, shared with their permission.',
        'rated' => '{1} from 1 rated review|[2,*] from :count rated reviews',
        'all' => 'All reviews',
        'carousel' => 'Patient reviews',
        'slide' => ':current of :total',
        'prev' => 'Previous review',
        'next' => 'Next review',
        'write' => 'Write a Google review',
        'feedback_whatsapp' => 'Send feedback on WhatsApp',
        // Shown on the homepage, each tagged "Sample review", only until the first real review is published.
        'sample' => 'Sample review',
        'ask' => 'Have you visited the chamber? Tell us about your visit.',
        'samples' => [
            ['display_name' => 'A. Rahman', 'body' => 'The professor listened to every detail of my cough and explained the tests in plain words. I left knowing exactly what to do.'],
            ['display_name' => 'S. Akter', 'body' => 'He showed my mother how to use her inhaler properly and wrote the plan down for us. Calm, patient and thorough.'],
            ['display_name' => 'M. Hasan', 'body' => 'Getting a serial was easy and the chamber staff were helpful. The doctor took his time and never rushed us.'],
            ['display_name' => 'N. Islam', 'body' => 'Clear advice, no unnecessary tests and a follow-up plan we could actually understand.'],
            ['display_name' => 'R. Chowdhury', 'body' => 'I came in worried about my breathing. He was honest and kind, and explained what each medicine was for.'],
        ],
        'stars' => ':count out of 5',
        'empty' => 'Patient reviews will appear here soon.',
        'source' => ['google' => 'Google review', 'facebook' => 'Facebook', 'in_person' => 'Patient feedback', 'other' => 'Patient feedback'],
    ],

    'articles' => [
        'eyebrow' => 'Health tips',
        'title' => 'Health articles',
        'lead' => 'Clear, practical information about lung and chest health, written or reviewed by the doctor.',
        'reviewed' => 'Medically reviewed by :name on :date',
        'published' => 'Published :date',
        'empty' => 'Articles are coming soon.',
        'preview_banner' => 'Preview — this article is not public yet.',
    ],

    'gallery' => [
        'eyebrow' => 'Gallery',
        'title' => 'Photo gallery',
        'lead' => 'Fellowships, awards, conferences and moments from more than four decades in chest medicine.',
        'count' => ':n photos',
        'more' => 'More photos',
        'open' => 'Open photo: :caption',
        'photo' => 'Photo :n',
        'close' => 'Close',
        'prev' => 'Previous photo',
        'next' => 'Next photo',
        'counter' => ':n of :total',
    ],

    'review_summary' => ':average out of 5 from :count rated reviews',

    'honours' => [
        'eyebrow' => 'Honours & recognition',
        'title' => 'Honoured at home, recognised abroad',
        'lead' => 'Fellowships of the Royal College of Physicians of Edinburgh and the American College of Chest Physicians, and awards in Bangladesh for service to medicine.',
        'all_photos' => 'See all photos',
        'enlarge' => 'Enlarge this photo',
    ],

    'call' => [
        'title' => 'Call for serial & appointment',
        'mobile' => 'Mobile',
        'landline' => 'Telephone',
    ],

    'appointment' => [
        'eyebrow' => 'Appointment',
        'title' => 'Request a serial',
        'lead' => 'Send your details and our team will call you to confirm your serial number.',
        'form_title' => 'Your details',
        'steps' => [
            ['title' => 'Send the request', 'text' => 'Fill in the short form with the patient’s name, phone number and preferred day.'],
            ['title' => 'We call you back', 'text' => 'The chamber team calls to confirm your serial number and time.'],
            ['title' => 'Visit the chamber', 'text' => 'Bring previous prescriptions, test reports and the medicines or inhalers you use.'],
        ],
        'note' => 'This is a request, not a confirmed appointment.',
        'success_title' => 'Request received',
        'success_text' => 'Your reference is :reference. Our team will call you on :phone to confirm your serial number.',
        'send_another' => 'Send another request',
    ],

    'status_labels' => ['pending' => 'Waiting for confirmation', 'confirmed' => 'Confirmed', 'completed' => 'Seen', 'cancelled' => 'Cancelled', 'no_show' => 'Missed'],

    'serial_status' => [
        'title' => 'Check your serial',
        'lead' => 'Enter the reference number from your request and the mobile number you used.',
        'reference' => 'Reference number',
        'submit' => 'Check status',
        'not_found' => 'No request was found for this reference and mobile number. Please check both, or call the chamber.',
        'err_reference' => 'Enter the reference number, for example SR-261205-AB12.',
        'status' => 'Status',
        'serial' => 'Serial number',
        'date' => 'Date',
        'time' => 'Time',
        'chamber' => 'Chamber',
        'from_time' => 'from :time',
        'pending' => 'Request received — our team will call you to confirm your serial.',
        'confirmed' => 'Confirmed — your serial number is :serial.',
        'completed' => 'Visit completed. Thank you.',
        'closed' => 'This request is closed. Please call the chamber for a new serial.',
        'save_reference' => 'Keep this reference. You can check your serial status any time on the "Check your serial" page.',
        'check_link' => 'Check your serial',
        'another' => 'Check another serial',
    ],

    'serial_manage' => [
        'title' => 'Your serial',
        'lead' => 'Details of your serial at the chamber.',
        'confirmed' => 'Your serial number is :serial.',
        'cant_come' => 'Can’t come? Please cancel, so another patient can have your serial.',
        'confirm' => 'I cannot come on :date. Cancel my serial.',
        'err_confirm' => 'Tick the box to confirm that you want to cancel.',
        'cancel' => 'Cancel my serial',
        'cancelled_now' => 'Your serial has been cancelled. Thank you for letting us know.',
        'cancelled' => 'This serial has been cancelled.',
        'inactive' => 'This link is no longer active.',
        'book_again' => 'To get a new serial, send a request or call :phone.',
        'change' => 'To change the day instead, call :phone.',
    ],

    'form' => [
        'name' => 'Full name',
        'phone' => 'Mobile number',
        'age' => 'Age',
        'gender' => 'Gender',
        'select' => 'Select',
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
        'date' => 'Preferred date',
        'chamber' => 'Chamber',
        'type' => 'Visit type',
        'new' => 'New patient',
        'follow_up' => 'Follow-up',
        'problem' => 'Main problem',
        'problem_placeholder' => 'e.g. cough for 3 weeks, breathlessness at night',
        'submit' => 'Send request',
        'website' => 'Leave this field empty',
        'err_name' => 'Please enter the patient’s name.',
        'err_phone' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        'err_date' => 'Please choose a date.',
        'err_past' => 'Please choose today or a later date.',
        'err_far' => 'Please choose a date within the next :days days.',
        'err_closed' => 'The chamber is closed on that day. Please pick another day.',
        'err_age' => 'Please enter a valid age.',
        'err_problem' => 'Please keep this under :max characters.',
        'err_captcha' => 'Please complete the security check.',
        'err_expired' => 'Your session expired while the page was open. Please check your details and send the request again.',
        'err_throttle' => 'Too many requests. Please call the chamber instead.',
    ],

    'faq' => [
        'eyebrow' => 'FAQ',
        'title' => 'Before your visit',
        'lead' => 'Quick answers to the questions patients ask most often.',
    ],

    'footer' => [
        'tag' => 'Specialist care for the chest, lungs and airways.',
        'desk' => 'Serial & appointment',
        'say' => 'Call for a serial,',
        'say_em' => 'or book online.',
        'book' => 'Book online',
        'or_call' => 'Or call for a serial',
        'closed' => ':days closed',
        'visit' => 'Visit',
        'call' => 'Call',
        'links' => 'Explore',
        'google' => 'Google reviews',
        'website' => 'Chamber website',
        'chamber' => 'Chamber',
        'follow' => 'Follow',
        'fb_page' => 'Facebook page',
        'fb_follow' => 'Follow',
        'credit' => 'Website by :company',
    ],

    'bar' => ['call' => 'Call', 'whatsapp' => 'WhatsApp', 'book' => 'Serial'],

    'not_found' => [
        'title' => 'Page not found',
        'text' => 'The page you are looking for has moved or no longer exists.',
    ],

    'sms' => [
        // Keep short: one SMS is 160 Latin or 70 Bangla characters (67 per part
        // when longer). Reminders must stay within 2 Bangla parts (134).
        'confirmed' => 'Serial confirmed: no. :serial, :date, from :time at :place. Ref :reference. To change, call :phone',
        'confirmed_no_time' => 'Serial confirmed: no. :serial, :date at :place. Ref :reference. To change, call :phone',
        'reminder' => 'Reminder: your serial no. :serial is tomorrow (:date) from :time. Can\'t come? Cancel: :link',
        'reminder_no_time' => 'Reminder: your serial no. :serial is tomorrow (:date). Can\'t come? Cancel: :link',
    ],
];
