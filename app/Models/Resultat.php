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
 * Class Resultat
 * 
 * @property int $id
 * @property float $moyenne_generale
 * @property int $credits_obtenus
 * @property int $credits_cumules
 * @property int $nombre_ue_validees
 * @property string $decision
 * @property int $user_id
 * @property int $deliberation_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Deliberation $deliberation
 * @property User $user
 * @property Collection|Note[] $notes
 *
 * @package App\Models
 */
class Resultat extends Model
{
	use SoftDeletes;
	protected $table = 'resultats';

	protected $casts = [
		'moyenne_generale' => 'float',
		'credits_obtenus' => 'int',
		'credits_cumules' => 'int',
		'nombre_ue_validees' => 'int',
		'user_id' => 'int',
		'deliberation_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'moyenne_generale',
		'credits_obtenus',
		'credits_cumules',
		'nombre_ue_validees',
		'decision',
		'user_id',
		'deliberation_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function deliberation()
	{
		return $this->belongsTo(Deliberation::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function notes()
	{
		return $this->hasMany(Note::class);
	}
}
