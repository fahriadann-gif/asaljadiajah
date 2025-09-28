<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::prefix('service')->group(function () {
    Route::get('/movers', function () {
        return view('service.movers.movers');
    })->name('service.movers');

    Route::get('/records', function () {
        return view('service.records.records');
    })->name('service.records');
});
