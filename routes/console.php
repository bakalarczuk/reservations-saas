<?php

use App\Jobs\MarkNoShowReservations;
use App\Jobs\MarkPastDueSubscriptions;
use App\Jobs\RenewSubscriptions;
use App\Jobs\SendDailyReminders;
use App\Jobs\SendReconfirmationEmails;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new SendDailyReminders)->dailyAt('10:00');
Schedule::job(new MarkNoShowReservations)->hourly();
Schedule::job(new SendReconfirmationEmails)->everyFifteenMinutes();

// Subskrypcje i faktury
Schedule::job(new RenewSubscriptions)->dailyAt('00:05');
Schedule::job(new MarkPastDueSubscriptions)->dailyAt('06:00');
