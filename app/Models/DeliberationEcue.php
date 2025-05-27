<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliberationEcue extends Model
{
    use HasFactory;

    protected $table = 'deliberation_ecues';

    protected $fillable = [
        'deliberation_ue_id',
        'nom',
        'code_ecue', // Code de l'ECUE tel qu'il apparait dans le fichier
        'moyenne', // La moyenne obtenue pour cette ECUE dans le cadre de la délibération
        // Ajoutez d'autres champs si nécessaire
    ];

    /**
     * L'UE de délibération à laquelle cette ECUE est rattachée.
     */
    public function deliberationUe()
    {
        return $this->belongsTo(DeliberationUe::class);
    }
}
