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
 * Class Class
 * 
 * @property int $id
 * @property string|null $code
 * @property string $nom
 * @property string|null $effectif
 * @property int $niveau
 * @property int $filiere_id
 * @property int $cycle_id
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Cycle $cycle
 * @property Filiere $filiere
 * @property Collection|Cours[] $cours
 * @property Collection|Programmation[] $programmations
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Classe extends Model
{
	use SoftDeletes;
	protected $table = 'classes';

	protected $casts = [
		'niveau' => 'int',
		'filiere_id' => 'int',
		'cycle_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'effectif',
		'niveau',
		'filiere_id',
		'cycle_id',
		'salle', // Added salle field
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function cycle()
	{
		return $this->belongsTo(Cycle::class);
	}

	public function filiere()
	{
		return $this->belongsTo(Filiere::class);
	}

	public function creator()
	{
		return $this->hasMany(User::class, 'classe_id');
	}

	public function updater()
	{
		return $this->hasMany(User::class, 'classe_id');
	}

	public function deleter()
	{
		return $this->hasMany(User::class, 'classe_id');
	}

	public function cours()
	{
		return $this->hasMany(Cour::class, 'classe_id');
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class, 'classe_id');
	}


    /**
     * Relation many-to-many avec les délibérations via la table pivot classe_deliberations
     */
    public function deliberations()
    {
        return $this->belongsToMany(Deliberation::class, 'classe_deliberations', 'classe_id', 'deliberation_id')
                    ->withPivot('document')
                    ->withTimestamps();
    }
}
