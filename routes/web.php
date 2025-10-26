<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::resource('users', UserController::class);

Route::get('/calculate-distance', function () {
    return view('calculate-distance');
})->name('calculate.distance');

Route::post('/calculate-distance', [UserController::class, 'calculateDistance'])->name('calculate.distance');

Route::get('/export', [UserController::class, 'export'])->name('users.export');

Route::get('/audio', function () {
    return view('audio-length');
})->name('audio');

Route::post('/audio', [UserController::class, 'audioLength'])->name('audio.length');
