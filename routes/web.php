<?php

use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\GestionReclamations\FormulaireController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('app.index');
    });
    Route::resources([
        'departements' => DepartementController::class,
    ]);
    Route::resources([
        'formulaires' => FormulaireController::class,
    ]);
});