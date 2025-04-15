<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Notification
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string|null $intitule
 * @property string $contenu
 * @property string|null $lien_associe
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class Notification extends Model
{
    use SoftDeletes;

    protected $table = 'notifications';

    protected $casts = [
        'user_id' => 'int',
    ];

    protected $fillable = [
        'user_id',
        'intitule',
        'contenu',
        'lien_associe',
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
}