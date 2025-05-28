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
 * Class Resultat
 * 
 * @property int $id
 * @property string|null $matricule_etudiant
 * @property string|null $nom_etudiant
 * @property int|null $nombre_ue_valide_annuel
 * @property int|null $total_credits_valides_annuel
 * @property int|null $nombre_ue_cumule
 * @property int|null $total_credits_cumules
 * @property int|null $nombre_ue_a_reprendre
 * @property float|null $pourcentage_credit_valide
 * @property float|null $moyenne_generale_annuelle
 * @property string|null $grade_ects
 * @property string|null $decision_annuelle
 * @property int|null $user_id
 * @property int $deliberation_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Deliberation $deliberation
 * @property User|null $user
 * @property Collection|DeliberationStudentNote[] $deliberationStudentNotes
 *
 * @package App\Models
 */
class Resultat extends Model
{
	use SoftDeletes;
	protected $table = 'resultats';

	/**
	 * Les attributs à caster.
	 *
	 * @var array
	 */
	protected $casts = [
		// Résultats globaux
		'nbre_ue_valide' => 'int',
		'nbre_credits_valide' => 'int',
		'nbre_ue_cumule' => 'int',
		'nbre_credits_cumules' => 'int',
		'nbre_ue_a_reprendre' => 'int',
		'pourcentage_credit_valide' => 'float',
		'moyenne_annuelle' => 'float',
		
		// Résultats semestriels
		'moyenne_semestre' => 'float',
		'total_credits_semestre' => 'int',
		
		// Champs de gestion
		'user_id' => 'int',
		'deliberation_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];	/**
	 * Les attributs qui sont assignables en masse.
	 *
	 * @var array
	 */
	protected $fillable = [
		// Informations de l'étudiant
		'matricule_etudiant',
		'nom_etudiant',
		
		// Colonnes pour les résultats globaux
		'nbre_ue_valide',
		'nbre_credits_valide',
		'nbre_ue_cumule',
		'nbre_credits_cumules',
		'nbre_ue_a_reprendre',
		'pourcentage_credit_valide',
		'moyenne_annuelle',
		'grade_ects',
		'decision',
		
		// Colonnes pour les résultats semestriels
		'moyenne_semestre',
		'total_credits_semestre',
		'decision_jury',
		'session_exam',
		
		// Colonnes de gestion
		'user_id',
		'deliberation_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function deliberation()
	{
		return $this->belongsTo(Deliberation::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	// Relation avec les notes individuelles des ECUEs pour cette délibération
	public function deliberationStudentNotes()
	{
		return $this->hasMany(DeliberationStudentNote::class);
	}

	// Relation avec les moyennes des UEs pour cette délibération
	public function deliberationStudentUeMoyennes()
	{
		return $this->hasMany(DeliberationStudentUeMoyenne::class);
	}
}
