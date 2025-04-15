<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Deliberation
 * 
 * @property int $id
 * @property string $nom
 * @property string $type
 * @property string $document
 * @property Carbon $date
 * @property bool $isfinal
 * @property string $semestre
 * @property string $decision
 * @property string $annee_academique
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Formulaire[] $formulaires
 *
 * @package App\Models
 */
class Deliberation extends Model
{
    protected $table = 'deliberations';

    protected $casts = [
        'isfinal' => 'boolean',
        'date' => 'date',
    ];

    protected $fillable = [
        'nom',
        'type',
        'document',
        'date',
        'isfinal',
        'semestre',
        'decision',
        'annee_academique',
    ];

    /**
     * Relation avec le modèle Formulaire.
     */
    public function formulaires()
    {
        return $this->hasMany(Formulaire::class);
    }
}