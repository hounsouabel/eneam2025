<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\EvaluationEnseignements\Soumission;
use App\Models\EvaluationEnseignements\Evaluation;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 *
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string|null $telephone
 * @property string|null $sexe
 * @property string $email
 * @property int|null $departement_id
 * @property int|null $classe_id
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $avatar
 * @property string|null $remember_token
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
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
 * @property bool $is_senateur
 * @property Classe|null $classe
 * @property Departement|null $departement
 * @property Banque|null $banque
 * @property Grade|null $grade_relation
 * @property Status|null $status
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasPermissions, HasRoles;
    use SoftDeletes;

    protected $table = 'users';

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_naissance' => 'date',
        'nb_enfants' => 'integer',
        'limite_etudiants' => 'integer',
        'ufr_id' => 'integer',
        'departement_id' => 'integer',
        'classe_id' => 'integer',
        'status_id' => 'integer',
        'grade_id' => 'integer',
        'banque_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
        'deleted_by' => 'integer'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'sexe',
        'email',
        'ufr_id',
        'annee_id',
        'departement_id',
        'classe_id',
        'email_verified_at',
        'password',
        'avatar',
        'remember_token',
        'slug',
        'npi',
        'civilite',
        'adresse',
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
        'created_by',
        'updated_by',
        'deleted_by'
    ];


    public function ufr()
    {
        return $this->belongsTo(Ufr::class);
    }

    public function annee()
    {
        return $this->belongsTo(Annee::class);
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
    
    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function grade_relation()
    {
        return $this->belongsTo(Grade::class);
    }

    public function banque()
    {
        return $this->belongsTo(Banque::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function soumissions()
    {
        return $this->hasMany(Soumission::class);
    }

    public function exercer()
    {
        return $this->hasMany(Exercer::class);
    }

    public function contrats()
    {
        return $this->hasMany(Contrat::class, 'user_id');
    }

    public function cours()
    {
        return $this->hasMany(Cour::class, 'enseignant');
    }

    public function programmations()
    {
        return $this->hasMany(Programmation::class, 'enseignant');
    }

    public function getRoleByName(string $roleName): ?Role {
        return Role::where('name', $roleName)->first();
    }

    public function hasRole( $roleName) {
        $roles = $this->getRoleNames()->toArray();
        if (in_array($roleName, $roles)){
            return true;
        }
        return false;
    }
    /**
     * Relation avec les délibérations créées
     */
    public function createdDeliberations()
    {
        return $this->hasMany(Deliberation::class, 'created_by');
    }

    /**
     * Relation avec les délibérations modifiées
     */
    public function updatedDeliberations()
    {
        return $this->hasMany(Deliberation::class, 'updated_by');
    }

    /**
     * Relation avec les délibérations supprimées
     */
    public function deletedDeliberations()
    {
        return $this->hasMany(Deliberation::class, 'deleted_by');
    }
}

