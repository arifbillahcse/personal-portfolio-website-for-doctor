<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\TestimonialSource;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_appointment_gets_a_readable_reference_and_pending_status(): void
    {
        $request = AppointmentRequest::factory()->create();

        $this->assertMatchesRegularExpression('/^SR-\d{6}-[A-HJ-NP-Z2-9]{4}$/', $request->reference);
        $this->assertSame(AppointmentStatus::Pending, $request->fresh()->status);
    }

    public function test_confirming_records_the_time(): void
    {
        $request = AppointmentRequest::factory()->create();
        $request->update(['status' => AppointmentStatus::Confirmed, 'serial_number' => 7]);

        $this->assertNotNull($request->fresh()->confirmed_at);
    }

    public function test_only_closed_requests_past_retention_are_pruned(): void
    {
        config(['site.appointments.retention_days' => 30]);

        $oldClosed = AppointmentRequest::factory()->create(['status' => AppointmentStatus::Completed]);
        $oldPending = AppointmentRequest::factory()->create();
        $recentClosed = AppointmentRequest::factory()->create(['status' => AppointmentStatus::Cancelled]);
        AppointmentRequest::whereKey([$oldClosed->id, $oldPending->id])->toBase()->update(['updated_at' => now()->subDays(40)]);

        $this->artisan('model:prune', ['--model' => [AppointmentRequest::class]])->assertSuccessful();

        $this->assertModelMissing($oldClosed);
        $this->assertModelExists($oldPending);
        $this->assertModelExists($recentClosed);
    }

    public function test_only_admins_may_delete_appointment_requests(): void
    {
        $request = AppointmentRequest::factory()->create();

        $this->assertFalse(User::factory()->staff()->create()->can('delete', $request));
        $this->assertTrue(User::factory()->admin()->create()->can('delete', $request));
    }

    public function test_review_without_consent_can_never_be_published(): void
    {
        $review = Testimonial::create([
            'display_name' => 'R. U.',
            'body' => 'Sample',
            'source' => TestimonialSource::InPerson,
            'consent_given' => false,
            'is_published' => true,
        ]);

        $this->assertFalse($review->fresh()->is_published);

        $review->update(['consent_given' => true, 'is_published' => true]);
        $this->assertTrue($review->fresh()->is_published);
    }

    public function test_chamber_opening_hours_use_dhaka_time(): void
    {
        $this->seed(DatabaseSeeder::class);
        $chamber = Chamber::firstOrFail();
        $dhaka = fn (string $t) => Carbon::parse($t, 'Asia/Dhaka');

        // 2026-12-05 is a Saturday, 2026-12-04 a Friday.
        $this->assertTrue($chamber->isOpenAt($dhaka('2026-12-05 16:30')));
        $this->assertFalse($chamber->isOpenAt($dhaka('2026-12-05 15:59')));
        $this->assertFalse($chamber->isOpenAt($dhaka('2026-12-05 21:00')));
        $this->assertFalse($chamber->isOpenAt($dhaka('2026-12-04 18:00')));
        // 12:00 UTC = 18:00 in Dhaka.
        $this->assertTrue($chamber->isOpenAt(Carbon::parse('2026-12-06 12:00', 'UTC')));
    }
}
