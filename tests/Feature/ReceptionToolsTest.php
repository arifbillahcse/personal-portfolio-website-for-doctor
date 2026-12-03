<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Filament\Pages\DailySerialList;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class ReceptionToolsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-03 10:00', 'Asia/Dhaka'));
        RateLimiter::clear('ss:127.0.0.1');
    }

    private function request(array $attributes = []): AppointmentRequest
    {
        return AppointmentRequest::factory()->create([
            'chamber_id' => Chamber::first()->id,
            'phone' => '01712345678',
            'preferred_date' => '2026-12-05',
            'patient_name' => 'Rahim Uddin',
            'problem' => 'Private symptom text',
            ...$attributes,
        ]);
    }

    // --- Check my serial -------------------------------------------------

    public function test_patient_sees_confirmed_serial_with_date_and_time(): void
    {
        $r = $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 14]);

        $this->post('/serial-status', ['reference' => strtolower($r->reference), 'phone' => '+880 1712-345678'])
            ->assertOk()
            ->assertSee('Confirmed — your serial number is 14.')
            ->assertSee('Saturday, 5 December 2026')
            ->assertSee('from 4 PM')
            ->assertSee('Room 610 (Lift 5)')
            ->assertDontSee('Rahim Uddin')
            ->assertDontSee('Private symptom text')
            // A status check must not be counted as a new serial request in analytics.
            ->assertDontSee('data-success', false)
            ->assertSee('data-focus', false);
    }

    public function test_bangla_status_page_uses_bangla_digits(): void
    {
        $r = $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 14, 'locale' => 'bn']);

        $this->post('/bn/serial-status', ['reference' => $r->reference, 'phone' => '০১৭১২৩৪৫৬৭৮'])
            ->assertOk()
            ->assertSee('নিশ্চিত — আপনার সিরিয়াল নম্বর ১৪।')
            ->assertSee('বিকাল ৪টা থেকে');
    }

    public function test_pending_and_closed_requests_explain_what_happens_next(): void
    {
        $pending = $this->request();
        $this->post('/serial-status', ['reference' => $pending->reference, 'phone' => '01712345678'])
            ->assertSee('Request received — our team will call you to confirm your serial.');

        $cancelled = $this->request(['status' => AppointmentStatus::Cancelled, 'phone' => '01812345678']);
        $this->post('/serial-status', ['reference' => $cancelled->reference, 'phone' => '01812345678'])
            ->assertSee('This request is closed.');
    }

    public function test_reference_alone_is_not_enough(): void
    {
        $r = $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 3]);

        $this->post('/serial-status', ['reference' => $r->reference, 'phone' => '01999999999'])
            ->assertOk()
            ->assertSee('No request was found for this reference and mobile number.')
            ->assertDontSee('your serial number is');
    }

    public function test_invalid_input_and_rate_limit(): void
    {
        $this->from('/serial-status')->post('/serial-status', ['reference' => 'hello', 'phone' => '123'])
            ->assertSessionHasErrors(['reference', 'phone']);

        foreach (range(1, 9) as $i) {
            $this->post('/serial-status', ['reference' => 'SR-261203-AAAA', 'phone' => '01712345678']);
        }
        $this->from('/serial-status')->post('/serial-status', ['reference' => 'SR-261203-AAAA', 'phone' => '01712345678'])
            ->assertSessionHasErrors(['reference' => 'Too many requests. Please call the chamber instead.']);
    }

    public function test_confirmation_screen_links_to_the_status_page(): void
    {
        $response = $this->post('/appointment', [
            'patient_name' => 'Rahim', 'phone' => '01712345678', 'preferred_date' => '2026-12-05', 'visit_type' => 'new',
        ]);
        $reference = AppointmentRequest::sole()->reference;

        $this->followRedirects($response)->assertSee(url('/serial-status').'?ref='.$reference, false);
        $this->get('/serial-status?ref='.$reference)->assertSee('value="'.$reference.'"', false)->assertSee('noindex', false);
    }

    // --- Daily serial list ------------------------------------------------

    public function test_daily_list_shows_confirmed_patients_in_serial_order(): void
    {
        $this->actingAs(User::factory()->staff()->create());
        $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 7, 'patient_name' => 'Seventh Patient']);
        $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 2, 'patient_name' => 'Second Patient']);
        $this->request(['status' => AppointmentStatus::Completed, 'serial_number' => 1, 'patient_name' => 'First Patient']);
        $this->request(['patient_name' => 'Still Pending']);
        $this->request(['status' => AppointmentStatus::Confirmed, 'serial_number' => 1, 'patient_name' => 'Other Day', 'preferred_date' => '2026-12-06']);

        Livewire::test(DailySerialList::class, ['date' => '2026-12-05'])
            ->assertSeeInOrder(['First Patient', 'Second Patient', 'Seventh Patient'])
            ->assertDontSee('Still Pending')
            ->assertDontSee('Other Day')
            ->assertSee('1 request(s) for this day are still')
            ->call('nextDay')
            ->assertSee('Other Day')
            ->assertSet('date', '2026-12-06');
    }

    public function test_daily_list_knows_closed_days_and_is_open_to_staff(): void
    {
        $this->actingAs(User::factory()->staff()->create());

        Livewire::test(DailySerialList::class, ['date' => '2026-12-04']) // Friday
            ->assertSee('The chamber is closed on this day');

        $this->get('/admin/daily-serial-list')->assertOk();
        auth()->logout();
        $this->get('/admin/daily-serial-list')->assertRedirect('/admin/login');
    }
}
