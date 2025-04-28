<?php

use App\Http\Controllers\WEB\DepartementController;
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
});