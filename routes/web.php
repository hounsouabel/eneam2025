<?php

use App\Models\Departement;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartementController;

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

Route::get('/login', function () {
    return view('welcome');
})->name('login');
