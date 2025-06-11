<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionReclamation;

use App\Models\User;
use App\Models\GestionReclamation\Formulaire;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reclamation
 * 
 * @property int $id
 * @property int $user_id
 * @property int $formulaire_id
 * @property string $statut
 * 
 * @property Formulaire $formulaire
 * @property User $user
 * @property Collection|Commentaire[] $commentaires
 *
 * @package App\\Models\\GestionReclamation
 */
class Reclamation extends Model
{
	protected $table = 'reclamations';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'formulaire_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'formulaire_id',
		'statut'
	];

	public function formulaire()
	{
		return $this->belongsTo(Formulaire::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function commentaires()
	{
		return $this->hasMany(Commentaire::class);
	}
}
