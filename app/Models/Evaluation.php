<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Evaluation
 * 
 * @property int $id
 * @property string $titre
 * @property string $description
 * @property Carbon|null $date_expiration
 * @property int $cour_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Cour $cour
 * @property Collection|Question[] $questions
 * @property Collection|Soumission[] $soumissions
 *
 * @package App\Models
 */
class Evaluation extends Model
{
	protected $table = 'evaluations';

	protected $casts = [
		'date_expiration' => 'datetime',
		'cour_id' => 'int'
	];

	protected $fillable = [
		'titre',
		'description',
		'date_expiration',
		'cour_id'
	];

	public function cour()
	{
		return $this->belongsTo(Cour::class);
	}

	public function questions()
	{
		return $this->belongsToMany(Question::class)
					->withPivot('id', 'position')
					->withTimestamps();
	}

	public function soumissions()
	{
		return $this->hasMany(Soumission::class);
	}
}
