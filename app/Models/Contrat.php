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
 * Class Contrat
 * 
 * @property int $id
 * @property string|null $numero
 * @property Carbon|null $date_contrat
 * @property string|null $fichier
 * @property int $user_id
 * @property int $ufr_id
 * @property int $annee_id
 * @property int $cycle_id
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Annee $annee
 * @property Cycle $cycle
 * @property User $user
 * @property Collection|Cour[] $cours
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */
class Contrat extends Model
{
	use SoftDeletes;
	protected $table = 'contrats';

	protected $casts = [
		'date_contrat' => 'datetime',
		'user_id' => 'int',
		'ufr_id' => 'int',
		'annee_id' => 'int',
		'cycle_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'numero',
		'date_contrat',
		'fichier',
		'user_id',
		'ufr_id',
		'annee_id',
		'cycle_id',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function ufr()
	{
		return $this->belongsTo(related: Ufr::class);
	}

	public function cycle()
	{
		return $this->belongsTo(Cycle::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	/* public function cours()
	{
		return $this->hasMany(Cour::class);
	} */

	public function programmations()
	{
		return $this->hasMany(Programmation::class, 'contrat2_id');
	}

}
