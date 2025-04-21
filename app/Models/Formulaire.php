<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Formulaire
 * 
 * @property int $id
 * @property Carbon|null $date_deliberation
 * @property Carbon|null $date_demande
 * @property string|null $type_reclamation
 * @property string|null $semestre_concerne
 * @property string|null $probleme
 * @property string|null $decision_jury
 * @property string|null $nom_president
 * @property int|null $user_id
 * @property int|null $deliberation_id
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $user
 * @property Deliberation $deliberation
 * @property Collection|Reclamation[] $reclamations
 *
 * @package App\Models
 */
class Formulaire extends Model
{
    use SoftDeletes;

    protected $table = 'formulaires';

    protected $casts = [
        'date_demande' => 'datetime',
        'user_id' => 'int',
        'deliberation_id' => 'int',
        'classe_id' => 'int',
        'annee_id' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'date_demande',
        'type_reclamation',
        'probleme',
        'decision_jury',
        'user_id',
        'deliberation_id',
        'classe_id',
        'annee_id',
        'slug',
        'quittance',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deliberation()
    {
        return $this->belongsTo(Deliberation::class);
    }

    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function annee()
    {
        return $this->belongsTo(Annee::class);
    }
}