<?php

namespace Tests\Feature;

use App\Models\DoctorProfile;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Service;
use App\Settings\GeneralSettings;
use App\Support\BangladeshPhone;
use App\Support\Honours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The client's update of 17 December 2026: name, credentials, landlines and honours. */
class ClientProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_live_content_migration_rewrites_only_the_old_seeded_wording(): void
    {
        // The content as it was on the live site before the update.
        $doctor = DoctorProfile::current();
        $doctor->setTranslation('name', 'en', 'A.K.M. Mostafa Hossain')
            ->setTranslation('bio', 'en', '<p>Prof. Dr. A.K.M. Mostafa Hossain is a senior specialist. Prof. Hossain has served as Director.</p>')
            ->setTranslation('specialty', 'en', 'Chest, Asthma & Medicine Specialist')
            ->fill(['registration_number' => null, 'practice_since_year' => null])
            ->save();
        Qualification::query()->get()->each(function (Qualification $q) {
            $old = ['DTCD (DU)' => 'DTCD', 'Fellow-WHO (Bangkok)' => 'FWHO (Bangkok)'][$q->getTranslation('abbreviation', 'en')] ?? null;
            if ($old) {
                $q->setTranslation('abbreviation', 'en', $old)->fill(['awarding_body' => null])->save();
            }
        });
        $post = Position::query()->get()->first(fn (Position $p) => str_starts_with($p->getTranslation('title', 'en'), 'Head of Department'));
        $post->setTranslation('title', 'en', 'Head of Department, Respiratory Medicine')->save();
        $service = Service::query()->first();
        $service->setTranslation('seo_description', 'en', 'Care in Dhaka by Prof. Dr. A.K.M. Mostafa Hossain.')->save();
        // A qualification the admin renamed is left alone.
        $mbbs = Qualification::query()->get()->first(fn (Qualification $q) => $q->getTranslation('abbreviation', 'en') === 'MBBS');

        $migration = require database_path('migrations/2026_12_17_000100_apply_client_profile_update.php');
        $migration->up();

        $doctor->refresh();
        $this->assertSame('Prof. Dr. A.K.M. Mustafa Hussain', $doctor->fullName());
        $this->assertStringContainsString('Prof. Hussain has served', $doctor->getTranslation('bio', 'en'));
        $this->assertSame('এ.কে.এম মোস্তফা হোসেন', $doctor->getTranslation('name', 'bn'), 'the Bangla name is unchanged');
        $this->assertSame('Chest, Asthma, Respiratory Medicine & TB Specialist', $doctor->getTranslation('specialty', 'en'));
        $this->assertSame('A-9188', $doctor->registration_number);
        $this->assertSame(1981, (int) $doctor->practice_since_year);

        $abbreviations = Qualification::ordered()->get()->map(fn ($q) => $q->getTranslation('abbreviation', 'en'))->all();
        $this->assertSame(['MBBS', 'DTCD (DU)', 'MD (Chest)', 'FRCP (Edin)', 'FCCP (USA)', 'Fellow-WHO (Bangkok)'], $abbreviations);
        $this->assertSame('MBBS', $mbbs->fresh()->getTranslation('abbreviation', 'en'));
        $this->assertSame('Head of Department (former), Respiratory Medicine', $post->fresh()->getTranslation('title', 'en'));
        $this->assertSame('Care in Dhaka by Prof. Dr. A.K.M. Mustafa Hussain.', $service->fresh()->getTranslation('seo_description', 'en'));

        // Running it again changes nothing.
        $migration->up();
        $this->assertSame('Prof. Dr. A.K.M. Mustafa Hussain', $doctor->fresh()->fullName());
    }

    public function test_the_home_page_shows_the_new_name_credentials_and_years(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<span class="first">A.K.M. Mustafa</span> <em>Hussain</em>', false)
            ->assertSee('Chest, Asthma, Respiratory Medicine &amp; TB Specialist', false)
            ->assertSee('BMDC registration no. A-9188')
            ->assertSee('<li>DTCD <i>(DU)</i></li>', false)
            ->assertSee('<li>Fellow-WHO <i>(Bangkok)</i></li>', false)
            ->assertSee('<strong>45+</strong><span>Years of experience</span>', false);

        $this->get('/bn')->assertOk()->assertSee('<strong>৪৫+</strong><span>বছরের অভিজ্ঞতা</span>', false);
    }

    public function test_every_serial_number_is_a_call_link(): void
    {
        $this->assertSame(['02226666814', '02226666815', '0258313811', '0258311812', '0258311813'], app(GeneralSettings::class)->landline_phones);

        $this->get('/')->assertOk()
            ->assertSee('Call for serial &amp; appointment', false)
            ->assertSee('<a href="tel:+8801790118855">01790 11 88 55</a>', false)
            ->assertSee('<a href="tel:+8801790118866">01790 11 88 66</a>', false)
            ->assertSee('<a href="tel:+8802226666814">0222 6666 814</a>', false)
            ->assertSee('<a href="tel:+8802226666815">0222 6666 815</a>', false)
            ->assertSee('<a href="tel:+880258313811">02 5831 3811</a>', false)
            ->assertSee('<a href="tel:+880258311812">02 5831 1812</a>', false)
            ->assertSee('<a href="tel:+880258311813">02 5831 1813</a>', false);

        $this->get('/bn/appointment')->assertOk()->assertSee('সিরিয়াল ও অ্যাপয়েন্টমেন্টের জন্য কল করুন');
        // The chamber card lists them under its two serial numbers.
        $this->get('/bn/chamber')->assertOk()
            ->assertSee('<div class="ch-land">', false)
            ->assertSee('<a href="tel:+8802226666814">০২২২ ৬৬৬৬ ৮১৪</a>', false);
    }

    public function test_landlines_are_normalised_and_mobiles_are_not_landlines(): void
    {
        $this->assertSame('02226666814', BangladeshPhone::normalizeLandline('0222 6666 814'));
        $this->assertSame('0258313811', BangladeshPhone::normalizeLandline('02-58313811'));
        $this->assertSame('0258311812', BangladeshPhone::normalizeLandline('+880 2 5831 1812'));
        $this->assertSame('02226666815', BangladeshPhone::normalizeLandline('০২২২৬৬৬৬৮১৫'));
        $this->assertNull(BangladeshPhone::normalizeLandline('01790118855'));
        $this->assertNull(BangladeshPhone::normalizeLandline('12345'));
        $this->assertSame('0222 6666 814', BangladeshPhone::formatLandline('02226666814'));
        $this->assertSame('০২ ৫৮৩১ ৩৮১১', BangladeshPhone::formatLandline('0258313811', 'bn'));
    }

    public function test_the_honours_section_lists_the_fellowships_and_awards_with_their_photos(): void
    {
        foreach (['/', '/about'] as $path) {
            $html = $this->get($path)->assertOk()
                ->assertSee('Honoured at home, <em>recognised abroad</em>', false)
                ->assertSee('Sher-e-Bangla Padak')
                ->assertSee('From Justice Habibur Rahman Khan')
                ->assertSee('data-lightbox', false)
                ->getContent();

            $this->assertSame(7, substr_count($html, 'class="hon-row'), "seven honours on {$path}");
            $this->assertStringContainsString('href="'.asset('assets/img/honours/frcp-ceremony-lg.webp').'"', $html);
        }

        $this->get('/bn')->assertOk()
            ->assertSee('দেশে সম্মানিত, <em>বিদেশে স্বীকৃত</em>', false)
            ->assertSee('শেরে বাংলা পদক')
            ->assertSee('২০১২');
    }

    public function test_every_honours_photo_exists_and_the_gallery_shows_them_all(): void
    {
        $html = $this->get('/gallery')->assertOk()->getContent();

        $this->assertStringContainsString('id="honours-photos"', $html);
        foreach (Honours::all('en') as $honour) {
            foreach (['sm', 'lg'] as $size) {
                $this->assertFileExists(public_path("assets/img/honours/{$honour['slug']}-{$size}.webp"));
            }
            $this->assertStringContainsString('data-full="'.$honour['full'].'"', $html);
        }
        $this->assertSame(10, count(Honours::all('en')));

        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/gallery'), false);
    }

    public function test_the_footer_opens_with_the_serial_line_and_lists_every_number(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                '<p class="footer-say">Call for a serial, <em>or book online.</em></p>',
                'Sat – Thu · 4 PM – 9 PM',
                '· Friday closed',
                'Or call for a serial',
            ], false)
            ->assertSee('<h2>Visit</h2>', false)
            ->assertSee('<h2>Call</h2>', false)
            ->assertSee('href="tel:+8802226666814"', false)
            ->assertSee('class="fb-card"', false);

        $this->get('/bn')
            ->assertOk()
            ->assertSee('সিরিয়ালের জন্য কল করুন, <em>অথবা অনলাইনে বুক করুন।</em>', false)
            ->assertSee('শুক্রবার বন্ধ');
    }
}
