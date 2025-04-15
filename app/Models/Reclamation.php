<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Reclamation
 * 
 * @property int $id
 * @property int $user_id
 * @property int $formulaire_id
 * @property string $statut
 * 
 * @property User $user
 * @property Formulaire $formulaire
 *
 * @package App\Models
 */
class Reclamation extends Model
{
    protected $table = 'reclamations';

    public $incrementing = true; // Désormais, la clé primaire est une colonne auto-incrémentée
    public $timestamps = false;

    protected $casts = [
        'id' => 'int',
        'user_id' => 'int',
        'formulaire_id' => 'int'
    ];

    protected $fillable = [
        'user_id',
        'formulaire_id',
        'statut' // Ajout de la colonne statut dans les attributs modifiables
    ];

    /**
     * Les valeurs possibles pour la colonne statut.
     */
    public const STATUTS = [
        'EN_COURS' => 'en cours de révision',
        'ACCEPTEE' => 'acceptée',
        'REFUSEE' => 'refusée',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class);
    }
}