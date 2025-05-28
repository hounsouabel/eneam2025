<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliberationUe extends Model
{
    use HasFactory;

    protected $table = 'deliberation_ues';

    protected $fillable = [
        'deliberation_id',
        'nom',
        'code_ue', // Code de l'UE tel qu'il apparait dans le fichier
        'semestre', // Le semestre concerné (ex: "SEMESTRE 1", "SEMESTRE 2")
        // Ajoutez d'autres champs si nécessaire, comme les crédits de l'UE si fixes à ce niveau
    ];

    /**
     * La délibération à laquelle cette UE est rattachée.
     */
    public function deliberation()
    {
        return $this->belongsTo(Deliberation::class);
    }

    /**
     * Les ECUEs qui composent cette UE dans le cadre de cette délibération.
     */
    public function deliberationEcues()
    {
        return $this->hasMany(DeliberationEcue::class);
    }

    /**
     * Les moyennes obtenues par les étudiants pour cette UE dans le cadre de cette délibération.
     */
    public function deliberationStudentUeMoyennes()
    {
        return $this->hasMany(DeliberationStudentUeMoyenne::class);
    }
}
