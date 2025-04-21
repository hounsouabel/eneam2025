<?php

namespace App\Imports;

use App\Models\Note;
use App\Models\Resultat;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NotesImport implements ToCollection, WithHeadingRow
{
    protected $deliberation;
    protected $errors = [];
    
    public function __construct($deliberation)
    {
        $this->deliberation = $deliberation;
    }
    
    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                // Process student data
                $student = User::where('matricule', $row['matricule'])->first();
                
                if (!$student) {
                    $this->errors[] = "Étudiant non trouvé: {$row['matricule']}";
                    continue;
                }
                
                // Create or update resultat
                $resultat = Resultat::updateOrCreate(
                    ['user_id' => $student->id, 'deliberation_id' => $this->deliberation->id],
                    [
                        'moyenne_generale' => $row['moyenne_generale'] ?? 0,
                        'credits_obtenus' => $row['credits_obtenus'] ?? 0,
                        'credits_cumules' => $row['credits_cumules'] ?? 0,
                        'nombre_ue_validees' => $row['nombre_ue_validees'] ?? 0,
                        'decision' => $row['decision'] ?? 'En attente',
                        'created_by' => auth()->id()
                    ]
                );
                
                // Create notes for each UE/ECUE
                // This part depends on your Excel structure
                $this->processNotes($row, $resultat);
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->errors[] = "Erreur: " . $e->getMessage();
        }
    }
    
    protected function processNotes($row, $resultat)
    {
        // Example implementation - adjust based on your Excel format
        Note::create([
            'resultat_id' => $resultat->id,
            'semestre' => $row['semestre'],
            'code_ue' => $row['code_ue'],
            'code_ecue1' => $row['code_ecue1'] ?? null,
            'note_ecue1' => $row['note_ecue1'] ?? null,
            'code_ecue2' => $row['code_ecue2'] ?? null,
            'note_ecue2' => $row['note_ecue2'] ?? null,
            'moyenne_ue' => $row['moyenne_ue'],
            'isRattrapage' => filter_var($row['rattrapage'] ?? 'false', FILTER_VALIDATE_BOOLEAN)
        ]);
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
}