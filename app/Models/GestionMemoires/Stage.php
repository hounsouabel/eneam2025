<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Annee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Stage
 * 
 * @property int $id
 * @property string $maitre_stage
 * @property Carbon $date_debut
 * @property Carbon $date_fin
 * @property string $service
 * @property string $contact_maitre_stage
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int $etudiant_id
 * @property int $entreprise_id
 * @property int $annee_id
 * 
 * @property Annee $annee
 * @property Entreprise $entreprise
 * @property User $user
 *
 * @package App\Models
 */
class Stage extends Model
{
	use SoftDeletes;
	protected $table = 'stages';

	protected $casts = [
		'date_debut' => 'datetime',
		'date_fin' => 'datetime',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
		'etudiant_id' => 'int',
		'entreprise_id' => 'int',
		'annee_id' => 'int'
	];

	protected $fillable = [
		'maitre_stage',
		'date_debut',
		'date_fin',
		'service',
		'contact_maitre_stage',
		'created_by',
		'updated_by',
		'deleted_by',
		'etudiant_id',
		'entreprise_id',
		'annee_id'
	];

	public function annee()
	{
		return $this->belongsTo(Annee::class);
	}

	public function entreprise()
	{
		return $this->belongsTo(Entreprise::class);
	}

	public function etudiant()
	{
		return $this->belongsTo(User::class, 'etudiant_id');
	}

	public function creator()
	{
		return $this->belongsTo(User::class);
	}

	public function updater()
	{
		return $this->belongsTo(User::class);
	}

	public function deleter()
	{
		return $this->belongsTo(User::class);
	}
}
