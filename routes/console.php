<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Daily percentage earnings
|--------------------------------------------------------------------------
| Every 24 hours, each user's main wallet balance is multiplied by their
| assigned percentage rate and the result is added to the same wallet.
*/
Schedule::command('wallet:apply-daily-percentage')->daily();
