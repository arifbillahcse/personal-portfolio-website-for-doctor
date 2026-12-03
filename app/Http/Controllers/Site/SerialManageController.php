<?php

namespace App\Http\Controllers\Site;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\AppointmentRequest;
use App\Notifications\AppointmentCancelledByPatient;
use App\Settings\GeneralSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

/**
 * The "can't come? cancel" link from the reminder SMS (/r/{token}).
 *
 * Shows only the serial number, day, time and chamber (never the name or
 * problem). Cancelling needs a POST with a ticked box, so link previews in
 * messaging apps and accidental taps cannot cancel a serial.
 */
class SerialManageController extends Controller
{
    public function show(string $token): View
    {
        return view('site.serial-manage', ['appointment' => $this->find($token)]);
    }

    public function cancel(Request $request, string $token): RedirectResponse
    {
        $appointment = $this->find($token);
        $url = localized_route('serial.manage', ['token' => $token]);

        if (! $appointment->isCancellableByPatient()) {
            return redirect($url);
        }

        $request->validate(['confirm' => ['accepted']], ['confirm.accepted' => __('site.serial_manage.err_confirm')]);

        $cancelled = DB::transaction(function () use ($appointment): bool {
            $fresh = AppointmentRequest::query()->lockForUpdate()->find($appointment->getKey());

            if (! $fresh?->isCancellableByPatient()) {
                return false;
            }

            $note = 'Cancelled by the patient from the reminder SMS link, '.now(config('site.timezone'))->format('j M Y, g:i A').'.';
            $fresh->update([
                'status' => AppointmentStatus::Cancelled,
                'cancelled_by_patient_at' => now(),
                'staff_notes' => trim(($fresh->staff_notes ? $fresh->staff_notes."\n" : '').$note),
            ]);

            return true;
        });

        if ($cancelled) {
            $emails = array_values(array_filter(app(GeneralSettings::class)->notification_emails));
            if ($emails !== []) {
                Notification::route('mail', $emails)->notify(new AppointmentCancelledByPatient($appointment->fresh()));
            }
        }

        return redirect($url)->with('cancelled', true);
    }

    private function find(string $token): AppointmentRequest
    {
        return AppointmentRequest::query()
            ->with('chamber')
            ->where('manage_token', $token)
            ->firstOrFail();
    }
}
