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
 * @property string|null $nom
 * @property Carbon|null $debut_reclamation
 * @property Carbon|null $fin_reclamation
 * @property bool|null $isPublier
 * @property string|null $semestre
 * @property int $annee_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Annee $annee
 * @property Collection|Classe[] $classes
 * @property Collection|DeliberationNote[] $deliberation_notes
 *
 * @package App\Models
 */
class Deliberation extends Model
{
	use SoftDeletes;
	protected $table = 'deliberations';

	protected $casts = [
		'debut_reclamation' => 'datetime',
		'fin_reclamation' => 'datetime',
		'isPublier' => 'bool',
		'annee_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'debut_reclamation',
		'fin_reclamation',
		'isPublier',
		'semestre',
		'annee_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	/**
     * Relation many-to-many avec les classes via la table pivot classe_deliberations
     */
    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'classe_deliberations', 'deliberation_id', 'classe_id')
                    ->withPivot('document')
                    ->withTimestamps();
    }

	public function deliberation_notes()
	{
		return $this->hasMany(DeliberationNote::class);
	}

	/**
	 * Relation avec l'utilisateur qui a créé la délibération
	 */
	public function user()
	{
		return $this->belongsTo(\App\Models\User::class, 'created_by');
	}

	/**
	 * Relation avec l'utilisateur qui a créé la délibération (alias)
	 */
	public function creator()
	{
		return $this->belongsTo(\App\Models\User::class, 'created_by');
	}

	/**
	 * Relation avec l'utilisateur qui a modifié la délibération
	 */
	public function updater()
	{
		return $this->belongsTo(\App\Models\User::class, 'updated_by');
	}

	/**
	 * Relation avec l'utilisateur qui a supprimé la délibération
	 */
	public function deleter()
	{
		return $this->belongsTo(\App\Models\User::class, 'deleted_by');
	}
}
