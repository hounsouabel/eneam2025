<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Ue
 * 
 * @property int $id
 * @property string|null $code
 * @property string $nom
 * @property string|null $slug
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Cour[] $cours
 * @property Collection|Programmation[] $programmations
 *
 * @package App\Models
 */
class Ue extends Model
{
	use SoftDeletes;
	protected $table = 'ues';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'slug',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function cours()
	{
		return $this->hasMany(Cour::class);
	}

	public function programmations()
	{
		return $this->hasMany(Programmation::class);
	}
	public function ue()
    {
        return $this->belongsTo(UE::class, 'ue_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'enseignant');
    }
	
}
