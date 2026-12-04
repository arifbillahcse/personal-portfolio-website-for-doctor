<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\VisitType;
use App\Models\Chamber;
use App\Rules\Turnstile;
use App\Support\BangladeshPhone;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Back to the form itself, wherever it was sent from (the home page has it too), with the errors in view. */
    protected function getRedirectUrl(): string
    {
        return strtok(parent::getRedirectUrl(), '#').'#serial-form';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'patient_name' => trim((string) $this->input('patient_name')),
            'phone' => BangladeshPhone::normalize((string) $this->input('phone')) ?? $this->input('phone'),
            // Accept Bangla digits in the age field too.
            'age' => $this->filled('age') ? strtr((string) $this->input('age'), array_flip(['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'])) : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $today = CarbonImmutable::now(config('site.timezone'))->startOfDay();
        $maxDays = (int) config('site.appointments.max_days_ahead');

        return [
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
            'age' => ['nullable', 'integer', 'between:0,120'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'visit_type' => ['required', Rule::enum(VisitType::class)],
            'chamber_id' => ['nullable', 'integer', Rule::exists('chambers', 'id')->where('is_published', true)],
            'preferred_date' => [
                'required', 'date_format:Y-m-d',
                'after_or_equal:'.$today->toDateString(),
                'before_or_equal:'.$today->addDays($maxDays)->toDateString(),
                function (string $attribute, mixed $value, Closure $fail): void {
                    $weekday = CarbonImmutable::parse($value)->dayOfWeek;
                    $chamber = $this->chamber();
                    $closed = $chamber
                        ? ! $chamber->isOpenOn($weekday)
                        : in_array($weekday, config('site.appointments.closed_weekdays'), true);

                    if ($closed) {
                        $fail(__('site.form.err_closed'));
                    }
                },
            ],
            'problem' => ['nullable', 'string', 'max:1000'],
            ...(Turnstile::enabled() ? ['cf-turnstile-response' => ['required', 'string', new Turnstile($this->ip())]] : []),
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'patient_name.*' => __('site.form.err_name'),
            'phone.*' => __('site.form.err_phone'),
            'age.*' => __('site.form.err_age'),
            'preferred_date.required' => __('site.form.err_date'),
            'preferred_date.date_format' => __('site.form.err_date'),
            'preferred_date.after_or_equal' => __('site.form.err_past'),
            'preferred_date.before_or_equal' => __('site.form.err_far', ['days' => local_digits(config('site.appointments.max_days_ahead'))]),
            'cf-turnstile-response.required' => __('site.form.err_captcha'),
            'cf-turnstile-response.string' => __('site.form.err_captcha'),
            'problem.max' => __('site.form.err_problem', ['max' => local_digits(1000)]),
        ];
    }

    public function chamber(): ?Chamber
    {
        return $this->filled('chamber_id')
            ? Chamber::published()->find($this->integer('chamber_id'))
            : Chamber::published()->ordered()->first();
    }
}
