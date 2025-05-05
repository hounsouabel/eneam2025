<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionPresence extends Model
{
    use HasFactory;

    protected $table = 'session_presences';

    protected $fillable = [
        'session_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'enable_export',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'enable_export' => 'boolean',
    ];
    public function presences()
{
    return $this->hasMany(Presence::class, 'session_id', 'session_id');
}
}

