<?php

namespace Tests\Feature;

use App\Actions\ConfirmAppointment;
use App\Actions\SendAppointmentReminders;
use App\Enums\AppointmentStatus;
use App\Filament\Pages\DailySerialList;
use App\Filament\Pages\ManageGeneralSettings;
use App\Filament\Resources\AppointmentRequestResource\Pages\ListAppointmentRequests;
use App\Jobs\SendSms;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Models\User;
use App\Notifications\AppointmentCancelledByPatient;
use App\Services\Sms\SmsGateway;
use App\Settings\GeneralSettings;
use App\Support\MonthlyReport;
use Carbon\CarbonImmutable;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class RemindersTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'https://drmostafahossain.com']);
        url()->forceRootUrl('https://drmostafahossain.com');
        url()->forceScheme('https');
        // Saturday evening; tomorrow (Sunday) the chamber is open from 4 PM.
        $this->travelTo(Carbon::parse('2026-12-05 19:05', 'Asia/Dhaka'));
        $this->settings(['sms_reminders_enabled' => true, 'sms_reminder_time' => '19:00']);
    }

    private function settings(array $values): void
    {
        $settings = app(GeneralSettings::class);
        foreach ($values as $k => $v) {
            $settings->{$k} = $v;
        }
        $settings->save();
    }

    private function confirmed(array $attributes = []): AppointmentRequest
    {
        return AppointmentRequest::factory()->create([
            'chamber_id' => Chamber::first()->id,
            'status' => AppointmentStatus::Confirmed,
            'serial_number' => 12,
            'preferred_date' => '2026-12-06',
            ...$attributes,
        ]);
    }

    public function test_confirmed_patients_for_tomorrow_get_one_reminder_in_their_language(): void
    {
        Bus::fake();
        $bn = $this->confirmed(['locale' => 'bn']);
        $en = $this->confirmed(['locale' => 'en', 'serial_number' => 3]);
        $this->confirmed(['preferred_date' => '2026-12-07']);                          // the day after
        $this->confirmed(['status' => AppointmentStatus::Pending, 'serial_number' => null]);
        $this->confirmed(['reminder_sms_sent_at' => now()]);                            // already reminded
        $this->confirmed(['confirmation_sms_sent_at' => now()->subHours(2)]);           // confirmed by SMS today

        $this->artisan('site:send-reminders')->expectsOutput('2 reminder SMS queued.')->assertSuccessful();

        Bus::assertDispatchedTimes(SendSms::class, 2);
        Bus::assertDispatched(SendSms::class, function (SendSms $job) use ($bn) {
            return $job->appointment->is($bn)
                && $job->sentColumn === SendSms::REMINDER
                && $job->message === 'রিমাইন্ডার: আগামীকাল (৬ ডিসেম্বর) বিকাল ৪টা থেকে সিরিয়াল নং ১২। আসতে না পারলে বাতিল: https://drmostafahossain.com/bn/r/'.$bn->fresh()->manage_token;
        });
        Bus::assertDispatched(SendSms::class, fn (SendSms $job) => $job->appointment->is($en)
            && $job->message === "Reminder: your serial no. 3 is tomorrow (Sun 6 Dec) from 4 PM. Can't come? Cancel: https://drmostafahossain.com/r/".$en->fresh()->manage_token);

        // The next run (15 minutes later) does not text anyone again, even
        // though the jobs have not run yet.
        $this->travel(15)->minutes();
        $this->artisan('site:send-reminders')->expectsOutput('0 reminder SMS queued.');
        Bus::assertDispatchedTimes(SendSms::class, 2);
    }

    public function test_the_job_records_when_the_reminder_went_out(): void
    {
        $sent = [];
        $this->app->instance(SmsGateway::class, new class($sent) implements SmsGateway
        {
            public function __construct(public array &$sent) {}

            public function send(string $to, string $message): void
            {
                $this->sent[] = [$to, $message];
            }
        });
        $appointment = $this->confirmed();

        app(SendAppointmentReminders::class)->handle();

        $this->assertCount(1, $sent);
        $this->assertNotNull($appointment->fresh()->reminder_sms_sent_at);
        $this->assertNull($appointment->fresh()->confirmation_sms_sent_at);
    }

    public function test_reminders_only_go_out_when_switched_on_and_in_the_evening_window(): void
    {
        Bus::fake();
        $this->confirmed();
        $reminders = app(SendAppointmentReminders::class);

        $this->assertSame(0, $reminders->handle(Carbon::parse('2026-12-05 18:55', 'Asia/Dhaka')));
        $this->assertSame(0, $reminders->handle(Carbon::parse('2026-12-05 22:05', 'Asia/Dhaka')), 'window is 3 hours');

        $this->settings(['sms_reminder_time' => '21:00']);
        $this->assertSame(0, app(SendAppointmentReminders::class)->handle(Carbon::parse('2026-12-05 22:45', 'Asia/Dhaka')), 'never after 22:30');

        $this->settings(['sms_reminders_enabled' => false, 'sms_reminder_time' => '19:00']);
        $this->assertSame(0, app(SendAppointmentReminders::class)->handle());

        $this->settings(['sms_reminders_enabled' => true]);
        $this->assertSame(1, app(SendAppointmentReminders::class)->handle());
        Bus::assertDispatchedTimes(SendSms::class, 1);
    }

    public function test_bangla_reminder_fits_in_two_sms_parts(): void
    {
        $message = app(SendAppointmentReminders::class)->message($this->confirmed(['serial_number' => 48]));

        $this->assertLessThanOrEqual(134, mb_strlen($message), $message);
    }

    public function test_texts_for_a_day_without_chamber_hours_leave_out_the_time(): void
    {
        $friday = $this->confirmed(['preferred_date' => '2026-12-11', 'locale' => 'en']);

        $this->assertStringContainsString('tomorrow (Fri 11 Dec). Can', app(SendAppointmentReminders::class)->message($friday));
        $this->assertStringContainsString('no. 12, Fri 11 Dec at Medinova', app(ConfirmAppointment::class)->message($friday));
    }

    public function test_reminders_are_scheduled_every_15_minutes(): void
    {
        $event = collect(app(Schedule::class)->events())->first(fn ($e) => str_contains($e->command ?? '', 'site:send-reminders'));

        $this->assertNotNull($event);
        $this->assertSame('*/15 * * * *', $event->expression);
    }

    public function test_patient_can_see_and_cancel_their_serial_from_the_link(): void
    {
        Notification::fake();
        $this->settings(['notification_emails' => ['desk@example.com']]);
        $appointment = $this->confirmed(['patient_name' => 'Rahima Begum', 'problem' => 'Cough for 3 weeks', 'staff_notes' => 'Prefers early']);
        $token = $appointment->manageToken();

        // The page shows the visit, not the patient's details.
        $this->get("/bn/r/{$token}")->assertOk()
            ->assertSee('১২')
            ->assertSee('সিরিয়াল বাতিল করুন')
            ->assertSee('<meta name="robots" content="noindex', false)
            ->assertDontSee('Rahima')
            ->assertDontSee('Cough');

        // Without the box ticked nothing happens.
        $this->from("/r/{$token}")->post("/r/{$token}")->assertSessionHasErrors('confirm');
        $this->assertSame(AppointmentStatus::Confirmed, $appointment->fresh()->status);

        $this->followingRedirects()->post("/r/{$token}", ['confirm' => '1'])
            ->assertOk()->assertSee('Your serial has been cancelled. Thank you for letting us know.');

        $fresh = $appointment->fresh();
        $this->assertSame(AppointmentStatus::Cancelled, $fresh->status);
        $this->assertNotNull($fresh->cancelled_by_patient_at);
        $this->assertStringStartsWith("Prefers early\nCancelled by the patient", $fresh->staff_notes);
        Notification::assertSentTo(new AnonymousNotifiable, AppointmentCancelledByPatient::class, function ($n, $channels, $notifiable) use ($appointment) {
            $mail = $n->toMail($notifiable);

            return $notifiable->routes['mail'] === ['desk@example.com']
                && $mail->subject === 'Serial 12 cancelled for Sun 6 Dec — '.$appointment->reference
                && ! str_contains(implode(' ', $mail->introLines), 'Cough');
        });

        $this->get("/r/{$token}")->assertOk()->assertSee('This serial has been cancelled.')->assertDontSee('Cancel my serial');

        // A second cancel does nothing and emails nobody.
        $this->post("/r/{$token}", ['confirm' => '1']);
        Notification::assertSentTimes(AppointmentCancelledByPatient::class, 1);
    }

    public function test_links_stop_working_after_the_visit_or_once_seen(): void
    {
        $past = $this->confirmed(['preferred_date' => '2026-12-04']);
        $seen = $this->confirmed(['status' => AppointmentStatus::Completed]);

        foreach ([$past, $seen] as $appointment) {
            $token = $appointment->manageToken();
            $this->get("/r/{$token}")->assertOk()->assertSee('This link is no longer active.')->assertDontSee('Cancel my serial');
            $this->post("/r/{$token}", ['confirm' => '1'])->assertRedirect("/r/{$token}");
            $this->assertNotSame(AppointmentStatus::Cancelled, $appointment->fresh()->status);
        }

        $this->get('/r/abcdefghjk')->assertNotFound();
        $this->get('/r/SR-261205')->assertNotFound();
    }

    public function test_token_is_created_once(): void
    {
        $appointment = $this->confirmed();
        $other = AppointmentRequest::find($appointment->id);

        $token = $appointment->manageToken();
        $this->assertMatchesRegularExpression('/^[a-z0-9]{10}$/', $token);
        $this->assertSame($token, $other->manageToken(), 'a second copy of the model gets the same code');
        $this->assertSame($token, $appointment->fresh()->manage_token);
    }

    public function test_staff_see_patient_cancellations_and_counts(): void
    {
        $this->confirmed([
            'status' => AppointmentStatus::Cancelled,
            'cancelled_by_patient_at' => now(),
            'reminder_sms_sent_at' => now(),
            'serial_number' => 7,
            'reference' => null,
        ]);

        $this->actingAs(User::factory()->staff()->create());
        Livewire::test(DailySerialList::class, ['date' => '2026-12-06'])
            ->assertSee('Cancelled by the patient (reminder SMS link)')
            ->assertSee('serial 7');

        $report = new MonthlyReport(CarbonImmutable::parse('2026-12-01', 'Asia/Dhaka'));
        $this->assertSame(1, $report->requests()['Reminder SMS sent']);
        $this->assertSame(1, $report->requests()['Cancelled by patient (SMS link)']);
    }

    public function test_admin_can_switch_reminders_on_and_pick_the_time(): void
    {
        $this->settings(['sms_reminders_enabled' => false]);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ManageGeneralSettings::class)
            ->assertDontSee('Start sending at')
            ->set('data.sms_reminders_enabled', true)
            ->assertSee('Start sending at')
            ->set('data.sms_reminder_time', '20:00')
            ->call('save')
            ->assertHasNoErrors();

        $settings = app(GeneralSettings::class)->refresh();
        $this->assertTrue($settings->sms_reminders_enabled);
        $this->assertSame('20:00', $settings->sms_reminder_time);
    }

    public function test_requests_table_shows_sms_history_and_patient_cancellations(): void
    {
        // Regression: the SMS timestamp was not cast to a date, so the
        // tooltip crashed as soon as one confirmation SMS had gone out.
        $this->confirmed(['confirmation_sms_sent_at' => now()->subDay(), 'reminder_sms_sent_at' => now()]);
        $this->confirmed(['status' => AppointmentStatus::Cancelled, 'cancelled_by_patient_at' => now()]);

        $this->actingAs(User::factory()->staff()->create());
        Livewire::test(ListAppointmentRequests::class)
            ->assertOk()
            ->assertSee('by patient (SMS link)');
    }
}
