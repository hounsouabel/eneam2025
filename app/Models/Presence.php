<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Presence
 * 
 * @property int $id
 * @property int $user_id
 * @property int $cour_id
 * @property Carbon $date
 * @property bool $est_validee
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Cour $cour
 * @property User $user
 *
 * @package App\Models
 */
class Presence extends Model
{
	protected $table = 'presences';

	protected $casts = [
		'user_id' => 'int',
		'cour_id' => 'int',
		'date' => 'datetime',
		'est_validee' => 'bool'
	];

	protected $fillable = [
		'user_id',
		'cour_id',
		'date',
		'est_validee'
	];

	public function cour()
	{
		return $this->belongsTo(Cour::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
