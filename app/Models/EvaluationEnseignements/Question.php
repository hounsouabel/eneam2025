<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Class Question
 *
 * @property int $id
 * @property string $intitule
 * @property bool $obligatoire
 * @property string $categorie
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
        'categorie',
        'index_in_categorie',
        'type_id',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function choices()
    {
        // return $this->hasMany(Choice::class)->orderBy('position');
        return $this->belongsToMany(Choice::class)
            ->withPivot('id', 'position')
            ->orderByPivot('position')
            ->withTimestamps();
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

    /**
     * Retourne le prochain index utilisable pour les choix
     *
     * @return int l'index
     */
    public function nextChoiceIndex(): int
    {
        $lastIndex = DB::table('choice_question')
            ->where('question_id', $this->id)
            ->max('position');

        return ((int) $lastIndex) + 1;
    }

    /**
     * Attache une nouvelle question à l'évaluation
     *
     * @param  int  $id  l'id du choix à ajouter
     */
    public function addChoice(int $id): void
    {
        $this->choices()->attach($id, [
            'position' => $this->nextChoiceIndex(),
        ]);
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }
}
