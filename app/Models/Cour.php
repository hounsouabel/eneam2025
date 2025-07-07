<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\EvaluationEnseignements\Evaluation;
use App\Models\EvaluationEnseignements\Soumission;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Cour
 * 
 * @property int $id
 * @property int $classe_id
 * @property int $semestre
 * @property string|null $code_ue
 * @property int $ue_id
 * @property int $credit
 * @property string|null $code_ecue
 * @property int|null $ecue
 * @property int|null $enseignant
 * @property int|null $heure_theorique
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Class $class
 * @property User|null $enseignant
 * @property Ue $ue
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Presence[] $presences
 * @property Collection|Soumission[] $soumissions
 *
 * @package App\Models
 */
class Cour extends Model
{
	use SoftDeletes;
	protected $table = 'cours';

	protected $casts = [
		'classe_id' => 'int',
		'semestre' => 'int',
		'ue_id' => 'int',
		'credit' => 'int',
		'ecue' => 'int',
		'enseignant' => 'int',
		'heure_theorique' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'classe_id',
		'semestre',
		'code_ue',
		'ue_id',
		'credit',
		'code_ecue',
		'ecue',
		'enseignant',
		'heure_theorique',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function ecue()
	{
		return $this->belongsTo(Ecue::class, 'ecue');
	}

	public function professeur()
	{
		return $this->belongsTo(User::class, 'enseignant');
	}

	public function ue()
	{
		return $this->belongsTo(Ue::class);
	}

	public function classe()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function evaluations()
	{
		return $this->hasMany(Evaluation::class);
	}

	public function presences()
	{
		return $this->hasMany(Presence::class, 'cours_id');
	}

	public function soumissions()
	{
		return $this->hasMany(Soumission::class);
	}
	public function programmation()
{
    return $this->hasOne(Programmation::class, 'ue_id', 'ue_id');
}

}
