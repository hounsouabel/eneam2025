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
 * Class Programmation
 * 
 * @property int $id
 * @property int $ufr_id
 * @property int $annee_id
 * @property int $classe_id
 * @property int|null $semestre
 * @property string|null $code_ue
 * @property int $ue_id
 * @property int|null $credit
 * @property string|null $montant
 * @property int|null $contrat1_id
 * @property string|null $code_ecue1
 * @property int|null $ecue1
 * @property int|null $enseignant1
 * @property int|null $heure_theorique1
 * @property int|null $heure_execute1
 * @property int $etat1
 * @property Carbon|null $plage_debut1
 * @property Carbon|null $plage_fin1
 * @property Carbon|null $date_debut1
 * @property Carbon|null $date_fin1
 * @property Carbon|null $date_composition1
 * @property string|null $salle1
 * @property string|null $code_ecue2
 * @property int|null $contrat2_id
 * @property int|null $ecue2
 * @property int|null $enseignant2
 * @property int|null $heure_theorique2
 * @property int|null $heure_execute2
 * @property int $etat2
 * @property Carbon|null $plage_debut2
 * @property Carbon|null $plage_fin2
 * @property Carbon|null $date_debut2
 * @property Carbon|null $date_fin2
 * @property Carbon|null $date_composition2
 * @property string|null $salle2
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Annee $annee
 * @property Classe $class
 * @property Contrat|null $contrat
 * @property Ecue|null $ecue
 * @property User|null $user
 * @property Ue $ue
 * @property Ufr $ufr
 * @property Collection|Cahier[] $cahiers
 *
 * @package App\Models
 */
class Programmation extends Model
{
	use SoftDeletes;
	protected $table = 'programmations';

	protected $casts = [
		'ufr_id' => 'int',
		'annee_id' => 'int',
		'classe_id' => 'int',
		'semestre' => 'int',
		'ue_id' => 'int',
		'credit' => 'int',
		'contrat1_id' => 'int',
		'ecue1' => 'int',
		'enseignant1' => 'int',
		'heure_theorique1' => 'int',
		'heure_execute1' => 'int',
		'etat1' => 'int',
		'plage_debut1' => 'datetime',
		'plage_fin1' => 'datetime',
		'date_debut1' => 'datetime',
		'date_fin1' => 'datetime',
		'date_composition1' => 'datetime',
		'contrat2_id' => 'int',
		'ecue2' => 'int',
		'enseignant2' => 'int',
		'heure_theorique2' => 'int',
		'heure_execute2' => 'int',
		'etat2' => 'int',
		'plage_debut2' => 'datetime',
		'plage_fin2' => 'datetime',
		'date_debut2' => 'datetime',
		'date_fin2' => 'datetime',
		'date_composition2' => 'datetime',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'ufr_id',
		'annee_id',
		'classe_id',
		'semestre',
		'code_ue',
		'ue_id',
		'credit',
		'montant',
		'contrat1_id',
		'code_ecue1',
		'ecue1',
		'enseignant1',
		'heure_theorique1',
		'heure_execute1',
		'etat1',
		'plage_debut1',
		'plage_fin1',
		'date_debut1',
		'date_fin1',
		'date_composition1',
		'salle1',
		'code_ecue2',
		'contrat2_id',
		'ecue2',
		'enseignant2',
		'heure_theorique2',
		'heure_execute2',
		'etat2',
		'plage_debut2',
		'plage_fin2',
		'date_debut2',
		'date_fin2',
		'date_composition2',
		'salle2',
		'slug',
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

	public function contrat()
	{
		return $this->belongsTo(Contrat::class, 'contrat2_id');
	}

	public function _ecue1()
	{
		return $this->belongsTo(Ecue::class, 'ecue1');
	}

	public function _ecue2()
	{
		return $this->belongsTo(Ecue::class, 'ecue2');
	}

	public function user1()
	{
		return $this->belongsTo(User::class, 'enseignant1');
	}

	public function user2()
	{
		return $this->belongsTo(User::class, 'enseignant2');
	}

	public function ue()
	{
		return $this->belongsTo(Ue::class);
	}

	public function ufr()
	{
		return $this->belongsTo(Ufr::class);
	}

	public function cahiers()
	{
		return $this->hasMany(Cahier::class);
	}
}
