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
 * Class Cycle
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $nom
 * @property string|null $montant
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Classe[] $classes
 * @property Collection|Contrat[] $contrats
 *
 * @package App\Models
 */
class Cycle extends Model
{
	use SoftDeletes;
	protected $table = 'cycles';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'montant',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function classes()
	{
		return $this->hasMany(Classe::class);
	}

	public function creator()
	{
		return $this->hasMany(Classe::class);
	}

	public function updater()
	{
		return $this->hasMany(Classe::class);
	}

	public function deleter()
	{
		return $this->hasMany(Classe::class);
	}
}
