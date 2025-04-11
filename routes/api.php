<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ContratController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/gestioncontrat')->group(function () {

  Route::get('/contrats/show',[ContratController::class,'index'])->name('contrats.index');
  Route::get('users/show',[UserController::class,'index'])->name('contrats.show');
});


