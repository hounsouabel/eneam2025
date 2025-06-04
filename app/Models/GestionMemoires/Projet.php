<?php

/**
 * Created by Reliese Model.
 */
namespace App\Models\GestionMemoires;

use App\Models\Fichier;
use App\Models\GestionMemoires\Binome;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Projet
 * 
 * @property int $id
 * @property string $titre
 * @property string|null $description_sommaire
 * @property string|null $problematique
 * @property string|null $objectifs
 * @property string|null $methodologie_envisagee
 * @property string|null $besoins_specifiques
 * @property string $statut_validation
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $fichier_id
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property int $binome_id
 * 
 * @property Binome $binome
 * @property Fichier|null $fichier
 *
 * @package App\Models
 */
class Projet extends Model
{
	use SoftDeletes;
	protected $table = 'projets';

	protected $casts = [
		'fichier_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
		'binome_id' => 'int'
	];

	protected $fillable = [
		'titre',
		'description_sommaire',
		'problematique',
		'objectifs',
		'methodologie_envisagee',
		'besoins_specifiques',
		'statut_validation',
		'fichier_id',
		'created_by',
		'updated_by',
		'deleted_by',
		'binome_id'
	];

	public function binome()
	{
		return $this->belongsTo(Binome::class);
	}

	public function fichier()
	{
		return $this->belongsTo(Fichier::class);
	}
}
