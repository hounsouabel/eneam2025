<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Presence extends Model
{
    use SoftDeletes;

    protected $table = 'presences';

    protected $casts = [
        'etudiant_id' => 'integer',
        'ecue_id' => 'integer',
        'session_id' => 'integer',
        'date_presence' => 'datetime',
        'valide' => 'boolean',
    ];

    protected $fillable = [
        'etudiant_id',
        'ecue_id',
        'session_id',
        'date_presence',
        'status',
        'qr_code',
        'localisation',
        'valide',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }

    public function ecue()
    {
        return $this->belongsTo(Ecue::class, 'ecue_id');
    }

    public function session()
    {
        return $this->belongsTo(SessionPresence::class, 'session_id');
    }
    public function ue()
{
    return $this->ecue ? $this->ecue->ue : null;
}

}
