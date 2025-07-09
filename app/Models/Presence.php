<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * Class Presence
 * 
 * @property int $id
 * @property int $user_id
 * @property int $cour_id
 * @property Carbon $date
 * @property bool $est_validee
 * @property string|null $localisation
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Cour $cour
 * @property User $user
 */
class Presence extends Model
{
    use SoftDeletes;

    protected $table = 'presences';

    protected $casts = [
        'user_id' => 'int',
        'cours_id' => 'int',
        'date_presence' => 'datetime',
        'est_validee' => 'bool'
    ];

    protected $fillable = [
        'user_id',
        'session_id',
        'cours_id',
        'date_presence',
        'est_validee',
        'localisation',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function etudiant()
{
    return $this->belongsTo(Etudiant::class, 'etudiant_id');
   
}
public function cour()
{
    return $this->belongsTo(Cour::class, 'cours_id');
}
public function cours()
{
    return $this->belongsTo(Cour::class, 'cours_id');
}
public function session()
{
    return $this->belongsTo(SessionPresence::class, 'session_id', 'session_id');
}

public function ue()
{
    return $this->belongsTo(\App\Models\Ue::class, 'ue_id');
}



}
