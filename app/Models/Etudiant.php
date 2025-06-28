<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\GestionMemoires\Stage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\EvaluationEnseignements\Soumission;
use stdClass;

/**
 * Class Etudiant
 * 
 * @property int $id
 * @property string $nom
 * @property Carbon|null $debut
 * @property Carbon|null $fin
 * @property string $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Contrat[] $contrats
 * @property Collection|Deliberation[] $deliberations
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */
class Etudiant extends Authenticatable
{
	use SoftDeletes;
	use HasApiTokens, HasFactory, Notifiable;

	protected $guard = 'api';

	protected $appends = ['classe'];

	protected $table = 'etudiants';

	protected $casts = [
		'date_naissance' => 'date',
		'date_verification' => 'date',
		'is_responsable' => 'boolean',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	// autoriser le remplissage en masse de ces colonnes
	protected $fillable = [
		'classe_id',
		'matricule',
		'nom',
		'prenoms',
		'email',
		'date_naissance',
		'lieu_naissance',
		'sexe',
		'telephone',
		'nationalite',
		'annee_etude',
		'is_responsable',
		'date_validation',
		'created_by',
		'updated_by',
		'deleted_by',
		'password'
	];

	protected $hidden = [
        'password',
		'remember_token'
    ];

	public function classe()
	{
		return $this->belongsTo(Classe::class);
	}

	/**
	 * Relation avec les soumissions d'évaluation
	 */
	public function soumissions()
	{
		return $this->hasMany(Soumission::class, 'etudiant_id');
	}
	

	public function getClasseAttribute(){
		return $this->classe->nom ?? 'N/A';
	}
}
