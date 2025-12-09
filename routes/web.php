<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lampu22Controller;

Route::get('/', function () {
    return view('welcome');
});

// =====================
// ROUTE KONTROL 6 LED
// =====================

// ON / OFF per LED
Route::get('/led/{id}/on',  [Lampu22Controller::class, 'on']);
Route::get('/led/{id}/off', [Lampu22Controller::class, 'off']);

// AUTO ALL LED
Route::get('/led/auto/on',  [Lampu22Controller::class, 'autoOn']);
Route::get('/led/auto/off', [Lampu22Controller::class, 'autoOff']);

// Cek status LED
Route::get('/led/status',   [Lampu22Controller::class, 'status']);

// Panel tampilan (opsional)
Route::get('/panel', function () {
    return view('led');
});
