<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Assurez-vous que HasFactory est importé si vous l'utilisez

/**
 * Class Deliberation
 * 
 * @property int $id
 * @property string $nom
 * @property string|null $type
 * @property string $document
 * @property Carbon $date
 * @property bool $isfinal
 * @property string|null $departement // Ajouté
 * @property string|null $option    // Ajouté
 * @property string|null $niveau    // Ajouté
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
 * @property Collection|DeliberationUe[] $deliberationUes // Corrigé
 * @property Collection|Resultat[] $resultats
 *
 * @package App\Models
 */
class Deliberation extends Model
{
	use SoftDeletes, HasFactory; // Ajout de HasFactory si utilisé
	protected $table = 'deliberations';

	protected $casts = [
		'date' => 'datetime',
		'isfinal' => 'bool',
		'annee_id' => 'int',
		'classe_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
	];

	protected $fillable = [
		'nom',
		'type',
		'document',
		'date',
		'isfinal',
		'annee_id',
		'classe_id',
		'departement', // Ajouté
		'option',      // Ajouté
		'niveau',      // Ajouté
		'created_by',
		'updated_by',
		'deleted_by',
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function resultats()
	{
		return $this->hasMany(Resultat::class);
	}

	/**
	 * Les UEs spécifiques à cette délibération.
	 */
	public function deliberationUes()
	{
		return $this->hasMany(DeliberationUe::class);
	}

	// Si vous avez des relations pour created_by, updated_by, deleted_by vers le modèle User
	public function createdByUser()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function updatedByUser()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function deletedByUser()
	{
		return $this->belongsTo(User::class, 'deleted_by');
	}
}
