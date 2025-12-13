<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PiscinasController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas CRUD completas
Route::resource('piscinas', PiscinasController::class);
