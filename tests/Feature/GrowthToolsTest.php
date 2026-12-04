<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\ArticleStatus;
use App\Models\AppointmentRequest;
use App\Models\Article;
use App\Notifications\MonthlyReportNotification;
use App\Settings\GeneralSettings;
use App\Support\MonthlyReport;
use Database\Seeders\ArticleContentSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class GrowthToolsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public function test_draft_articles_are_seeded_but_never_public(): void
    {
        $this->assertSame(6, Article::where('status', ArticleStatus::Draft)->count());
        $this->assertSame(0, Article::live()->count());

        $tb = Article::firstWhere('slug', 'tuberculosis-myths-and-facts');
        $this->assertSame('tuberculosis', $tb->category->slug);
        $this->assertStringContainsString('জাতীয় যক্ষ্মা নিয়ন্ত্রণ কর্মসূচি', $tb->getTranslation('body', 'bn'));
        $this->assertNull($tb->medically_reviewed_at);

        $this->get('/articles/tuberculosis-myths-and-facts')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('tuberculosis-myths-and-facts');
    }

    public function test_seeding_again_respects_admin_edits_and_deletions(): void
    {
        Article::firstWhere('slug', 'how-to-use-an-inhaler-correctly')->update(['title' => ['en' => 'Edited title']]);
        Article::firstWhere('slug', 'tuberculosis-myths-and-facts')->delete();

        $seeder = new ArticleContentSeeder;
        $seeder->run();

        $this->assertSame('Edited title', Article::firstWhere('slug', 'how-to-use-an-inhaler-correctly')->getTranslation('title', 'en'));
        $this->assertSame(1, $seeder->created, 'only the deleted one is re-added');
    }

    public function test_publish_option_puts_the_bundled_drafts_live(): void
    {
        // The admin's own choices are left alone.
        Article::firstWhere('slug', 'tuberculosis-myths-and-facts')->delete();

        $this->artisan('site:seed-articles', ['--publish' => true])
            ->expectsOutput('Added 1 draft article(s).')
            ->expectsOutput('Published 6 article(s).')
            ->assertSuccessful();

        $this->assertSame(6, Article::live()->count());
        $this->assertNull(Article::firstWhere('slug', 'pneumonia-warning-signs')->medically_reviewed_at, 'not marked as doctor-reviewed');
        $this->assertTrue(
            Article::firstWhere('slug', 'how-to-use-an-inhaler-correctly')->published_at
                ->lt(Article::firstWhere('slug', 'pneumonia-warning-signs')->published_at),
            'dates spread out in file order',
        );

        $this->get('/articles')->assertOk()->assertSee('Pneumonia: warning signs you should not ignore')->assertSee('class="ac-ph"', false);
        $this->get('/bn/articles/asthma-attack-what-to-do')->assertOk()->assertSee('অ্যাজমার টান উঠলে কী করবেন');
        $this->get('/sitemap.xml')->assertSee('asthma-attack-what-to-do');

        // Running it again publishes nothing more.
        $this->artisan('site:seed-articles', ['--publish' => true])->expectsOutput('Published 0 article(s).');
    }

    public function test_seeded_article_seo_fields_fit_the_admin_limits(): void
    {
        foreach (require database_path('content/articles.php') as $slug => $a) {
            foreach (['en', 'bn'] as $l) {
                $this->assertLessThanOrEqual(70, mb_strlen($a['seo_title'][$l]), "$slug $l title");
                $this->assertLessThanOrEqual(160, mb_strlen($a['seo_description'][$l]), "$slug $l description");
                $this->assertLessThanOrEqual(300, mb_strlen($a['excerpt'][$l]), "$slug $l excerpt");
            }
        }
    }

    public function test_doctor_can_preview_a_draft_only_through_a_signed_link(): void
    {
        $url = URL::temporarySignedRoute('bn.articles.preview', now()->addHours(2), ['slug' => 'how-to-use-an-inhaler-correctly']);

        $this->get($url)
            ->assertOk()
            ->assertSee('প্রিভিউ — এই লেখাটি এখনো প্রকাশিত হয়নি।')
            ->assertSee('ইনহেলার ব্যবহারের সঠিক নিয়ম')
            ->assertSee('noindex', false);

        $this->get('/bn/articles/how-to-use-an-inhaler-correctly/preview')->assertForbidden();

        $this->travel(3)->hours();
        $this->get($url)->assertForbidden();
    }

    public function test_monthly_report_counts_requests_without_patient_details(): void
    {
        $this->travelTo(Carbon::parse('2027-01-15 12:00', 'Asia/Dhaka'));
        AppointmentRequest::factory()->count(3)->create(['ip_address' => '203.0.113.5', 'locale' => 'bn']);
        AppointmentRequest::factory()->create(['status' => AppointmentStatus::Completed, 'ip_address' => null, 'locale' => 'en', 'patient_name' => 'Secret Name']);
        $this->travelTo(Carbon::parse('2027-02-02 10:00', 'Asia/Dhaka'));
        AppointmentRequest::factory()->create(); // February: not in January's report

        $this->artisan('site:report', ['--month' => '2027-01'])
            ->expectsOutputToContain('Website report — January 2027')
            ->assertSuccessful();

        $report = new MonthlyReport(Carbon::parse('2027-01-01', 'Asia/Dhaka')->toImmutable());
        $requests = $report->requests();
        $this->assertSame(4, $requests['Total requests']);
        $this->assertSame(3, $requests['From the website']);
        $this->assertSame(1, $requests['Added by staff (phone)']);
        $this->assertSame('25%', $requests['Confirmation rate']);
        $this->assertSame(3, $requests['Bangla page']);

        $html = (string) MonthlyReportNotification::from($report)->toMail(new AnonymousNotifiable)->render();
        $this->assertStringNotContainsString('Secret Name', $html);
        $this->assertStringNotContainsString('| Total requests |', $html, 'tables render as HTML');
    }

    public function test_monthly_report_email_goes_to_the_staff_list(): void
    {
        Notification::fake();

        $this->artisan('site:report', ['--email' => true])->expectsOutputToContain('nothing sent')->assertSuccessful();
        Notification::assertNothingSent();

        $settings = app(GeneralSettings::class);
        $settings->notification_emails = ['doctor@example.com'];
        $settings->save();

        $this->artisan('site:report', ['--email' => true])->assertSuccessful();
        Notification::assertSentOnDemand(MonthlyReportNotification::class, fn ($n, $c, $notifiable) => $notifiable->routes['mail'] === ['doctor@example.com']);

        $this->artisan('site:report', ['--month' => '2027-13'])->assertFailed();
    }

    public function test_monthly_report_is_scheduled(): void
    {
        $commands = collect(app(Schedule::class)->events())->pluck('command')->filter()->implode("\n");

        $this->assertStringContainsString('site:report --email', $commands);
    }
}
