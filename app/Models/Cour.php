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
 * @property User|null $enseignant
 * @property Ue $ue
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Soumission[] $soumissions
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

	public function classe()
    {
        return $this->belongsTo('App\Models\Classe', 'classe_id');
    }

	public function ecue()
	{
		return $this->belongsTo(Ecue::class, 'ecue');
	}

	public function enseignant()
	{
		return $this->belongsTo(User::class, 'enseignant');
	}

	public function ue()
	{
		return $this->belongsTo(Ue::class);
	}

	public function evaluations()
	{
		return $this->hasMany(Evaluation::class);
	}

	public function soumissions()
	{
		return $this->hasMany(Soumission::class);
	}

	public function presences()
	{
		return $this->hasMany(Presence::class);
	}
}
