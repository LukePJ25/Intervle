<?php

use App\Http\Controllers\GameController;

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/today');

Route::get('/{date}', [GameController::class, 'show']);

Route::post('/{date}/submit', [GameController::class, 'submit']);
