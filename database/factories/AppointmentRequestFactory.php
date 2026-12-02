<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Enums\VisitType;
use App\Models\AppointmentRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AppointmentRequest>
 */
class AppointmentRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_name' => fake()->name(),
            'phone' => '017'.fake()->numerify('########'),
            'age' => fake()->numberBetween(5, 85),
            'preferred_date' => now()->addDays(fake()->numberBetween(1, 10))->toDateString(),
            'visit_type' => VisitType::New,
            'status' => AppointmentStatus::Pending,
            'locale' => 'bn',
        ];
    }
}
