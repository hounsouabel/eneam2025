<?php

namespace App\Mail;

use App\Models\Etudiant;
use App\Models\Deliberation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliberationCreated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $etudiant;
    public $deliberation;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Etudiant  $etudiant
     * @param  \App\Models\Deliberation  $deliberation
     * @return void
     */
    public function __construct(Etudiant $etudiant, Deliberation $deliberation)
    {
        $this->etudiant = $etudiant;
        $this->deliberation = $deliberation;
    }

    /**
     * Build the message.
     *
     * @return $this
     */    public function build()
    {
        return $this->view('emails.deliberation-created')
                    ->subject('Résultats publiés - ' . $this->deliberation->nom)
                    ->with([
                        'etudiant' => $this->etudiant,
                        'deliberation' => $this->deliberation,
                    ]);
    }
}