<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\GestionMemoires;

use App\Models\Cycle;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Jury
 * 
 * @property int $id
 * @property string $nom
 * @property string $statut
 * @property int|null $president_id
 * @property int|null $vice_president_id
 * @property int|null $examinateur_id
 * @property int|null $rapporteur_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 * @property Collection|Soutenance[] $soutenances
 *
 * @package App\Models
 */
class Jury extends Model
{
	use SoftDeletes;
	protected $table = 'jurys';

	protected $casts = [
        'cycle_id' => 'int',
		'president_id' => 'int',
		'vice_president_id' => 'int',
		'examinateur_id' => 'int',
		'rapporteur_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'nom',
		'statut',
        'cycle_id',
		'president_id',
		'vice_president_id',
		'examinateur_id',
		'rapporteur_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function president()
    {
        return $this->belongsTo(User::class, 'president_id');
    }

    public function vicePresident()
    {
        return $this->belongsTo(User::class, 'vice_president_id');
    }

    public function examinateur()
    {
        return $this->belongsTo(User::class, 'examinateur_id');
    }

    public function rapporteur()
    {
        return $this->belongsTo(User::class, 'rapporteur_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

	public function soutenances()
	{
		return $this->hasMany(Soutenance::class);
	}

	public function cycle()
	{
		return $this->belongsTo(Cycle::class);
	}
}
