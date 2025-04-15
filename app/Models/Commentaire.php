<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Commentaire
 * 
 * @property int $id
 * @property int|null $user_id
 * @property int|null $reclamation_id
 * @property string|null $intitule
 * @property string $contenu
 * @property string|null $slug
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property User $user
 * @property Reclamation $reclamation
 *
 * @package App\Models
 */
class Commentaire extends Model
{
    use SoftDeletes;

    protected $table = 'commentaires';

    protected $casts = [
        'user_id' => 'int',
        'reclamation_id' => 'int',
    ];

    protected $fillable = [
        'user_id',
        'reclamation_id',
        'intitule',
        'contenu',
        'slug',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Relation avec le modèle User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le modèle Reclamation.
     */
    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }
}