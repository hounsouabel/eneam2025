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
 * Class Departement
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $nom
 * @property int $ufr_id
 * @property string|null $logo
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Ufr $ufr
 * @property Collection|Filiere[] $filieres
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Departement extends Model
{
	use SoftDeletes;
	protected $table = 'departements';

	protected $casts = [
		'ufr_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'ufr_id',
		'logo',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function ufr()
	{
		return $this->belongsTo(Ufr::class);
	}

	public function filieres()
	{
		return $this->hasMany(Filiere::class);
	}

	public function users()
	{
		return $this->hasMany(User::class);
	}
}
