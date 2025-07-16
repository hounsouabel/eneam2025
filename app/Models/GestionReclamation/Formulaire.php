<?php

namespace App\Models\GestionReclamation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GestionReclamation\Quittance;
use Illuminate\Database\Eloquent\SoftDeletes;

class Formulaire extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array
     */
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'date_delibaration',
        'date_demande',
        'type_reclamation',
        'matiere',
        'note_avant',
        'note_apres',
        'probleme',
        'decision_jury',
        'semestre_concerne',
        'annee',
        'classe',
        'statut',
        'is_publie',
        'qr_code_path', // Nouveau champ pour le QR code
        'qr_code_token', // Token unique pour le QR code
        'qr_code_data', // Données encodées dans le QR code
        'user_id',
        'etudiant_id',
        'deliberation_id',
        'slug',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Relation avec le modèle User.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Relation avec le modèle Deliberation.
     */
    public function deliberation()
    {
        return $this->belongsTo(\App\Models\Deliberation::class);
    }

    
    /**
     * Relation avec le modèle Etudiant.
     */
    public function etudiant()
    {
        return $this->belongsTo(\App\Models\Etudiant::class);
    }
}