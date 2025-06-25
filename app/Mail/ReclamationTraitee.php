<?php

namespace App\Mail;

use App\Models\GestionReclamation\Formulaire;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReclamationTraitee extends Mailable
{
    use Queueable, SerializesModels;

    public $formulaire;

    public function __construct(Formulaire $formulaire)
    {
        $this->formulaire = $formulaire;
    }

    public function build()
    {
        return $this->view('emails.reclamation-traitee')
            ->subject('Votre réclamation a été traitée')
            ->with([
                'formulaire' => $this->formulaire,
            ]);
    }
}