<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionReclamation;

use App\Models\User; // Added to resolve User model dependency
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Historique
 * 
 * @property int $id
 * @property int $user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 *
 * @package App\\Models\\GestionReclamation
 */
class Historique extends Model
{
	protected $table = 'historiques';

	protected $casts = [
		'user_id' => 'int'
	];

	protected $fillable = [
		'user_id'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
