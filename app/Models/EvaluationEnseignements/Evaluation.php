<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\EvaluationEnseignements;

use App\Models\Cour;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Class Evaluation
 *
 * @property int $id
 * @property string $titre
 * @property string $description
 * @property Carbon|null $date_expiration
 * @property int $cour_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Cour $cour
 * @property Collection|Question[] $questions
 * @property Collection|Soumission[] $soumissions
 */
class Evaluation extends Model
{
    protected $table = 'evaluations';

    protected $casts = [
        'date_expiration' => 'datetime',
        'cour_id' => 'int',
    ];

    protected $fillable = [
        'titre',
        'description',
        'date_expiration',
        'cour_id',
    ];

    public function cour(): BelongsTo
    {
        return $this->belongsTo(Cour::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class)
            ->withPivot('id', 'position')
            ->orderByPivot('position')
            ->withTimestamps();
    }

    /**
     * Retourne le prochain index utilisable pour les questions
     *
     * @return int l'index
     */
    public function nextQuestionIndex(): int
    {
        // $lastIndex = $this->questions()->max('pivot_position');

        // TODO: Analyser pourquoi le ligne commentée ci-dessus ne
        // march pas
        $lastIndex = DB::table('evaluation_question')
            ->where('evaluation_id', $this->id)
            ->max('position');

        return ((int) $lastIndex) + 1;
    }

    /**
     * Attache une nouvelle question à l'évaluation
     *
     * @param  int  $id  l'id de la question à ajouter
     */
    public function addQuestion(int $id): void
    {
        $this->questions()->attach($id, [
            'position' => $this->nextQuestionIndex(),
        ]);
    }

    /**
     * Detacher une question de l'evaluation
     *
     * @param  int  $id  l'id de la question à detacher
     */
    public function removeQuestion(int $id): void
    {
        $this->questions()->detach($id);
    }

    public function soumissions(): HasMany
    {
        return $this->hasMany(Soumission::class);
    }
}
