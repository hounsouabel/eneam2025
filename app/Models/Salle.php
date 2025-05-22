<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Salle
 * 
 * @property int $id
 * @property string $nom
 * @property int $capacite
 * @property bool $est_salle_soutenance
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class Salle extends Model
{
	use SoftDeletes;
	protected $table = 'salles';

	protected $casts = [
		'capacite' => 'int',
		'est_salle_soutenance' => 'bool',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'capacite',
		'est_salle_soutenance',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
