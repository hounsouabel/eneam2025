<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Defaut
 * 
 * @property int $id
 * @property int $question_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Question $question
 *
 * @package App\Models
 */
class Defaut extends Model
{
	protected $table = 'defauts';

	protected $casts = [
		'question_id' => 'int'
	];

	protected $fillable = [
		'question_id'
	];

	public function question()
	{
		return $this->belongsTo(Question::class);
	}
}
