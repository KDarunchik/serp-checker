<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SerpController;

Route::get('/', [SerpController::class, 'index'])->name('home');

Route::get('/locations', [LocationController::class, 'search']);

Route::post('/check', [SerpController::class, 'check'])->name('serp.check');
