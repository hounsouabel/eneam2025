<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Annee;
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
 * @property Carbon $debut_creneau
 * @property Carbon $fin_creneau
 * @property string $statut
 * @property int $binome_id
 * @property int $salle_id
 * @property int|null $annee_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Annee|null $annee
 * @property Binome $binome
 * @property Salle $salle
 *
 * @package App\Models
 */
class Soutenance extends Model
{
	use SoftDeletes;
	protected $table = 'soutenances';

	protected $casts = [
		'date' => 'date',
		'heure' => 'datetime',
		'binome_id' => 'int',
		'salle_id' => 'int',
		'annee_id' => 'int',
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
		'annee_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function binome()
	{
		return $this->belongsTo(Binome::class);
	}

	public function salle()
	{
		return $this->belongsTo(Salle::class);
	}

	public function president()
	{
		return $this->belongsTo(User::class, 'president_id');
	}

	public function vicePresident()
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
}
