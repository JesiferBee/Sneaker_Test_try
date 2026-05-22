<?php

use App\Http\Controllers\SneakerProductController;

Route::get('/', [SneakerProductController::class, 'index'])->name('sneakers.index');
Route::get('/sneakers/{slug}', [SneakerProductController::class, 'show'])->name('sneakers.show');