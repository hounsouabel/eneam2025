<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use App\Models\Cour;
use App\Models\Ecue;
use App\Models\Etudiant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Soumission
 * 
 * @property int $id
 * @property int $etudiant_id
 * @property int $cour_id
 * @property int $ecue_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Cour $cour
 * @property Ecue $ecue
 * @property Etudiant $etudiant
 * @property Collection|Reponse[] $reponses
 *
 * @package App\Models
 */
class Soumission extends Model
{
	protected $table = 'soumissions';

	protected $casts = [
		'etudiant_id' => 'int',
		'ecue_id' => 'int'
	];

	protected $fillable = [
		'etudiant_id',
		'ecue_id'
	];

	public function cour()
	{
		return $this->belongsTo(Cour::class);
	}

	public function ecue()
	{
		return $this->belongsTo(Ecue::class);
	}

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class);
	}

	public function reponses()
	{
		return $this->hasMany(Reponse::class);
	}
}
