<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Entreprise
 * 
 * @property int $id
 * @property string $nom
 * @property string $adresse
 * @property bool $estPublié
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Stage[] $stages
 *
 * @package App\Models
 */
class Entreprise extends Model
{
	use SoftDeletes;
	protected $table = 'entreprises';

	protected $casts = [
		'estPublié' => 'bool',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'adresse',
		'estPublié',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function getStageAttribute()
    {
        // Vérifie que l'entreprise a une propriété 'stages'
        if ($this->stages) {
            return $this->stages->count();
        }
        
        return null; // ou une valeur par défaut comme 'Non défini'
    }

	public function stages()
	{
		return $this->hasMany(Stage::class);
	}
}
