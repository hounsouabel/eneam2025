<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Cahier
 * 
 * @property int $id
 * @property int $programmation_id
 * @property int $ecue_id
 * @property Carbon|null $date
 * @property Carbon|null $heure_debut
 * @property Carbon|null $heure_fin
 * @property float|null $duree
 * @property string|null $libelles
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Ecue $ecue
 * @property Programmation $programmation
 *
 * @package App\Models
 */
class Cahier extends Model
{
	use SoftDeletes;
	protected $table = 'cahiers';

	protected $casts = [
		'programmation_id' => 'int',
		'ecue_id' => 'int',
		'date' => 'datetime',
		'heure_debut' => 'datetime',
		'heure_fin' => 'datetime',
		'duree' => 'float',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'programmation_id',
		'ecue_id',
		'date',
		'heure_debut',
		'heure_fin',
		'duree',
		'libelles',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function ecue()
	{
		return $this->belongsTo(Ecue::class);
	}

	public function programmation()
	{
		return $this->belongsTo(Programmation::class);
	}
}
