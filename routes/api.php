<?php

declare(strict_types=1);

use App\Interfaces\Http\Controllers\Api\JokeRecordController;
use App\Interfaces\Http\Controllers\Api\TrackVisitController;
use Illuminate\Support\Facades\Route;

Route::get('/records', [JokeRecordController::class, 'index']);

Route::post('/track', [TrackVisitController::class, 'store'])
    ->middleware('throttle:120,1');
