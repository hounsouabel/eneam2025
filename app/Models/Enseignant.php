<?php

/**
 * Created by Reliese Model.
 */
/*
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Enseignant
 * 
 * @property int $id
 * @property string|null $npi
 * @property string|null $civilite
 * @property int|null $grade_id
 * @property string|null $nom
 * @property string|null $prenoms
 * @property string|null $adresse
 * @property string|null $telephone
 * @property int|null $banque_id
 * @property string|null $compte
 * @property string|null $ifu
 * @property string|null $nationalite
 * @property string|null $sexe
 * @property string|null $email
 * @property string|null $profession
 * @property Carbon|null $date_naissance
 * @property string|null $lieu_naissance
 * @property int|null $status_id
 * @property string|null $structure_origine
 * @property string|null $corps_cames
 * @property string|null $annee_inscription_cames
 * @property string|null $premiere_annee_collaboration
 * @property string|null $corps_fonction_publique
 * @property string|null $grade
 * @property string|null $indice
 * @property int $nb_enfants
 * @property string|null $poste_administratif
 * @property string|null $date_prise_service
 * @property string|null $diplome_recrutement
 * @property string|null $specialite_diplome_recrutement
 * @property string|null $diplome_actuel
 * @property string|null $specialite_diplome_actuel
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Banque|null $banque
 * @property Status|null $status
 * @property Collection|Contrat[] $contrats
 * @property Collection|Cour[] $cours
 * @property Exercer|null $exercer
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */  /*
class Enseignant extends Model
{
	use SoftDeletes;
	protected $table = 'enseignants';

	protected $casts = [
		'grade_id' => 'int',
		'banque_id' => 'int',
		'date_naissance' => 'datetime',
		'status_id' => 'int',
		'nb_enfants' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'npi',
		'civilite',
		'grade_id',
		'nom',
		'prenoms',
		'adresse',
		'telephone',
		'banque_id',
		'compte',
		'ifu',
		'nationalite',
		'sexe',
		'email',
		'profession',
		'date_naissance',
		'lieu_naissance',
		'status_id',
		'structure_origine',
		'corps_cames',
		'annee_inscription_cames',
		'premiere_annee_collaboration',
		'corps_fonction_publique',
		'grade',
		'indice',
		'nb_enfants',
		'poste_administratif',
		'date_prise_service',
		'diplome_recrutement',
		'specialite_diplome_recrutement',
		'diplome_actuel',
		'specialite_diplome_actuel',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function banque()
	{
		return $this->belongsTo(Banque::class);
	}

	public function grade()
	{
		return $this->belongsTo(Grade::class);
	}

	public function status()
	{
		return $this->belongsTo(Status::class);
	}

	public function contrats()
	{
		return $this->hasMany(Contrat::class);
	}

	public function cours()
	{
		return $this->hasMany(Cour::class, 'enseignant2');
	}

	public function exercer()
	{
		return $this->hasOne(Exercer::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class, 'enseignant2');
	}
}
*/