<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClasseDeliberation
 * 
 * @property int $id
 * @property string|null $document
 * @property int|null $deliberation_id
 * @property int|null $classe_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Classe|null $classe
 * @property Deliberation|null $deliberation
 *
 * @package App\Models
 */
class ClasseDeliberation extends Model
{
	protected $table = 'classe_deliberations';

	protected $casts = [
		'deliberation_id' => 'int',
		'classe_id' => 'int'
	];

	protected $fillable = [
		'document',
		'deliberation_id',
		'classe_id'
	];

	public function classe()
	{
		return $this->belongsTo(Classe::class, 'classe_id');
	}

	public function deliberation()
	{
		return $this->belongsTo(Deliberation::class);
	}
}
