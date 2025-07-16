<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Annee;
use App\Models\Cycle;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class SessionsSoutenance
 * 
 * @property int $id
 * @property string $nom
 * @property Carbon|null $date_debut_session
 * @property Carbon|null $date_fin_session
 * @property Carbon $date_debut_depot_memoire
 * @property Carbon $date_fin_depot_memoire
 * @property string|null $annee_id
 * @property int $cycle_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * 
 * @property Cycle $cycle
 *
 * @package App\Models
 */
class SessionsSoutenance extends Model
{
	use SoftDeletes;
	protected $table = 'sessions_soutenance';

	protected $casts = [
		'date_debut_session' => 'datetime',
		'date_fin_session' => 'datetime',
		'date_debut_depot_memoire' => 'datetime',
		'date_fin_depot_memoire' => 'datetime',
		'cycle_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'date_debut_session',
		'date_fin_session',
		'date_debut_depot_memoire',
		'date_fin_depot_memoire',
		'annee_id',
		'cycle_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function cycle()
	{
		return $this->belongsTo(Cycle::class);
	}

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function soutenances()
	{
		return $this->hasMany(Soutenance::class);
	}
}
