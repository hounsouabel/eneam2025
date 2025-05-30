<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use App\Models\GestionReclamation\Quittance;
use Illuminate\Http\Request;

class FormulaireApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:255',
            'classe' => 'required|string|max:255',
            'date_delibaration' => 'required|date',
            'date_demande' => 'required|date',
            'semestre_concerne' => 'required|string|max:10',
            'matiere' => 'required|string|max:255',
            'type_reclamation' => 'required|array',
            'probleme' => 'nullable|string',
            'quittance' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // Gestion quittance
        $quittance_id = null;
        if ($request->hasFile('quittance')) {
            $file = $request->file('quittance')->store('quittances', 'public');
            $quittance = Quittance::create([
                'file_path' => $file,
                'is_valid' => false,
            ]);
            $quittance_id = $quittance->id;
        }

        // On concatène les types de réclamation (le JS gère déjà "Autres")
        $type_reclamation = implode(', ', $request->type_reclamation);

        // Enregistrement
        $formulaire = Formulaire::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'matricule' => $validated['matricule'],
            'classe' => $validated['classe'],
            'date_delibaration' => $validated['date_delibaration'],
            'date_demande' => $validated['date_demande'],
            'semestre_concerne' => $validated['semestre_concerne'],
            'matiere' => $validated['matiere'],
            'type_reclamation' => $type_reclamation,
            'probleme' => $validated['probleme'],
            'quittance_id' => $quittance_id,
        ]);

        return response()->json(['success' => true, 'message' => 'Réclamation enregistrée', 'data' => $formulaire]);
    }
}