<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DeliberationNote
 * 
 * @property int $id
 * @property array|null $notes
 * @property string|null $matricule
 * @property int|null $annee_id
 * @property int|null $deliberation_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Etudiant|null $etudiant
 * @property Deliberation|null $deliberation
 *
 * @package App\Models
 */
class DeliberationNote extends Model
{
	protected $table = 'deliberation_notes';

	protected $casts = [
		'notes' => 'json',
		'annee_id' => 'int',
		'deliberation_id' => 'int'
	];

	protected $fillable = [
		'notes',
		'matricule',
		'annee_validee',
		'annee_id',
		'deliberation_id'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class, 'matricule', 'matricule');
	}

	public function deliberation()
	{
		return $this->belongsTo(Deliberation::class);
	}
	
	/**
	 * Récupère une note spécifique dans la structure json
	 * 
	 * @param string $key La clé à rechercher (nom de matière, UE, etc.)
	 * @return mixed|null La valeur trouvée ou null si non trouvée
	 */
	public function getNoteValue($key)
	{
		if (!$this->notes || !is_array($this->notes)) {
			return null;
		}
		
		// Recherche dans structure simple
		if (isset($this->notes[$key]) && !is_array($this->notes[$key])) {
			return $this->notes[$key];
		}
		
		// Recherche dans structure global
		if (isset($this->notes['global']) && isset($this->notes['global'][$key])) {
			return $this->notes['global'][$key];
		}
		
		// Recherche dans les semestres/UE
		if (isset($this->notes['semestres'])) {
			foreach ($this->notes['semestres'] as $semestre) {
				// Vérifier dans les UEs
				if (isset($semestre['ues'])) {
					foreach ($semestre['ues'] as $ue) {
						if (isset($ue['nom']) && $ue['nom'] == $key && isset($ue['moyenne'])) {
							return $ue['moyenne'];
						}
						
						// Vérifier dans les ECUEs
						if (isset($ue['ecues'])) {
							foreach ($ue['ecues'] as $ecue) {
								if (isset($ecue['nom']) && $ecue['nom'] == $key && isset($ecue['note'])) {
									return $ecue['note'];
								}
							}
						}
					}
				}
				
				// Vérifier si le nom du semestre correspond
				if (isset($semestre['nom']) && $semestre['nom'] == $key && isset($semestre['moyenne'])) {
					return $semestre['moyenne'];
				}
			}
		}
		
		// Recherche dans les matières
		if (isset($this->notes['matieres'])) {
			foreach ($this->notes['matieres'] as $matiere) {
				if (isset($matiere['nom']) && $matiere['nom'] == $key && isset($matiere['note'])) {
					return $matiere['note'];
				}
			}
		}
		
		return null;
	}
	
	/**
	 * Vérifie si l'étudiant est admis
	 * 
	 * @return boolean
	 */
	public function isAdmis()
	{
		if (!$this->notes || !is_array($this->notes)) {
			return false;
		}
		
		// Vérifier la décision explicite
		if (isset($this->notes['global']['decision'])) {
			$decision = strtolower($this->notes['global']['decision']);
			return $decision == 'validé' || $decision == 'valide' || $decision == 'admis';
		}
		
		// Vérifier la moyenne annuelle
		if (isset($this->notes['global']['moyenne_annuelle'])) {
			return $this->notes['global']['moyenne_annuelle'] >= 10;
		}
		
		// Vérifier la moyenne simple
		if (isset($this->notes['moyenne'])) {
			return $this->notes['moyenne'] >= 10;
		}
		
		return false;
	}
}
