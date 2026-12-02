<?php

namespace Tests\Feature;

use App\Actions\ConfirmAppointment;
use App\Enums\AppointmentStatus;
use App\Filament\Resources\AppointmentRequestResource\Pages\ListAppointmentRequests;
use App\Jobs\SendSms;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Models\User;
use App\Notifications\NewAppointmentRequest;
use App\Services\Sms\SmsException;
use App\Services\Sms\SmsGateway;
use App\Settings\GeneralSettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-03 10:00', 'Asia/Dhaka'));
        RateLimiter::clear('ip:127.0.0.1');
    }

    private function settings(array $values): void
    {
        $settings = app(GeneralSettings::class);
        foreach ($values as $k => $v) {
            $settings->{$k} = $v;
        }
        $settings->save();
    }

    private function submit(array $overrides = [], string $prefix = ''): void
    {
        $this->post($prefix.'/appointment', [
            'patient_name' => 'Rahim Uddin',
            'phone' => '01712345678',
            'preferred_date' => '2026-12-05',
            'visit_type' => 'new',
            'problem' => 'Coughing blood at night',
            ...$overrides,
        ])->assertSessionHasNoErrors();
    }

    // --- Staff email -----------------------------------------------------

    public function test_staff_are_emailed_about_new_website_requests(): void
    {
        Notification::fake();
        $this->settings(['notification_emails' => ['reception@example.com', 'doctor@example.com']]);

        $this->submit();
        $this->submit(); // duplicate: no second email

        Notification::assertSentOnDemandTimes(NewAppointmentRequest::class, 1);
        Notification::assertSentOnDemand(NewAppointmentRequest::class, function (NewAppointmentRequest $n, array $channels, AnonymousNotifiable $notifiable) {
            return $notifiable->routes['mail'] === ['reception@example.com', 'doctor@example.com'];
        });
    }

    public function test_no_email_when_no_recipients_are_configured(): void
    {
        Notification::fake();
        $this->submit();
        Notification::assertNothingSent();
    }

    public function test_email_omits_the_patients_health_details(): void
    {
        $this->submit();
        $mail = (new NewAppointmentRequest(AppointmentRequest::sole()))->toMail(new AnonymousNotifiable);
        $text = implode("\n", [$mail->subject, ...$mail->introLines, ...$mail->outroLines]);

        $this->assertStringContainsString('Rahim Uddin', $text);
        $this->assertStringContainsString('01712 34 56 78', $text);
        $this->assertStringNotContainsString('Coughing blood', $text);
        $this->assertStringContainsString('/admin/appointment-requests/', $mail->actionUrl);
    }

    // --- Confirmation SMS ------------------------------------------------

    public function test_sms_text_in_english_and_bangla(): void
    {
        $chamber = Chamber::firstOrFail();
        $en = AppointmentRequest::factory()->create(['chamber_id' => $chamber->id, 'preferred_date' => '2026-12-05', 'locale' => 'en', 'serial_number' => 12]);
        $bn = AppointmentRequest::factory()->create(['chamber_id' => $chamber->id, 'preferred_date' => '2026-12-05', 'locale' => 'bn', 'serial_number' => 12]);
        $action = app(ConfirmAppointment::class);

        $this->assertSame(
            "Serial confirmed: no. 12, Sat 5 Dec, from 4 PM at Medinova Medical Services Ltd., Room 610 (Lift 5). Ref {$en->reference}. To change, call 01790 11 88 55",
            $action->message($en),
        );
        $this->assertSame(
            "সিরিয়াল নিশ্চিত: নং ১২, ৫ ডিসেম্বর, বিকাল ৪টা থেকে, মেডিনোভা মেডিকেল সার্ভিসেস লিঃ, রুম-৬১০ (লিফট-৫)। রেফ {$bn->reference}। পরিবর্তনে কল করুন ০১৭৯০ ১১ ৮৮ ৫৫",
            $action->message($bn),
        );
    }

    public function test_confirm_button_queues_sms_only_when_enabled_and_chosen(): void
    {
        Bus::fake([SendSms::class]);
        $this->actingAs(User::factory()->staff()->create());
        [$a, $b, $c] = AppointmentRequest::factory()->count(3)->create();

        // Disabled in settings: no SMS even though the box defaults to on.
        Livewire::test(ListAppointmentRequests::class)->callTableAction('confirm', $a, data: ['serial_number' => 1]);
        Bus::assertNotDispatched(SendSms::class);

        $this->settings(['sms_confirmations_enabled' => true]);
        Livewire::test(ListAppointmentRequests::class)->callTableAction('confirm', $b, data: ['serial_number' => 2, 'send_sms' => true]);
        Livewire::test(ListAppointmentRequests::class)->callTableAction('confirm', $c, data: ['serial_number' => 3, 'send_sms' => false]);

        Bus::assertDispatchedTimes(SendSms::class, 1);
        // The factory creates Bangla-language requests, so the SMS is in Bangla.
        Bus::assertDispatched(SendSms::class, fn (SendSms $job) => $job->appointment->is($b) && str_contains($job->message, 'নং ২'));
        $this->assertSame(AppointmentStatus::Confirmed, $c->fresh()->status);
    }

    public function test_public_form_never_sends_sms(): void
    {
        Bus::fake([SendSms::class]);
        $this->settings(['sms_confirmations_enabled' => true]);

        $this->submit();

        Bus::assertNotDispatched(SendSms::class);
    }

    public function test_http_gateway_sends_configured_fields_and_records_time(): void
    {
        config([
            'sms.driver' => 'http',
            'sms.http.url' => 'https://sms.example.test/api',
            'sms.http.to_param' => 'number',
            'sms.http.message_param' => 'message',
            'sms.http.number_format' => '88',
            'sms.http.extra' => 'api_key=secret123&senderid=DRCLINIC&type=unicode',
            'sms.http.success_contains' => '"response_code":202',
        ]);
        Http::fake(['sms.example.test/*' => Http::response('{"response_code":202}')]);
        $appointment = AppointmentRequest::factory()->create(['phone' => '01712345678']);

        (new SendSms($appointment, 'Hello'))->handle(app(SmsGateway::class));

        Http::assertSent(fn ($request) => $request->url() === 'https://sms.example.test/api'
            && $request['number'] === '8801712345678'
            && $request['message'] === 'Hello'
            && $request['api_key'] === 'secret123'
            && $request['type'] === 'unicode');
        $this->assertNotNull($appointment->fresh()->confirmation_sms_sent_at);
    }

    public function test_http_gateway_error_is_reported_and_not_marked_sent(): void
    {
        config(['sms.driver' => 'http', 'sms.http.url' => 'https://sms.example.test/api', 'sms.http.success_contains' => '"response_code":202']);
        Http::fake(['sms.example.test/*' => Http::response('{"response_code":1003,"error":"Invalid key"}')]);
        $appointment = AppointmentRequest::factory()->create();

        try {
            (new SendSms($appointment, 'Hello'))->handle(app(SmsGateway::class));
            $this->fail('Expected SmsException');
        } catch (SmsException) {
            $this->assertNull($appointment->fresh()->confirmation_sms_sent_at);
        }
    }

    // --- Cloudflare Turnstile -------------------------------------------

    public function test_turnstile_is_off_until_keys_are_set(): void
    {
        $this->get('/appointment')->assertDontSee('cf-turnstile', false);
        $this->submit(); // no token needed
        $this->assertDatabaseCount('appointment_requests', 1);
    }

    public function test_turnstile_blocks_missing_or_rejected_tokens(): void
    {
        config(['services.turnstile.site_key' => 'site', 'services.turnstile.secret_key' => 'secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::sequence()
            ->push(['success' => false, 'error-codes' => ['invalid-input-response']])
            ->push(['success' => true])]);

        $this->get('/appointment')->assertSee('data-sitekey="site"', false)->assertSee('turnstile/v0/api.js', false);

        $base = ['patient_name' => 'Rahim', 'phone' => '01712345678', 'preferred_date' => '2026-12-05', 'visit_type' => 'new'];
        $this->post('/appointment', $base)->assertSessionHasErrors(['cf-turnstile-response' => 'Please complete the security check.']);
        $this->post('/appointment', [...$base, 'cf-turnstile-response' => 'bad'])->assertSessionHasErrors('cf-turnstile-response');
        $this->post('/appointment', [...$base, 'cf-turnstile-response' => 'good'])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('appointment_requests', 1);
        Http::assertSent(fn ($r) => $r['secret'] === 'secret' && $r['response'] === 'good');
    }

    public function test_turnstile_outage_does_not_lock_patients_out(): void
    {
        config(['services.turnstile.site_key' => 'site', 'services.turnstile.secret_key' => 'secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::failedConnection()]);

        $this->submit(['cf-turnstile-response' => 'any']);
        $this->assertDatabaseCount('appointment_requests', 1);
    }
}
