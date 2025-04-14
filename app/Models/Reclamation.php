<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Reclamation
 * 
 * @property int $user_id
 * @property int $formulaire_id
 * 
 * @property User $user
 * @property Formulaire $formulaire
 *
 * @package App\Models
 */
class Reclamation extends Model
{
    protected $table = 'reclamations';

    public $incrementing = false; // Clé primaire composée
    public $timestamps = false;

    protected $casts = [
        'user_id' => 'int',
        'formulaire_id' => 'int'
    ];

    protected $fillable = [
        'user_id',
        'formulaire_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class);
    }
}