<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Choice
 * 
 * @property int $id
 * @property int $question_id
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
		'question_id' => 'int',
		'position' => 'int'
	];

	protected $fillable = [
		'question_id',
		'valeur',
		'position'
	];

	public function question()
	{
		return $this->belongsTo(Question::class);
	}

	public function reponses()
	{
		return $this->hasMany(Reponse::class);
	}
}
