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
 * Class Ufr
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $code_designation
 * @property string|null $nom
 * @property string|null $nom_designation
 * @property string|null $lieu
 * @property string|null $adresse
 * @property string|null $telephone
 * @property string|null $siteweb
 * @property string|null $email
 * @property string|null $directeur
 * @property string|null $appellation_directeur
 * @property string|null $da
 * @property string|null $appellation_da
 * @property string|null $ville
 * @property string|null $logo
 * @property int $universite_id
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Universite $universite
 * @property Collection|Contrat[] $contrats
 * @property Collection|Departement[] $departements
 * @property Exercer|null $exercer
 * @property Collection|Programmation[] $programmations
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Ufr extends Model
{
	use SoftDeletes;
	protected $table = 'ufrs';

	protected $casts = [
		'universite_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'code_designation',
		'nom',
		'nom_designation',
		'lieu',
		'adresse',
		'telephone',
		'siteweb',
		'email',
		'directeur',
		'appellation_directeur',
		'da',
		'appellation_da',
		'ville',
		'logo',
		'universite_id',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function universite()
	{
		return $this->belongsTo(Universite::class);
	}

	public function contrats()
	{
		return $this->hasMany(Contrat::class);
	}

	public function departements()
	{
		return $this->hasMany(Departement::class);
	}

	public function exercer()
	{
		return $this->hasOne(Exercer::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class);
	}

	public function users()
	{
		return $this->hasMany(User::class);
	}
}
