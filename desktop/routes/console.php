<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // N'oublie pas cet import !

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Ajoute ta planification ici
Schedule::command('app:fetch-weather')->dailyAt('03:50');
Schedule::command('app:calcul-bilan')->dailyAt('04:00');
