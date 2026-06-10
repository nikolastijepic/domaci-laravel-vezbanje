<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ocene', [\App\Http\Controllers\OceneController::class, 'index'] );

Route::get('//dodaj-ocenu', [\App\Http\Controllers\OceneController::class, 'create'] );

Route::post('/dodaj-ocenu', [\App\Http\Controllers\OceneController::class, 'dodajOcenu']);
