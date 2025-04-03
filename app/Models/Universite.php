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
 * Class Universite
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $code_designation
 * @property string|null $nom
 * @property string|null $nom_designation
 * @property string|null $adresse
 * @property string|null $telephone
 * @property string|null $siteweb
 * @property string|null $email
 * @property string|null $recteur
 * @property string|null $comptable
 * @property string|null $ville
 * @property string|null $logo
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Ufr[] $ufrs
 *
 * @package App\Models
 */
class Universite extends Model
{
	use SoftDeletes;
	protected $table = 'universites';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'code_designation',
		'nom',
		'nom_designation',
		'adresse',
		'telephone',
		'siteweb',
		'email',
		'recteur',
		'comptable',
		'ville',
		'logo',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function ufrs()
	{
		return $this->hasMany(Ufr::class);
	}
}
