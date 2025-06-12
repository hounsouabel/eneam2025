<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Choice
 * 
 * @property int $id
 * @property string $valeur
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Question $question
 * @property Collection|Reponse[] $reponses
 *
 * @package App\Models
 */
class Choice extends Model
{
	protected $table = 'choices';

	protected $casts = [
		'position' => 'int'
	];

	protected $fillable = [
		'valeur',
		'position'
	];

	public function questions()
	{
		// return $this->belongsTo(Question::class);
		return $this->belongsToMany(Question::class)
			->withPivot('id', 'position')
			->withTimestamps();
	}

	public function reponses()
	{
		return $this->hasMany(Reponse::class);
	}
}
