<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The client's profile update of 17 December 2026, applied to the live content:
 * the English name is spelled "Mustafa Hussain", the specialty names TB, the BMDC
 * number and 45+ years of practice are added, DTCD is from Dhaka University, the
 * WHO fellowship reads "Fellow-WHO" and the DMCH headship is a former post.
 *
 * Only the seeded wording is replaced, so text the admin has rewritten is kept.
 * On a fresh install the tables are still empty here and the seeders write the
 * new wording instead.
 */
return new class extends Migration
{
    private const OLD_NAME = 'Mostafa Hossain';

    private const NEW_NAME = 'Mustafa Hussain';

    public function up(): void
    {
        $this->doctor();
        $this->qualifications();
        $this->positions();
        $this->services();
    }

    public function down(): void
    {
        // Content change: nothing to undo automatically.
    }

    private function doctor(): void
    {
        $row = DB::table('doctor_profiles')->orderBy('id')->first();

        if (! $row) {
            return;
        }

        $changes = [];

        foreach (['name', 'short_bio', 'bio'] as $field) {
            $value = $this->decode($row->{$field});
            if (isset($value['en'])) {
                $value['en'] = str_replace(
                    [self::OLD_NAME, 'Prof. Hossain'],
                    [self::NEW_NAME, 'Prof. Hussain'],
                    (string) $value['en'],
                );
                $changes[$field] = $this->encode($value);
            }
        }

        $specialty = $this->decode($row->specialty);
        if (($specialty['en'] ?? null) === 'Chest, Asthma & Medicine Specialist') {
            $changes['specialty'] = $this->encode([
                'en' => 'Chest, Asthma, Respiratory Medicine & TB Specialist',
                'bn' => 'বক্ষব্যাধি, অ্যাজমা, রেসপিরেটরি মেডিসিন ও যক্ষ্মা (টিবি) বিশেষজ্ঞ',
            ]);
        }

        if (blank($row->registration_number)) {
            $changes['registration_number'] = 'A-9188';
        }

        // "45+ years of experience" in 2026.
        if (blank($row->practice_since_year)) {
            $changes['practice_since_year'] = 1981;
        }

        DB::table('doctor_profiles')->where('id', $row->id)->update($changes);
    }

    private function qualifications(): void
    {
        $this->updateQualification('DTCD', [
            'abbreviation' => ['en' => 'DTCD (DU)', 'bn' => 'ডিটিসিডি (ঢাবি)'],
            'awarding_body' => ['en' => 'University of Dhaka', 'bn' => 'ঢাকা বিশ্ববিদ্যালয়'],
            'location' => ['en' => 'Dhaka', 'bn' => 'ঢাকা'],
        ]);

        $this->updateQualification('FWHO (Bangkok)', [
            'abbreviation' => ['en' => 'Fellow-WHO (Bangkok)', 'bn' => 'ফেলো-ডব্লিউএইচও (ব্যাংকক)'],
        ]);
    }

    /** @param  array<string, array<string, string>>  $values */
    private function updateQualification(string $abbreviation, array $values): void
    {
        foreach (DB::table('qualifications')->get() as $row) {
            if (($this->decode($row->abbreviation)['en'] ?? null) !== $abbreviation) {
                continue;
            }

            $changes = [];
            foreach ($values as $field => $value) {
                // Fill empty fields; the abbreviation itself is the one being renamed.
                if ($field === 'abbreviation' || blank($this->decode($row->{$field}))) {
                    $changes[$field] = $this->encode($value);
                }
            }

            DB::table('qualifications')->where('id', $row->id)->update($changes);
        }
    }

    private function positions(): void
    {
        foreach (DB::table('positions')->get() as $row) {
            if (($this->decode($row->title)['en'] ?? null) !== 'Head of Department, Respiratory Medicine') {
                continue;
            }

            DB::table('positions')->where('id', $row->id)->update([
                'title' => $this->encode([
                    'en' => 'Head of Department (former), Respiratory Medicine',
                    'bn' => 'বিভাগীয় প্রধান (প্রাক্তন), রেসপিরেটরি মেডিসিন (বক্ষব্যাধি মেডিসিন)',
                ]),
                'is_current' => false,
            ]);
        }
    }

    private function services(): void
    {
        foreach (DB::table('services')->get(['id', 'seo_description']) as $row) {
            $value = $this->decode($row->seo_description);

            if (! str_contains((string) ($value['en'] ?? ''), self::OLD_NAME)) {
                continue;
            }

            $value['en'] = str_replace(self::OLD_NAME, self::NEW_NAME, (string) $value['en']);
            DB::table('services')->where('id', $row->id)->update(['seo_description' => $this->encode($value)]);
        }
    }

    /** @return array<string, mixed> */
    private function decode(?string $json): array
    {
        $value = $json === null ? null : json_decode($json, true);

        return is_array($value) ? $value : [];
    }

    /** @param  array<string, mixed>  $value */
    private function encode(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
};
