<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\GestionMemoires\Stage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use stdClass;

/**
 * Class Annee
 * 
 * @property int $id
 * @property string $nom
 * @property Carbon|null $debut
 * @property Carbon|null $fin
 * @property string $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Contrat[] $contrats
 * @property Collection|Deliberation[] $deliberations
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */
class Annee extends Model
{
	use SoftDeletes;
	protected $table = 'annees';

	protected $casts = [
		'debut' => 'datetime',
		'fin' => 'datetime',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'debut',
		'fin',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function contrats()
	{
		return $this->hasMany(Contrat::class);
	}

	public function deliberations()
	{
		return $this->hasMany(Deliberation::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class);
	}

	public function stages()
	{
		return $this->hasMany(Stage::class);
	}

	/// Méthodes statiques appelées dans les controllers
	public static function getAnneeActuelle()
	{
		$now = now();

		$anneeNull = new stdClass;
		$anneeNull->id = null;
		$annee = static::where('debut', '<=', $now)
			->where('fin', '>=', $now)
			->first() ;

		return $annee ? $annee : $anneeNull;
	}
}
