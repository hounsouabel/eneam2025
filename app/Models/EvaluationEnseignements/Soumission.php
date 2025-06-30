<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use App\Models\Cour;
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Cour $cour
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
		'cour_id' => 'int'
	];

	protected $fillable = [
		'etudiant_id',
		'cour_id'
	];

	public function cour()
	{
		return $this->belongsTo(Cour::class);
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
