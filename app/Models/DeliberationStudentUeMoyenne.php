<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliberationStudentUeMoyenne extends Model
{
    use HasFactory;

    protected $table = 'deliberation_student_ue_moyennes';

    protected $fillable = [
        'resultat_id',
        'deliberation_ue_id',
        'moyenne',
    ];

    protected $casts = [
        'moyenne' => 'float',
    ];

    public function resultat()
    {
        return $this->belongsTo(Resultat::class);
    }

    public function deliberationUe()
    {
        return $this->belongsTo(DeliberationUe::class);
    }
}
