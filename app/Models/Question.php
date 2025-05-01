<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Question
 *
 * @property int $id
 * @property string $intitule
 * @property bool $obligatoire
 * @property int $type_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Type $type
 * @property Collection|Choice[] $choices
 * @property Collection|Defaut[] $defauts
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Reponse[] $reponses
 */
class Question extends Model
{
    protected $table = 'questions';

    protected $casts = [
        'obligatoire' => 'bool',
        'type_id' => 'int',
    ];

    protected $fillable = [
        'intitule',
        'obligatoire',
        'type_id',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function choices()
    {
        return $this->hasMany(Choice::class)->orderBy('position');
    }

    public function defauts()
    {
        return $this->hasMany(Defaut::class);
    }

    public function evaluations()
    {
        return $this->belongsToMany(Evaluation::class)
            ->withPivot('id', 'position')
            ->withTimestamps();
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }
}
