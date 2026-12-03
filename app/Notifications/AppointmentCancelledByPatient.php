<?php

namespace App\Notifications;

use App\Filament\Pages\DailySerialList;
use App\Models\AppointmentRequest;
use App\Support\BangladeshPhone;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells reception that a patient cancelled from the reminder SMS link, so
 * the serial can be given to someone else. No health details, as with
 * NewAppointmentRequest.
 */
class AppointmentCancelledByPatient extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AppointmentRequest $appointment)
    {
        $this->afterCommit();
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $a = $this->appointment;
        $day = $a->preferred_date->format('D j M');

        return (new MailMessage)
            ->subject("Serial {$a->serial_number} cancelled for {$day} — {$a->reference}")
            ->greeting('A patient cancelled')
            ->line('The patient used the link in the reminder SMS to cancel. The serial is free for someone else.')
            ->line("**Serial:** {$a->serial_number} on ".$a->preferred_date->format('l, j F Y'))
            ->line("**Reference:** {$a->reference}")
            ->line("**Patient:** {$a->patient_name}")
            ->line('**Phone:** '.BangladeshPhone::format($a->phone))
            ->action('Open the daily serial list', DailySerialList::getUrl(['date' => $a->preferred_date->toDateString()], panel: 'admin'))
            ->salutation('— '.config('app.name').' website');
    }
}
