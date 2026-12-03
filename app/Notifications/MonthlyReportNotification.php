<?php

namespace App\Notifications;

use App\Support\MonthlyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class MonthlyReportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, int|string>  $requests
     * @param  array<string, int>  $content
     * @param  array<string, int>  $days
     */
    public function __construct(
        public string $label,
        public array $requests,
        public array $content,
        public array $days,
    ) {}

    public static function from(MonthlyReport $report): self
    {
        return new self($report->label(), $report->requests(), $report->content(), $report->busiestDays());
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Simple HTML table (email clients do not render Markdown tables inside lines).
        $table = fn (array $rows) => new HtmlString(
            '<table width="100%" cellpadding="6" style="border-collapse:collapse;margin:4px 0 18px">'
            .collect($rows)->map(fn ($v, $k) => '<tr><td style="border-bottom:1px solid #D6E2EC;color:#14263A">'.e($k)
                .'</td><td align="right" style="border-bottom:1px solid #D6E2EC;font-weight:600;color:#083D73">'.e((string) $v).'</td></tr>')->implode('')
            .'</table>'
        );

        $mail = (new MailMessage)
            ->subject("Website report — {$this->label}")
            ->greeting("Website report for {$this->label}")
            ->line('**Serial requests**')
            ->line($table($this->requests))
            ->line('**Content**')
            ->line($table($this->content));

        if ($this->days !== []) {
            $mail->line('**Most requested days**')->line($table(array_slice($this->days, 0, 3, true)));
        }

        return $mail
            ->line('Visitor numbers and search performance are in Google Analytics and Google Search Console.')
            ->salutation('— '.config('app.name').' website');
    }
}
