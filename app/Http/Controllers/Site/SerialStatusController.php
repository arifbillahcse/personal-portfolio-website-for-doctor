<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AppointmentRequest;
use App\Support\BangladeshPhone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * "Check my serial": a patient enters the reference from their request and
 * their mobile number and sees the status, serial number, day and time.
 *
 * Both values must match, lookups are rate-limited, and the page never
 * shows the name, age or problem — only what is needed to come on time.
 * POST (not GET) so phone numbers do not end up in URLs or server logs.
 */
class SerialStatusController extends Controller
{
    public function show(Request $request): View
    {
        return view('site.serial-status', ['reference' => (string) $request->query('ref', '')]);
    }

    public function lookup(Request $request): View|RedirectResponse
    {
        $reference = Str::upper(preg_replace('/\s+/', '', (string) $request->input('reference')));
        $phone = BangladeshPhone::normalize((string) $request->input('phone'));

        $request->merge(['reference' => $reference]);
        $request->validate([
            'reference' => ['required', 'regex:/^SR-\d{6}-[A-Z0-9]{4}$/'],
            'phone' => ['required', function (string $attribute, mixed $value, \Closure $fail): void {
                if (BangladeshPhone::normalize((string) $value) === null) {
                    $fail(__('site.form.err_phone'));
                }
            }],
        ], [
            'reference.*' => __('site.serial_status.err_reference'),
            'phone.*' => __('site.form.err_phone'),
        ]);

        if ($phone === null) {
            return back()->withInput()->withErrors(['phone' => __('site.form.err_phone')]);
        }

        $appointment = AppointmentRequest::query()
            ->with('chamber')
            ->where('reference', $reference)
            ->where('phone', $phone)
            ->first();

        return view('site.serial-status', [
            'reference' => $reference,
            'result' => $appointment,
            'notFound' => $appointment === null,
        ]);
    }
}
