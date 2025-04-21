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
 * Class Deliberation
 * 
 * @property int $id
 * @property string $nom
 * @property string|null $type
 * @property string $document
 * @property Carbon $date
 * @property bool $isfinal
 * @property int $semestre
 * @property int $annee_id
 * @property int $classe_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Annee $annee
 * @property Classe $class
 * @property Collection|Formulaire[] $formulaires
 * @property Collection|Resultat[] $resultats
 *
 * @package App\Models
 */
class Deliberation extends Model
{
	use SoftDeletes;
	protected $table = 'deliberations';

	protected $casts = [
		'date' => 'datetime',
		'isfinal' => 'bool',
		'semestre' => 'int',
		'annee_id' => 'int',
		'classe_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'type',
		'document',
		'date',
		'isfinal',
		'semestre',
		'annee_id',
		'classe_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function formulaires()
	{
		return $this->hasMany(Formulaire::class);
	}

	public function resultats()
	{
		return $this->hasMany(Resultat::class);
	}
}
