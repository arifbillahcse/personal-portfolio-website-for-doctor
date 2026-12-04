<?php

namespace App\Http\Controllers\Site;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Notifications\NewAppointmentRequest;
use App\Settings\GeneralSettings;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function create(): View
    {
        return view('site.appointment', [
            'chambers' => Chamber::published()->ordered()->get(),
        ]);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $back = Locales::route('appointment').'#serial-form';

        // Honeypot: real visitors never see or fill this field. Bots get the
        // normal success screen so they learn nothing, but nothing is saved.
        if ($request->filled('website')) {
            return redirect($back)->with('appointment', ['reference' => 'SR-'.Str::upper(Str::random(8)), 'phone' => $request->input('phone')]);
        }

        $data = $request->safe()->except(['cf-turnstile-response']);
        $chamber = $request->chamber();

        // A double-click or a resubmission should not create a second
        // request for the same patient and day.
        $existing = AppointmentRequest::query()
            ->where('phone', $data['phone'])
            ->whereDate('preferred_date', $data['preferred_date'])
            ->where('status', AppointmentStatus::Pending)
            ->first();

        $appointment = $existing ?? AppointmentRequest::create([
            ...$data,
            'chamber_id' => $chamber?->id,
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]);

        if (! $existing) {
            $this->notifyStaff($appointment);
        }

        return redirect($back)->with('appointment', [
            'reference' => $appointment->reference,
            'phone' => $appointment->phone,
        ]);
    }

    private function notifyStaff(AppointmentRequest $appointment): void
    {
        $emails = array_values(array_filter(app(GeneralSettings::class)->notification_emails));

        if ($emails !== []) {
            Notification::route('mail', $emails)->notify(new NewAppointmentRequest($appointment));
        }
    }
}
