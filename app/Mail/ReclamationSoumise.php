<?php

namespace App\Mail;

use App\Models\GestionReclamation\Formulaire;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReclamationSoumise extends Mailable
{
    use Queueable, SerializesModels;

    public $formulaire;
    public $pdfPath;
    public $reclamations;
    public $qrCodeBase64;

    public function __construct($formulaire, $pdfPath, $reclamations, $qrCodeBase64)
{
    $this->formulaire = $formulaire;
    $this->pdfPath = $pdfPath;
    $this->reclamations = $reclamations;
    $this->qrCodeBase64 = $qrCodeBase64;
}

    public function build()
{
    return $this->view('emails.reclamation-soumise')
        ->with([
            'formulaire' => $this->formulaire,
            'pdfPath' => $this->pdfPath,
            'reclamations' => $this->reclamations,
            'qrCodeBase64' => $this->qrCodeBase64,
        ])
        ->attach($this->pdfPath, [
            'as' => 'Formulaire_de_reclamation.pdf',
            'mime' => 'application/pdf',
        ]);
}
}