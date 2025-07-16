<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Salle;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Soutenance
 * 
 * @property int $id
 * @property Carbon $date
 * @property Carbon $heure
 * @property string $statut
 * @property int $binome_id
 * @property int $salle_id
 * @property int|null $sessionsid
 * @property int $president_id
 * @property int|null $vice_president_id
 * @property int|null $examinateur_id
 * @property int|null $rapporteur_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Binome $binome
 * @property User|null $user
 * @property Salle $salle
 * @property SessionsSoutenance|null $sessions_soutenance
 *
 * @package App\Models
 */
class Soutenance extends Model
{
	use SoftDeletes;
	protected $table = 'soutenances';

	protected $casts = [
		'date' => 'datetime',
		'heure' => 'datetime',
		'binome_id' => 'int',
		'salle_id' => 'int',
		'sessionsid' => 'int',
		'president_id' => 'int',
		'vice_president_id' => 'int',
		'examinateur_id' => 'int',
		'rapporteur_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'date',
		'heure',
		'statut',
		'binome_id',
		'salle_id',
		'sessionsid',
		'president_id',
		'vice_president_id',
		'examinateur_id',
		'rapporteur_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function binome()
	{
		return $this->belongsTo(Binome::class);
	}

	public function president()
	{
		return $this->belongsTo(User::class, 'president_id');
	}

	public function vice_president()
	{
		return $this->belongsTo(User::class, 'vice_president_id');
	}

	public function examinateur()
	{
		return $this->belongsTo(User::class, 'examinateur_id');
	}

	public function rapporteur()
	{
		return $this->belongsTo(User::class, 'rapporteur_id');
	}

	public function salle()
	{
		return $this->belongsTo(Salle::class);
	}

	public function sessions_soutenance()
	{
		return $this->belongsTo(SessionsSoutenance::class);
	}
}