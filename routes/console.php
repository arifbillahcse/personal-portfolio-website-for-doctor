<?php

use Illuminate\Support\Facades\Schedule;

// Deletes closed appointment requests older than the retention window
// (config/site.php → appointments.retention_days). Patient data minimisation.
Schedule::command('model:prune')->dailyAt('03:15');
