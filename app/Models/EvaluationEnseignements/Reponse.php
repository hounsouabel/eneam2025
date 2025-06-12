<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reponse
 *
 * @property int $id
 * @property string|null $valeur
 * @property int|null $choice_id
 * @property int $question_id
 * @property int $soumission_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Choice|null $choice
 * @property Question $question
 * @property Soumission $soumission
 */
class Reponse extends Model
{
    protected $table = 'reponses';

    protected $casts = [
        'choice_id' => 'int',
        'question_id' => 'int',
        'soumission_id' => 'int',
    ];

    protected $fillable = [
        'valeur',
        'choice_id',
        'question_id',
        'soumission_id',
    ];

    public function choice()
    {
        return $this->belongsTo(Choice::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function soumission()
    {
        return $this->belongsTo(Soumission::class);
    }
}
