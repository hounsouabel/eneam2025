<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionReclamation; // Corrected namespace

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\GestionReclamation\Reclamation; // Corrected namespace

/**
 * Class Commentaire
 * 
 * @property int $id
 * @property int|null $user_id
 * @property int|null $reclamation_id
 * @property string|null $intitule
 * @property string $contenu
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Reclamation|null $reclamation
 * @property User|null $user
 *
 * @package App\Models\GestionReclamation // Corrected package
 */
class Commentaire extends Model
{
	use SoftDeletes;
	protected $table = 'commentaires';

	protected $casts = [
		'user_id' => 'int',
		'reclamation_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'user_id',
		'reclamation_id',
		'intitule',
		'contenu',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function reclamation()
	{
		return $this->belongsTo(Reclamation::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
