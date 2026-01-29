<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\SousZoneController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\CapteurController; 

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('accueil');
    Route::get('/profil', function () {
        return view('auth.profil');
    })->name('profil');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/zones', [ZoneController::class, 'index'])->name('zones.index');
    Route::get('/zones/create', [ZoneController::class, 'create'])->name('zones.create');
    Route::get('/zones/select-position', [ZoneController::class, 'selectPosition'])->name('zones.select-position');
    Route::post('/zones', [ZoneController::class, 'store'])->name('zones.store');
    Route::get('/zones/{zone}', [ZoneController::class, 'show'])->name('zones.show');
    Route::get('/zones/{zone}/edit', [ZoneController::class, 'edit'])->name('zones.edit');
    Route::put('/zones/{zone}', [ZoneController::class, 'update'])->name('zones.update');
    Route::delete('/zones/{zone}', [ZoneController::class, 'destroy'])->name('zones.destroy');

    Route::get('/zones/{zone}/sous-zones/create', [SousZoneController::class, 'create'])->name('sous-zones.create');
    Route::get('/zones/{zone}/sous-zones/map', [SousZoneController::class, 'selectPosition'])->name('sous-zones.map');
    Route::post('/zones/{zone}/sous-zones', [SousZoneController::class, 'store'])->name('sous-zones.store');
    Route::get('/sous-zones/{sousZone}', [SousZoneController::class, 'show'])->name('sous-zones.show');
    Route::get('/sous-zones/{sousZone}/edit', [SousZoneController::class, 'edit'])->name('sous-zones.edit');
    Route::put('/sous-zones/{sousZone}', [SousZoneController::class, 'update'])->name('sous-zones.update');
    Route::delete('/sous-zones/{sousZone}', [SousZoneController::class, 'destroy'])->name('sous-zones.destroy');

    Route::resource('stations', StationController::class);
    Route::get('stations/select-position/{sousZoneId}', [StationController::class, 'selectPosition'])->name('stations.select-position');

    Route::resource('capteurs', CapteurController::class);
    Route::post('/capteurs/{capteur}/associer', [CapteurController::class, 'associerStations'])->name('capteurs.associer');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
