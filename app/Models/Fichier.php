<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\GestionMemoires\Memoire;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Fichier
 * 
 * @property int $id
 * @property string $nom_original
 * @property string $telechargements
 * @property string $nom_en_stockage
 * @property string|null $type_document
 * @property string $chemin
 * @property string $mime_type
 * @property int|null $size
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Memoire[] $memoires
 *
 * @package App\Models
 */
class Fichier extends Model
{
	use SoftDeletes;
	protected $table = 'fichiers';

	protected $casts = [
		'size' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom_original',
		'telechargements',
		'nom_en_stockage',
		'type_document',
		'chemin',
		'mime_type',
		'size',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function memoire()
	{
		return $this->hasOne(Memoire::class);
	}
}
