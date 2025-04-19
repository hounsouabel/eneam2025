<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Evaluation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'date_expiration' => 'datetime',
    ];

    /* TODO: Ajouter la fonction hasMany au model de Cours */
    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class)
            ->withPivot('position')
            ->orderByPivot('position');
    }

    /**
     * Retourne le prochain index utilisable pour les questions
     *
     * @return l'index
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
     * @param int $id l'id de la question à ajouter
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
     * @param int $id l'id de la question à detacher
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
