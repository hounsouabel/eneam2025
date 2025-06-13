<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Type
 *
 * @property int $id
 * @property string $nom
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Question[] $questions
 */
class Type extends Model
{
    protected $table = 'types';

    protected $fillable = [
        'nom',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
