<?php

namespace Database\Seeders;

use App\Enums\QualificationType;
use App\Models\ArticleCategory;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Faq;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Initial content taken from the client's Medinova flyer (Bangla) and the
 * approved Phase 1 prototype (English). Each block only runs when its table
 * is empty, so re-running never overwrites edits made in the admin panel.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->doctor();
        $this->qualifications();
        $this->positions();
        $this->services();
        $this->chamber();
        $this->faqs();
        $this->articleCategories();
    }

    private function doctor(): void
    {
        if (DoctorProfile::exists()) {
            return;
        }

        DoctorProfile::create([
            'title_prefix' => ['en' => 'Prof. Dr.', 'bn' => 'অধ্যাপক ডাঃ'],
            'name' => ['en' => 'A.K.M. Mustafa Hussain', 'bn' => 'এ.কে.এম মোস্তফা হোসেন'],
            'specialty' => ['en' => 'Chest, Asthma, Respiratory Medicine & TB Specialist', 'bn' => 'বক্ষব্যাধি, অ্যাজমা, রেসপিরেটরি মেডিসিন ও যক্ষ্মা (টিবি) বিশেষজ্ঞ'],
            'short_bio' => [
                'en' => 'Senior specialist in respiratory (chest) medicine. Former Director of the National Institute of Diseases of Chest & Hospital (NIDCH), Dhaka.',
                'bn' => 'অভিজ্ঞ বক্ষব্যাধি (রেসপিরেটরি মেডিসিন) বিশেষজ্ঞ। জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল, ঢাকার প্রাক্তন পরিচালক।',
            ],
            'bio' => [
                'en' => '<p>Prof. Dr. A.K.M. Mustafa Hussain is a senior specialist in respiratory (chest) medicine. Prof. Hussain has served as Director of the National Institute of Diseases of Chest &amp; Hospital (NIDCH) and as Head of the Department of Respiratory Medicine at Dhaka Medical College &amp; Hospital.</p><p>Alongside medical training in Bangladesh, Prof. Hussain holds fellowships from the Royal College of Physicians of Edinburgh, the American College of Chest Physicians and the World Health Organization.</p>',
                'bn' => '<p>অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন একজন অভিজ্ঞ বক্ষব্যাধি (রেসপিরেটরি মেডিসিন) বিশেষজ্ঞ। তিনি জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতালের (NIDCH) পরিচালক এবং ঢাকা মেডিকেল কলেজ ও হাসপাতালের রেসপিরেটরি মেডিসিন বিভাগের প্রধান হিসেবে দায়িত্ব পালন করেছেন।</p><p>দেশে চিকিৎসা শিক্ষার পাশাপাশি তিনি রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস এবং বিশ্ব স্বাস্থ্য সংস্থা থেকে ফেলোশিপ অর্জন করেছেন।</p>',
            ],
            'registration_number' => 'A-9188',
            // "45+ years of experience" in 2026.
            'practice_since_year' => 1981,
        ]);
    }

    private function qualifications(): void
    {
        if (Qualification::exists()) {
            return;
        }

        $rows = [
            [QualificationType::Degree, ['en' => 'MBBS', 'bn' => 'এমবিবিএস'], ['en' => 'Bachelor of Medicine, Bachelor of Surgery', 'bn' => 'ব্যাচেলর অব মেডিসিন অ্যান্ড ব্যাচেলর অব সার্জারি'], null, null],
            [QualificationType::Degree, ['en' => 'DTCD (DU)', 'bn' => 'ডিটিসিডি (ঢাবি)'], ['en' => 'Diploma in Tuberculosis & Chest Diseases', 'bn' => 'ডিপ্লোমা ইন টিউবারকিউলোসিস অ্যান্ড চেস্ট ডিজিজেস'], ['en' => 'University of Dhaka', 'bn' => 'ঢাকা বিশ্ববিদ্যালয়'], ['en' => 'Dhaka', 'bn' => 'ঢাকা']],
            [QualificationType::Degree, ['en' => 'MD (Chest)', 'bn' => 'এমডি (চেস্ট)'], ['en' => 'Doctor of Medicine in Chest Diseases', 'bn' => 'ডক্টর অব মেডিসিন (বক্ষব্যাধি)'], null, null],
            [QualificationType::Fellowship, ['en' => 'FRCP (Edin)', 'bn' => 'এফআরসিপি (এডিন)'], ['en' => 'Fellow of the Royal College of Physicians of Edinburgh', 'bn' => 'ফেলো, রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা'], ['en' => 'Royal College of Physicians of Edinburgh', 'bn' => 'রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা'], ['en' => 'Edinburgh, UK', 'bn' => 'এডিনবরা, যুক্তরাজ্য']],
            [QualificationType::Fellowship, ['en' => 'FCCP (USA)', 'bn' => 'এফসিসিপি (আমেরিকা)'], ['en' => 'Fellow of the American College of Chest Physicians', 'bn' => 'ফেলো, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস'], ['en' => 'American College of Chest Physicians', 'bn' => 'আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস'], ['en' => 'United States', 'bn' => 'যুক্তরাষ্ট্র']],
            [QualificationType::Fellowship, ['en' => 'Fellow-WHO (Bangkok)', 'bn' => 'ফেলো-ডব্লিউএইচও (ব্যাংকক)'], ['en' => 'World Health Organization Fellowship', 'bn' => 'বিশ্ব স্বাস্থ্য সংস্থা (WHO) ফেলোশিপ'], ['en' => 'World Health Organization', 'bn' => 'বিশ্ব স্বাস্থ্য সংস্থা'], ['en' => 'Bangkok, Thailand', 'bn' => 'ব্যাংকক, থাইল্যান্ড']],
        ];

        foreach ($rows as $i => [$type, $abbr, $title, $body, $location]) {
            Qualification::create([
                'type' => $type,
                'abbreviation' => $abbr,
                'title' => $title,
                'awarding_body' => $body,
                'location' => $location,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function positions(): void
    {
        if (Position::exists()) {
            return;
        }

        // Wording follows the flyer; the client confirmed both posts are former (17 Dec 2026).
        Position::create([
            'title' => ['en' => 'Director (former)', 'bn' => 'পরিচালক (প্রাক্তন)'],
            'institution' => ['en' => 'National Institute of Diseases of Chest & Hospital (NIDCH), Dhaka', 'bn' => 'জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল, ঢাকা'],
            'is_current' => false,
            'is_highlighted' => true,
            'sort_order' => 1,
        ]);

        Position::create([
            'title' => ['en' => 'Head of Department (former), Respiratory Medicine', 'bn' => 'বিভাগীয় প্রধান (প্রাক্তন), রেসপিরেটরি মেডিসিন (বক্ষব্যাধি মেডিসিন)'],
            'institution' => ['en' => 'Dhaka Medical College & Hospital, Dhaka', 'bn' => 'ঢাকা মেডিকেল কলেজ ও হাসপাতাল, ঢাকা'],
            'is_current' => false,
            'is_highlighted' => true,
            'sort_order' => 2,
        ]);
    }

    private function services(): void
    {
        if (Service::exists()) {
            return;
        }

        $rows = [
            ['asthma', 'lungs', 'Asthma & breathlessness', 'অ্যাজমা ও শ্বাসকষ্ট', 'Accurate diagnosis, inhaler plans and long-term asthma control.', 'অ্যাজমার সঠিক নির্ণয়, ইনহেলার পরিকল্পনা ও দীর্ঘমেয়াদি নিয়ন্ত্রণ।'],
            ['pneumonia-lung-infections', 'virus', 'Pneumonia & lung infections', 'নিউমোনিয়া ও ফুসফুসের সংক্রমণ', 'Assessment and treatment of pneumonia and chest infections.', 'নিউমোনিয়া ও বুকের সংক্রমণের পরীক্ষা ও চিকিৎসা।'],
            ['tuberculosis', 'bacteria', 'Tuberculosis (TB)', 'যক্ষ্মা (TB)', 'Diagnosis and full-course treatment of pulmonary TB.', 'ফুসফুসের যক্ষ্মা নির্ণয় ও পূর্ণ মেয়াদি চিকিৎসা।'],
            ['chronic-cough', 'cough', 'Chronic cough', 'দীর্ঘস্থায়ী কাশি', 'Finding the real cause of a cough that will not go away.', 'দীর্ঘদিনের কাশির প্রকৃত কারণ খুঁজে চিকিৎসা।'],
            ['copd', 'airflow', 'COPD', 'সিওপিডি (COPD)', 'Breathing support and long-term care plans for COPD.', 'সিওপিডি রোগীদের শ্বাস-প্রশ্বাসের সহায়তা ও দীর্ঘমেয়াদি চিকিৎসা পরিকল্পনা।'],
            ['bronchitis', 'bronchi', 'Bronchitis & airway inflammation', 'ব্রংকাইটিস ও শ্বাসনালির প্রদাহ', 'Relief and treatment for acute and chronic bronchitis.', 'তীব্র ও দীর্ঘমেয়াদি ব্রংকাইটিসের চিকিৎসা।'],
            ['allergic-respiratory-problems', 'allergy', 'Allergic respiratory problems', 'অ্যালার্জিজনিত শ্বাসতন্ত্রের সমস্যা', 'Identifying and controlling allergy-triggered breathing trouble.', 'অ্যালার্জিজনিত শ্বাসকষ্টের কারণ নির্ণয় ও নিয়ন্ত্রণ।'],
            ['pleural-effusion', 'droplet', 'Fluid around the lungs', 'ফুসফুসে পানি জমা', 'Finding the cause of pleural effusion and treating it.', 'প্লুরাল ইফিউশন বা ফুসফুসে পানি জমার কারণ নির্ণয় ও চিকিৎসা।'],
            ['chronic-respiratory-diseases', 'clock', 'Chronic respiratory diseases', 'শ্বাসতন্ত্রের দীর্ঘমেয়াদি রোগ', 'Regular follow-up care for long-term lung conditions.', 'দীর্ঘমেয়াদি ফুসফুসের রোগের নিয়মিত ফলো-আপ ও পরিচর্যা।'],
            ['fever-general-medicine', 'thermometer', 'Fever & general medicine', 'জ্বর ও অন্যান্য মেডিসিন রোগ', 'Fever and other internal medicine conditions.', 'জ্বর ও অন্যান্য মেডিসিন রোগের চিকিৎসা।'],
        ];

        foreach ($rows as $i => [$slug, $icon, $titleEn, $titleBn, $summaryEn, $summaryBn]) {
            Service::create([
                'slug' => $slug,
                'icon' => $icon,
                'title' => ['en' => $titleEn, 'bn' => $titleBn],
                'summary' => ['en' => $summaryEn, 'bn' => $summaryBn],
                // Full page copy and SEO text are written in Phase 6.
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function chamber(): void
    {
        if (Chamber::exists()) {
            return;
        }

        $evening = fn (int $day) => ['day' => $day, 'opens' => '16:00', 'closes' => '21:00'];

        Chamber::create([
            'name' => ['en' => 'Medinova Medical Services Ltd. — Malibagh Branch', 'bn' => 'মেডিনোভা মেডিকেল সার্ভিসেস লিঃ — মালিবাগ শাখা'],
            'room' => ['en' => 'Room 610 (Lift 5)', 'bn' => 'রুম-৬১০ (লিফট-৫)'],
            'address' => [
                'en' => 'Gemcon Business Center (Lift 2–6), 255 New Circular Road, Malibagh Mor, Dhaka-1217',
                'bn' => 'জেমকন বিজনেস সেন্টার (লিফটের ২-৬), ২৫৫, নিউ সার্কুলার রোড, মালিবাগ মোড়, ঢাকা-১২১৭',
            ],
            'notes' => ['en' => 'Saturday to Thursday, 4 PM to 9 PM. Closed on Friday.', 'bn' => 'শনিবার থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা। শুক্রবার বন্ধ।'],
            'phones' => ['01790118855', '01790118866'],
            // Saturday (6) and Sunday–Thursday (0–4). Friday (5) closed.
            'schedule' => array_map($evening, [6, 0, 1, 2, 3, 4]),
            'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gemcon+Business+Center+Malibagh+Dhaka',
            'sort_order' => 1,
        ]);
    }

    private function faqs(): void
    {
        if (Faq::exists()) {
            return;
        }

        $rows = [
            ['How do I get a serial?', 'কীভাবে সিরিয়াল নেব?', 'Call 01790 11 88 55 or 01790 11 88 66, or send a request with the online form. The team will call you back to confirm.', '০১৭৯০ ১১ ৮৮ ৫৫ অথবা ০১৭৯০ ১১ ৮৮ ৬৬ নম্বরে কল করুন, অথবা অনলাইন ফর্মে অনুরোধ পাঠান। প্রতিনিধি কল করে নিশ্চিত করবেন।'],
            ['When is the chamber open?', 'চেম্বার কখন খোলা থাকে?', 'Saturday to Thursday, 4 PM to 9 PM. The chamber is closed on Friday.', 'শনিবার থেকে বৃহস্পতিবার, বিকাল ৪টা থেকে রাত ৯টা পর্যন্ত। শুক্রবার চেম্বার বন্ধ।'],
            ['Where exactly is the chamber?', 'চেম্বারটি ঠিক কোথায়?', 'Room 610 (Lift 5), Gemcon Business Center, 255 New Circular Road, Malibagh Mor, Dhaka-1217.', 'রুম-৬১০ (লিফট-৫), জেমকন বিজনেস সেন্টার, ২৫৫ নিউ সার্কুলার রোড, মালিবাগ মোড়, ঢাকা-১২১৭।'],
            ['What should I bring?', 'সাথে কী আনতে হবে?', 'Previous prescriptions, test reports, X-ray or CT films, and the medicines or inhalers you currently use.', 'আগের প্রেসক্রিপশন, পরীক্ষার রিপোর্ট, এক্স-রে বা সিটি স্ক্যান ফিল্ম এবং বর্তমানে ব্যবহৃত ওষুধ বা ইনহেলার।'],
        ];

        foreach ($rows as $i => [$qEn, $qBn, $aEn, $aBn]) {
            Faq::create([
                'question' => ['en' => $qEn, 'bn' => $qBn],
                'answer' => ['en' => $aEn, 'bn' => $aBn],
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function articleCategories(): void
    {
        if (ArticleCategory::exists()) {
            return;
        }

        $rows = [
            ['asthma', 'Asthma', 'অ্যাজমা'],
            ['copd', 'COPD', 'সিওপিডি'],
            ['tuberculosis', 'Tuberculosis', 'যক্ষ্মা'],
            ['lung-health', 'Lung health', 'ফুসফুসের স্বাস্থ্য'],
        ];

        foreach ($rows as $i => [$slug, $en, $bn]) {
            ArticleCategory::create(['slug' => $slug, 'name' => ['en' => $en, 'bn' => $bn], 'sort_order' => $i + 1]);
        }
    }
}
