<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DeliberationNote
 * 
 * @property int $id
 * @property array|null $notes
 * @property int|null $matricule_id
 * @property int|null $annee_id
 * @property int|null $deliberation_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Deliberation|null $deliberation
 *
 * @package App\Models
 */
class DeliberationNote extends Model
{
	protected $table = 'deliberation_notes';

	protected $casts = [
		'notes' => 'json',
		'matricule_id' => 'int',
		'annee_id' => 'int',
		'deliberation_id' => 'int'
	];

	protected $fillable = [
		'notes',
		'matricule_id',
		'annee_id',
		'deliberation_id'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'matricule_id');
	}

	public function deliberation()
	{
		return $this->belongsTo(Deliberation::class);
	}
    
    public function annee()
    {
        return $this->belongsTo(Annee::class);
    }
}
