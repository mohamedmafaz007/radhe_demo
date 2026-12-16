<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule the coupon expiration command to run daily at midnight
Schedule::command('coupons:expire-reached-limits')->daily();

// Send Chit Fund monthly installment WhatsApp reminders every morning at 09:00 AM IST
Schedule::command('chit:send-monthly-reminders')
    ->dailyAt('09:00')
    ->timezone('Asia/Kolkata')
    ->withoutOverlapping();
