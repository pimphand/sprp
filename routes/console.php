<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Menjalankan perintah pembuatan tagihan SPP setiap bulan pada tanggal 1 jam 1 pagi.
Schedule::command('bills:generate-monthly')->monthlyOn(1, '01:00');