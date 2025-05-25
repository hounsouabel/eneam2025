<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Binome
 * 
 * @property int $id
 * @property string $statut_attribution
 * @property int $etudiant1_id
 * @property int $etudiant2_id
 * @property int|null $choix_professeur_1_id
 * @property int|null $choix_professeur_2_id
 * @property int|null $choix_professeur_3_id
 * @property int|null $maitre_memoire_attribue_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * 
 * @property User|null $user
 *
 * @package App\Models
 */
class Binome extends Model
{
	use SoftDeletes;
	protected $table = 'binomes';

	protected $casts = [
		'etudiant1_id' => 'int',
		'etudiant2_id' => 'int',
		'choix_professeur_1_id' => 'int',
		'choix_professeur_2_id' => 'int',
		'choix_professeur_3_id' => 'int',
		'maitre_memoire_attribue_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'statut_attribution',
		'etudiant1_id',
		'etudiant2_id',
		'choix_professeur_1_id',
		'choix_professeur_2_id',
		'choix_professeur_3_id',
		'maitre_memoire_attribue_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function maitre_memoire_attribue()
	{
		return $this->belongsTo(User::class, 'maitre_memoire_attribue_id');
	}

	public function etudiant1()
	{
		return $this->belongsTo(User::class, 'etudiant1_id');
	}

	public function etudiant2()
	{
		return $this->belongsTo(User::class, 'etudiant2_id');
	}

	public function choix_professeur_1()
	{
		return $this->belongsTo(User::class, 'choix_professeur_1_id');
	}

	public function choix_professeur_2()
	{
		return $this->belongsTo(User::class, 'choix_professeur_2_id');
	}

	public function choix_professeur_3()
	{
		return $this->belongsTo(User::class, 'choix_professeur_3_id');
	}
}
