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
 * Class User
 * 
 * @property int $id
 * @property int $limite_etudiants
 * @property string $nom
 * @property string $prenom
 * @property string|null $telephone
 * @property string|null $sexe
 * @property string $email
 * @property int|null $ufr_id
 * @property int|null $departement_id
 * @property int|null $classe_id
 * @property int|null $enseignant_id
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $avatar
 * @property string|null $remember_token
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $npi
 * @property string|null $civilite
 * @property string|null $compte
 * @property string|null $ifu
 * @property string|null $nationalite
 * @property string|null $profession
 * @property Carbon|null $date_naissance
 * @property string|null $lieu_naissance
 * @property int|null $status_id
 * @property string|null $structure_origine
 * @property string|null $corps_cames
 * @property string|null $annee_inscription_cames
 * @property string|null $premiere_annee_collaboration
 * @property string|null $corps_fonction_publique
 * @property string|null $grade
 * @property string|null $indice
 * @property int $nb_enfants
 * @property string|null $poste_administratif
 * @property string|null $date_prise_service
 * @property string|null $diplome_recrutement
 * @property string|null $specialite_diplome_recrutement
 * @property string|null $diplome_actuel
 * @property string|null $specialite_diplome_actuel
 * @property int|null $grade_id
 * @property int|null $banque_id
 * @property string|null $matricule
<<<<<<< HEAD
 * @property string|null $deleted_at
=======
>>>>>>> 18e5574 (Modification de la migration et du  model User)
 * 
 * @property Banque|null $banque
 * @property Classe|null $class
 * @property Departement|null $departement
 * @property Status|null $status
 * @property Ufr|null $ufr
<<<<<<< HEAD
 * @property Collection|Commentaire[] $commentaires
 * @property Collection|Contrat[] $contrats
 * @property Collection|Formulaire[] $formulaires
 * @property Collection|Historique[] $historiques
 * @property Collection|Notification[] $notifications
 * @property Collection|Presence[] $presences
 * @property Collection|Programmation[] $programmations
 * @property Collection|Reclamation[] $reclamations
 * @property Collection|Resultat[] $resultats
 * @property Collection|Soumission[] $soumissions
=======
>>>>>>> 18e5574 (Modification de la migration et du  model User)
 *
 * @package App\Models
 */
class User extends Model
{
	use SoftDeletes;
	protected $table = 'users';

<<<<<<< HEAD
	protected $casts = [
		'ufr_id' => 'int',
		'departement_id' => 'int',
		'classe_id' => 'int',
		'enseignant_id' => 'int',
		'email_verified_at' => 'datetime',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
		'date_naissance' => 'datetime',
		'status_id' => 'int',
		'nb_enfants' => 'int',
		'grade_id' => 'int',
		'banque_id' => 'int'
	];
=======
    protected $casts = [
        'ufr_id' => 'int',
        'departement_id' => 'int',
        'classe_id' => 'int',
        'email_verified_at' => 'datetime',
        'date_naissance' => 'date',
        'status_id' => 'int',
        'nb_enfants' => 'int',
        'grade_id' => 'int',
        'banque_id' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];
>>>>>>> 18e5574 (Modification de la migration et du  model User)

	protected $hidden = [
		'password',
		'remember_token'
	];

<<<<<<< HEAD
	protected $fillable = [
		'nom',
		'prenom',
		'telephone',
		'sexe',
		'email',
		'ufr_id',
		'departement_id',
		'classe_id',
		'enseignant_id',
		'email_verified_at',
		'password',
		'avatar',
		'remember_token',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by',
		'npi',
		'civilite',
		'compte',
		'ifu',
		'nationalite',
		'profession',
		'date_naissance',
		'lieu_naissance',
		'status_id',
		'structure_origine',
		'corps_cames',
		'annee_inscription_cames',
		'premiere_annee_collaboration',
		'corps_fonction_publique',
		'grade',
		'indice',
		'nb_enfants',
		'poste_administratif',
		'date_prise_service',
		'diplome_recrutement',
		'specialite_diplome_recrutement',
		'diplome_actuel',
		'specialite_diplome_actuel',
		'grade_id',
		'banque_id',
		'matricule'
	];
=======
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'sexe',
        'email',
        'departement_id',
        'classe_id',
        'email_verified_at',
        'password',
        'avatar',
        'remember_token',
        'slug',
        'npi',
        'civilite',
        'compte',
        'ifu',
        'nationalite',
        'profession',
        'date_naissance',
        'lieu_naissance',
        'status_id',
        'structure_origine',
        'corps_cames',
        'annee_inscription_cames',
        'premiere_annee_collaboration',
        'corps_fonction_publique',
        'grade',
        'indice',
        'nb_enfants',
        'poste_administratif',
        'date_prise_service',
        'diplome_recrutement',
        'specialite_diplome_recrutement',
        'diplome_actuel',
        'specialite_diplome_actuel',
        'limite_etudiants',
        'grade_id',
        'banque_id',
        'matricule', 
        'ufr_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
>>>>>>> 18e5574 (Modification de la migration et du  model User)

	public function banque()
	{
		return $this->belongsTo(Banque::class);
	}

	public function class()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function grade()
	{
		return $this->belongsTo(Grade::class);
	}

<<<<<<< HEAD
	public function status()
	{
		return $this->belongsTo(Status::class);
	}

	public function ufr()
	{
		return $this->belongsTo(Ufr::class);
	}

	public function commentaires()
	{
		return $this->hasMany(Commentaire::class);
	}

	public function contrats()
	{
		return $this->hasMany(Contrat::class);
	}

	public function formulaires()
	{
		return $this->hasMany(Formulaire::class);
	}

	public function historiques()
	{
		return $this->hasMany(Historique::class);
	}

	public function notifications()
	{
		return $this->hasMany(Notification::class);
	}

	public function presences()
	{
		return $this->hasMany(Presence::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class, 'enseignant2');
	}

	public function reclamations()
	{
		return $this->hasMany(Reclamation::class);
	}

	public function resultats()
	{
		return $this->hasMany(Resultat::class);
	}

	public function soumissions()
	{
		return $this->hasMany(Soumission::class);
	}
}
=======
    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }

}
>>>>>>> 18e5574 (Modification de la migration et du  model User)
