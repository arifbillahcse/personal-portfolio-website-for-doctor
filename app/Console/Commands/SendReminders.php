<?php

namespace App\Console\Commands;

use App\Actions\SendAppointmentReminders;
use Illuminate\Console\Command;

class SendReminders extends Command
{
    protected $signature = 'site:send-reminders {--dry-run : List who would be texted, without sending}';

    protected $description = 'Text confirmed patients a reminder the evening before their visit';

    public function handle(SendAppointmentReminders $reminders): int
    {
        if ($this->option('dry-run')) {
            $due = $reminders->due();

            $this->line('Reminders are '.($reminders->enabled() ? 'on' : 'off').'; the sending window is '.($reminders->windowOpen() ? 'open' : 'closed').' now.');
            $this->line("{$due->count()} patient(s) for tomorrow have not had a reminder yet.");

            foreach ($due as $appointment) {
                $this->newLine();
                $this->line("{$appointment->reference} · serial {$appointment->serial_number}");
                $this->line('  '.$reminders->message($appointment));
            }

            return self::SUCCESS;
        }

        $queued = $reminders->handle();
        $this->info("{$queued} reminder SMS queued.");

        return self::SUCCESS;
    }
}
