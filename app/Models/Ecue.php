<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\EvaluationEnseignements\Soumission;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Ecue
 * 
 * @property int $id
 * @property string|null $code
 * @property string $nom
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Cahier[] $cahiers
 * @property Collection|Cour[] $cours
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */
class Ecue extends Model
{
	use SoftDeletes;
	protected $table = 'ecues';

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

	public function cahiers()
	{
		return $this->hasMany(Cahier::class);
	}

	public function cours()
	{
		return $this->hasMany(Cour::class, 'ecue2');
	}

	public function soumissions()
	{
		return $this->hasMany(Soumission::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class, 'ecue2');
	}
	public function ue()
{
    return $this->belongsTo(Ue::class, 'ue_id');
}

}
