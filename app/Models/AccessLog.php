<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class AccessLog
 * 
 * @property int $id
 * @property string $ip_address
 * @property Carbon|null $accessed_at
 * @property string $action
 * @property int $etudiant_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Etudiant $etudiant
 *
 * @package App\Models
 */
class AccessLog extends Model
{
	use SoftDeletes;
	protected $table = 'access_logs';

	protected $casts = [
		'accessed_at' => 'datetime',
		'etudiant_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'ip_address',
		'accessed_at',
		'action',
		'etudiant_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class);
	}
}
