<?php

namespace App\Models\GestionReclamation;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\GestionReclamation\Formulaire;

/**
 * Class Quittance
 * 
 * @property int $id
 * @property string $file_path
 * @property string|null $reference
 * @property string|null $payer_name
 * @property float|null $amount
 * @property bool $is_valid
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @package App\Models\GestionReclamation
 */
class Quittance extends Model
{
    protected $table = 'quittances';

    protected $casts = [
        'amount' => 'float',
        'is_valid' => 'boolean',
    ];

    protected $fillable = [
        'file_path',
        'reference',
        'payer_name',
        'amount',
        'is_valid',
    ];

    public function formulaires()
    {
        return $this->hasMany(Formulaire::class);
    }
}

