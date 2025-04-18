<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Cour
 * 
 * @property int $id
 * @property int $classe_id
 * @property int|null $contrat_id
 * @property int $semestre
 * @property string|null $code_ue
 * @property int $ue_id
 * @property int $credit
 * @property string|null $code_ecue1
 * @property int|null $ecue1
 * @property int|null $enseignant1
 * @property int|null $heure_theorique1
 * @property string|null $code_ecue2
 * @property int|null $ecue2
 * @property int|null $enseignant2
 * @property int|null $heure_theorique2
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Classe $class
 * @property Contrat|null $contrat
 * @property Ecue|null $ecue
 * @property Enseignant|null $enseignant
 * @property Ue $ue
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Presence[] $presences
 *
 * @package App\Models
 */
class Cour extends Model
{
	use SoftDeletes;
	protected $table = 'cours';

	protected $casts = [
		'classe_id' => 'int',
		'contrat_id' => 'int',
		'semestre' => 'int',
		'ue_id' => 'int',
		'credit' => 'int',
		'ecue1' => 'int',
		'enseignant1' => 'int',
		'heure_theorique1' => 'int',
		'ecue2' => 'int',
		'enseignant2' => 'int',
		'heure_theorique2' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'classe_id',
		'contrat_id',
		'semestre',
		'code_ue',
		'ue_id',
		'credit',
		'code_ecue1',
		'ecue1',
		'enseignant1',
		'heure_theorique1',
		'code_ecue2',
		'ecue2',
		'enseignant2',
		'heure_theorique2',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function contrat()
	{
		return $this->belongsTo(Contrat::class);
	}

	public function ecue()
	{
		return $this->belongsTo(Ecue::class, 'ecue2');
	}

	public function enseignant()
	{
		return $this->belongsTo(Enseignant::class, 'enseignant2');
	}

	public function ue()
	{
		return $this->belongsTo(Ue::class);
	}

	public function evaluations()
	{
		return $this->hasMany(Evaluation::class);
	}

	public function presences()
	{
		return $this->hasMany(Presence::class);
	}
}
