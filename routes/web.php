<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PresenceController;
use App\Http\Controllers\WEB\DepartementController;
use App\Http\Controllers\SuiviPresences\QrCodeController;

Route::prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('app.index');
    });
    Route::resources([
        'departements' => DepartementController::class,
    ]);

    // Présences
    Route::resource('presences', PresenceController::class);
    Route::get('qr-code', [QrCodeController::class, 'form'])->name('qrCode.form');
   //QR CODE
    Route::get('/form', [QrCodeController::class, 'form'])->name('qrCode.form');
    Route::post('/generer', [QrCodeController::class, 'generer'])->name('qrCode.generer');
    Route::get('/telecharger/{filename}', [QrCodeController::class, 'telecharger'])->name('qrCode.telecharger');
    // Route pour télécharger le CSV des présences
    Route::get('presences/exportCSV', [PresenceController::class, 'exportCSV'])->name('presences.exportCSV');
    Route::get('presences/{id}/qr-code', [QrCodeController::class, 'generateQrCode'])->name('presences.qrCode');


});
