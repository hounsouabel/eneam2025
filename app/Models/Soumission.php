<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Soumission
 * 
 * @property int $id
 * @property int $user_id
 * @property int $evaluation_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Evaluation $evaluation
 * @property User $user
 * @property Collection|Reponse[] $reponses
 *
 * @package App\Models
 */
class Soumission extends Model
{
	protected $table = 'soumissions';

	protected $casts = [
		'user_id' => 'int',
		'evaluation_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'evaluation_id'
	];

	public function evaluation()
	{
		return $this->belongsTo(Evaluation::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function reponses()
	{
		return $this->hasMany(Reponse::class);
	}
}
