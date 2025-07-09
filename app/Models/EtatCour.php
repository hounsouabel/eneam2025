<?php

namespace App\Models;
use App\Models\Programmation;
use Illuminate\Database\Eloquent\Model;

class EtatCour extends Model
{
    protected $fillable = ['programmation_id', 'date', 'statut'];

    
    public function programmation()
{
    return $this->belongsTo(Programmation::class, 'programmation_id');
}

}
