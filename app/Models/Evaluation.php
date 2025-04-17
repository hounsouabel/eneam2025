<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->belongsToMany(Question::class)->withPivot('evaluation_question');
    }

    public function soumissions(): HasMany
    {
        return $this->hasMany(Soumission::class);
    }
}
