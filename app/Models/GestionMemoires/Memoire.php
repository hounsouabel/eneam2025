<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Fichier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Memoire
 * 
 * @property int $id
 * @property string $theme
 * @property string $resume
 * @property string $mots_cles
 * @property string $statut
 * @property float|null $note_finale
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int $binome_id
 * @property int|null $fichier_id
 * 
 * @property Binome $binome
 * @property Fichier|null $fichier
 *
 * @package App\Models
 */
class Memoire extends Model
{
	use SoftDeletes;
	protected $table = 'memoires';

	protected $casts = [
		'note_finale' => 'float',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
		'binome_id' => 'int',
		'fichier_id' => 'int'
	];

	protected $fillable = [
		'theme',
		'resume',
		'mots_cles',
		'statut',
		'note_finale',
		'created_by',
		'updated_by',
		'deleted_by',
		'binome_id',
		'fichier_id'
	];

	public function binome()
	{
		return $this->belongsTo(Binome::class);
	}

	public function fichier()
	{
		return $this->belongsTo(Fichier::class);
	}

	public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(\App\Models\User::class, 'deleted_by');
    }
}
