<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliberationStudentNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'resultat_id',
        'deliberation_ecue_id',
        'note',
    ];

    /**
     * Récupère le résultat auquel cette note est associée.
     */
    public function resultat()
    {
        return $this->belongsTo(Resultat::class);
    }

    /**
     * Récupère l'ECUE de délibération pour laquelle cette note a été attribuée.
     */
    public function deliberationEcue()
    {
        return $this->belongsTo(DeliberationEcue::class);
    }
}
