<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\AppointmentRequestResource\Pages\CreateAppointmentRequest;
use App\Filament\Resources\AppointmentRequestResource\Pages\ListAppointmentRequests;
use App\Filament\Resources\ServiceResource\Pages\CreateService;
use App\Filament\Resources\ServiceResource\Pages\EditService;
use App\Filament\Resources\TestimonialResource\Pages\CreateTestimonial;
use App\Models\AppointmentRequest;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminFormsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public function test_admin_creates_a_bilingual_service(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateService::class)
            ->fillForm([
                'title.en' => 'Interstitial lung disease',
                'title.bn' => 'ইন্টারস্টিশিয়াল ফুসফুস রোগ',
                'summary.en' => 'Diagnosis and long-term care.',
                'slug' => 'interstitial-lung-disease',
                'icon' => 'lungs',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $service = Service::where('slug', 'interstitial-lung-disease')->firstOrFail();
        $this->assertSame('Interstitial lung disease', $service->getTranslation('title', 'en'));
        $this->assertSame('ইন্টারস্টিশিয়াল ফুসফুস রোগ', $service->getTranslation('title', 'bn'));
    }

    public function test_service_edit_form_loads_both_languages(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $service = Service::where('slug', 'asthma')->firstOrFail();

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
            ->assertSchemaStateSet([
                'title.en' => 'Asthma & breathlessness',
                'title.bn' => 'অ্যাজমা ও শ্বাসকষ্ট',
            ]);
    }

    public function test_english_text_is_required_but_bangla_is_optional(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateService::class)
            ->fillForm(['title.bn' => 'শুধু বাংলা', 'slug' => 'only-bangla', 'icon' => 'lungs'])
            ->call('create')
            ->assertHasFormErrors(['title.en' => 'required', 'summary.en' => 'required']);
    }

    public function test_review_cannot_be_published_without_consent_in_the_form(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateTestimonial::class)
            ->fillForm([
                'display_name' => 'R. U.',
                'body' => 'Sample',
                'locale' => 'bn',
                'source' => 'in_person',
                'consent_given' => false,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['is_published']);
    }

    public function test_staff_add_a_phone_booking_with_normalised_number(): void
    {
        $staff = User::factory()->staff()->create();
        $this->actingAs($staff);

        Livewire::test(CreateAppointmentRequest::class)
            ->fillForm([
                'patient_name' => 'Test Patient',
                'phone' => '+880 1712-345678',
                'visit_type' => 'new',
                'preferred_date' => now()->addDay()->toDateString(),
                'status' => 'pending',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $request = AppointmentRequest::firstOrFail();
        $this->assertSame('01712345678', $request->phone);
        $this->assertTrue($request->handler->is($staff));
    }

    public function test_confirm_action_sets_serial_and_status(): void
    {
        $this->actingAs(User::factory()->staff()->create());
        $request = AppointmentRequest::factory()->create();

        Livewire::test(ListAppointmentRequests::class)
            ->callTableAction('confirm', $request, data: ['serial_number' => 12])
            ->assertHasNoTableActionErrors();

        $request->refresh();
        $this->assertSame(AppointmentStatus::Confirmed, $request->status);
        $this->assertSame(12, $request->serial_number);
    }
}
