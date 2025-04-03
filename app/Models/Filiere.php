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
 * Class Filiere
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $nom
 * @property int $departement_id
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Departement $departement
 * @property Collection|Classe[] $classes
 *
 * @package App\Models
 */
class Filiere extends Model
{
	use SoftDeletes;
	protected $table = 'filieres';

	protected $casts = [
		'departement_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'departement_id',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function classes()
	{
		return $this->hasMany(Classe::class);
	}
}
