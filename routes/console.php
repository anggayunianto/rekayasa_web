<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Menutup lowongan yang sudah melewati tanggal penutupan setiap hari.
Schedule::command('lowongan:tutup-kadaluarsa')->daily();
