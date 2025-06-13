<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Exercer
 * 
 * @property int $enseignant_id
 * @property int $ufr_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $enseignant
 * @property Ufr $ufr
 *
 * @package App\Models
 */
class Exercer extends Model
{
	use SoftDeletes;
	protected $table = 'exercer';
	public $incrementing = false;

	protected $casts = [
		'user_id' => 'int',
		'ufr_id' => 'int',
		'annee_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'user_id',
		'ufr_id',
		'annee_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function ufr()
	{
		return $this->belongsTo(Ufr::class);
	}
}
