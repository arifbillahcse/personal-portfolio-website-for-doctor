<?php

namespace App\Notifications;

use App\Filament\Resources\AppointmentRequestResource;
use App\Models\AppointmentRequest;
use App\Support\BangladeshPhone;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells reception staff that a patient asked for a serial on the website.
 *
 * Deliberately leaves out the patient's description of their problem:
 * email passes through third-party servers, so health details stay in
 * the admin panel behind a login.
 */
class NewAppointmentRequest extends Notification implements ShouldQueue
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
        $date = $a->preferred_date->format('l, j F Y');

        return (new MailMessage)
            ->subject("New serial request {$a->reference} — {$a->preferred_date->format('D j M')}")
            ->greeting('New serial request')
            ->line('A patient asked for a serial on the website. Please call to confirm.')
            ->line("**Reference:** {$a->reference}")
            ->line("**Patient:** {$a->patient_name}".($a->age ? ", {$a->age} y" : ''))
            ->line('**Phone:** '.BangladeshPhone::format($a->phone))
            ->line("**Preferred day:** {$date}")
            ->line('**Visit:** '.$a->visit_type->getLabel().' · page language: '.strtoupper($a->locale))
            ->action('Open in admin panel', AppointmentRequestResource::getUrl('edit', ['record' => $a], panel: 'admin'))
            ->line('The patient\'s description of the problem is only shown in the admin panel.')
            ->salutation('— '.config('app.name').' website');
    }
}
