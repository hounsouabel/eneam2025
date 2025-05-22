<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Note
 * 
 * @property int $id
 * @property bool $isRattrapage
 * @property int $semestre
 * @property string $code_ue
 * @property string|null $code_ecue1
 * @property float|null $note_ecue1
 * @property string|null $code_ecue2
 * @property float|null $note_ecue2
 * @property float $moyenne_ue
 * @property int $resultat_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Resultat $resultat
 *
 * @package App\Models
 */
class Note extends Model
{
	protected $table = 'notes';

	protected $casts = [
		'isRattrapage' => 'bool',
		'semestre' => 'int',
		'note_ecue1' => 'float',
		'note_ecue2' => 'float',
		'moyenne_ue' => 'float',
		'resultat_id' => 'int'
	];

	protected $fillable = [
		'isRattrapage',
		'semestre',
		'code_ue',
		'code_ecue1',
		'note_ecue1',
		'code_ecue2',
		'note_ecue2',
		'moyenne_ue',
		'resultat_id'
	];

	public function resultat()
	{
		return $this->belongsTo(Resultat::class);
	}
}
