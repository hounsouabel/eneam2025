<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use App\Models\Cour;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Soumission
 * 
 * @property int $id
 * @property int $user_id
 * @property int $cour_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Cour $cour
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
		'cour_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'cour_id'
	];

	public function cour()
	{
		return $this->belongsTo(Cour::class);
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
