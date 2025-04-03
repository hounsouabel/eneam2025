<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class User
 * 
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string|null $telephone
 * @property string|null $sexe
 * @property string $email
 * @property int|null $ufr_id
 * @property int|null $departement_id
 * @property int|null $classe_id
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $avatar
 * @property string|null $remember_token
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Classe|null $class
 * @property Departement|null $departement
 * @property Ufr|null $ufr
 *
 * @package App\Models
 */
class User extends Model
{
	use SoftDeletes;
	use HasRoles, HasPermissions;
	protected $table = 'users';

	protected $casts = [
		'ufr_id' => 'int',
		'departement_id' => 'int',
		'classe_id' => 'int',
		'email_verified_at' => 'datetime',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'nom',
		'prenom',
		'telephone',
		'sexe',
		'email',
		'ufr_id',
		'departement_id',
		'classe_id',
		'email_verified_at',
		'password',
		'avatar',
		'remember_token',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function ufr()
	{
		return $this->belongsTo(Ufr::class);
	}
}
