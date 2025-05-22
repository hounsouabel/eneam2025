<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\GestionMemoires\Memoire;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Fichier
 * 
 * @property int $id
 * @property string $type_document
 * @property string $chemin
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Memoire[] $memoires
 *
 * @package App\Models
 */
class Fichier extends Model
{
	use SoftDeletes;
	protected $table = 'fichiers';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'type_document',
		'chemin',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function creator()
	{
		return $this->hasMany(Memoire::class);
	}

	public function updater()
	{
		return $this->hasMany(Memoire::class);
	}

	public function deleter()
	{
		return $this->hasMany(Memoire::class);
	}
}
