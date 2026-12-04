<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Models\AppointmentRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AppointmentFormTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        // Thursday morning in Dhaka. Friday 2026-12-04 is closed.
        $this->travelTo(Carbon::parse('2026-12-03 10:00', 'Asia/Dhaka'));
        RateLimiter::clear('ip:127.0.0.1');
    }

    /** @return array<string, mixed> */
    private function valid(array $overrides = []): array
    {
        return [
            'patient_name' => 'Rahim Uddin',
            'phone' => '+880 1712-345678',
            'age' => '৪৫',
            'gender' => 'male',
            'preferred_date' => '2026-12-05',
            'visit_type' => 'new',
            'problem' => 'Cough for three weeks',
            ...$overrides,
        ];
    }

    public function test_valid_request_is_saved_and_confirmed_on_screen(): void
    {
        $response = $this->post('/appointment', $this->valid());

        $response->assertRedirect(url('/appointment').'#request');
        $request = AppointmentRequest::sole();
        $this->assertSame('01712345678', $request->phone);
        $this->assertSame(45, $request->age);
        $this->assertSame(AppointmentStatus::Pending, $request->status);
        $this->assertSame('en', $request->locale);
        $this->assertNotNull($request->chamber_id);

        $this->followRedirects($response)->assertSee('Request received')->assertSee($request->reference);
    }

    public function test_bangla_page_stores_bangla_locale_and_shows_bangla_errors(): void
    {
        $this->post('/bn/appointment', $this->valid())->assertRedirect(url('/bn/appointment').'#request');
        $this->assertSame('bn', AppointmentRequest::sole()->locale);

        $this->from('/bn/appointment')->post('/bn/appointment', $this->valid(['phone' => '12345']))
            ->assertSessionHasErrors(['phone' => 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।']);
    }

    public function test_invalid_input_is_rejected_with_clear_messages(): void
    {
        $this->from('/appointment')->post('/appointment', $this->valid([
            'patient_name' => '',
            'phone' => '01212345678',
            'preferred_date' => '2026-12-04', // Friday
        ]))->assertSessionHasErrors([
            'patient_name' => 'Please enter the patient’s name.',
            'phone' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
            'preferred_date' => 'The chamber is closed on that day. Please pick another day.',
        ]);

        $this->post('/appointment', $this->valid(['preferred_date' => '2026-12-01']))->assertSessionHasErrors(['preferred_date' => 'Please choose today or a later date.']);
        $this->post('/appointment', $this->valid(['preferred_date' => '2027-02-01']))->assertSessionHasErrors('preferred_date');
        $this->assertDatabaseCount('appointment_requests', 0);
    }

    public function test_duplicate_submission_returns_the_same_request(): void
    {
        $this->post('/appointment', $this->valid());
        $this->post('/appointment', $this->valid(['phone' => '01712345678']));

        $this->assertDatabaseCount('appointment_requests', 1);
    }

    public function test_honeypot_submissions_look_successful_but_are_not_saved(): void
    {
        $this->post('/appointment', $this->valid(['website' => 'http://spam.example']))
            ->assertRedirect()
            ->assertSessionHas('appointment');

        $this->assertDatabaseCount('appointment_requests', 0);
    }

    public function test_requests_are_rate_limited_per_ip(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/appointment', $this->valid(['phone' => '0171234567'.$i]))->assertSessionHasNoErrors();
        }

        $this->from('/appointment')->post('/appointment', $this->valid(['phone' => '01812345678']))
            ->assertSessionHasErrors(['form' => 'Too many requests. Please call the chamber instead.']);
        $this->assertDatabaseCount('appointment_requests', 5);
    }

    public function test_form_requires_a_csrf_token_outside_tests(): void
    {
        // Laravel skips CSRF checks in tests; make sure the form at least renders one.
        $this->get('/appointment')->assertSee('name="_token"', false)->assertSee('name="website"', false);
    }

    public function test_appointment_page_opens_on_the_form(): void
    {
        $html = $this->get('/appointment')->assertOk()->getContent();

        $this->assertStringNotContainsString('class="page-hero"', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('class="appointment is-page"', $html);
        $this->assertLessThan(strpos($html, 'class="appt-phones"'), strpos($html, '<h1'));
        $this->assertStringContainsString('"BreadcrumbList"', $html);

        // Elsewhere the section keeps its h2 under the page's own heading.
        $this->get('/')->assertSee('class="appointment"', false)->assertDontSee('appointment is-page', false);
    }
}
