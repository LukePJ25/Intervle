<?php

use App\Http\Controllers\GameController;

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/easy/today');
Route::redirect('/today', '/easy/today');

Route::get('/{difficulty}/{date}', [GameController::class, 'show']);

Route::post('/{difficulty}/{date}/submit', [GameController::class, 'submit']);
