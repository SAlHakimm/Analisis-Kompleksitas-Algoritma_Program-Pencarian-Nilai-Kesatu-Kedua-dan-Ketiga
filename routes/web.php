<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlgorithmController;

Route::get('/algorithm', [AlgorithmController::class, 'index']);
Route::post('/algorithm', [AlgorithmController::class, 'process'])->name('algorithm.process');
;


Route::get('/', function () {
    return view('welcome');
});
