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
 * Class Banque
 * 
 * @property int $id
 * @property string $code
 * @property string $nom
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Enseignant[] $enseignants
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Banque extends Model
{
	use SoftDeletes;
	protected $table = 'banques';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function enseignants()
	{
		return $this->hasMany(User::class);
	}

	public function creator()
	{
		return $this->hasMany(User::class);
	}

	public function updater()
	{
		return $this->hasMany(User::class);
	}

	public function deleter()
	{
		return $this->hasMany(User::class);
	}
}
