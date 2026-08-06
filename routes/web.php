<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Manggala\Spotlight\Http\Controllers\SpotlightController;

Route::middleware(['web', 'auth'])->prefix('spotlight')->group(function () {
    Route::post('/query', [SpotlightController::class, 'query'])->name('spotlight.query');
    Route::post('/execute/{id}', [SpotlightController::class, 'execute'])->name('spotlight.execute');
});
