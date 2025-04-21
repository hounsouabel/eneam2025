<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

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
class User extends Model
{
    use HasPermissions, HasRoles;
    use SoftDeletes;

    protected $table = 'users';

    protected $casts = [
        'departement_id' => 'int',
        'classe_id' => 'int',
        'email_verified_at' => 'datetime',
        'date_naissance' => 'date',
        'status_id' => 'int',
        'nb_enfants' => 'int',
        'grade_id' => 'int',
        'banque_id' => 'int',
        'is_senateur' => 'boolean',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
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
        'grade_id',
        'banque_id',
        'matricule',
        'is_senateur',
        'enseignant_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id');
    }

    public function banque()
    {
        return $this->belongsTo(Banque::class, 'banque_id');
    }

    public function grade_relation()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }

    public function soumissions()
    {
        return $this->hasMany(Soumission::class);
    }
}

