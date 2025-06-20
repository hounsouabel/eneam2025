<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EvaluationQuestion
 * 
 * @property int $id
 * @property int $evaluation_id
 * @property int $question_id
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Evaluation $evaluation
 * @property Question $question
 *
 * @package App\Models
 */
class EvaluationQuestion extends Model
{
	protected $table = 'evaluation_question';

	protected $casts = [
		'evaluation_id' => 'int',
		'question_id' => 'int',
		'position' => 'int'
	];

	protected $fillable = [
		'evaluation_id',
		'question_id',
		'position'
	];

	public function evaluation()
	{
		return $this->belongsTo(Evaluation::class);
	}

	public function question()
	{
		return $this->belongsTo(Question::class);
	}
}
