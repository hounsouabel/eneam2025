<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BinomeController extends Controller
{
    /**
     * Liste des binômes.
     */
    public function index()
    {
        $binomes = $binomes = Binome::with([
            'etudiant1',
            'etudiant2:id,nom,prenom,matricule',
            'maitre_memoire_attribue:id,nom,prenom',
            'choix_professeur_1:id,nom,prenom',
            'choix_professeur_2:id,nom,prenom',
            'choix_professeur_3:id,nom,prenom',
            'memoire:id,theme',
            'projet',
        ])
        ->orderBy('created_at', 'desc')
        ->select('id', 'statut_attribution','etudiant1_id', 'etudiant2_id', 'choix_professeur_1_id', 'choix_professeur_2_id', 'choix_professeur_3_id','maitre_memoire_attribue_id',)
        ->get();
        $titlepage = "Gestion des binômes";
        $title = "Binômes";

        return view('app.binomes.index', compact('binomes', 'titlepage', 'title'));
    }

    /**
     * Formulaire de creation.
     */
    public function create()
    {
        $titlepage = "Créer un département";
        $title = "Départements";

        return view('app.departements.create', compact('titlepage', 'title'));
    }

    /**
     * Création d'un nouveau département.
     */
    public function store(Request $request)
    {
        // // Validation des données
        // $validated = $request->validate([
        //     'code' => ['required', 'string', 'max:255', 'unique:departements,code'],
        //     'nom'  => ['required', 'string', 'max:255'],
        // ]);

        // // Création du département
        // Departement::create([
        //     'code' => $validated['code'],
        //     'nom' => $validated['nom'],
        //     'ufr_id' => 1, // UFR par défaut
        //     'slug' => Str::slug($validated['nom']), // Création automatique du slug
        //     //'created_by' => auth()->id(), // Si authentification disponible
        // ]);

        // return redirect()->route('departements.index')->with('success', 'Département créé avec succès.');
    }

    /**
     * Fiche de détails d'un département.
     */
    public function show(string $id)
    {
        // Non utilisé pour l'instant
        abort(404);
    }

    /**
     * Formulaire de mise à jour d'un département.
     */
    public function edit($id)
    {
        $etudiants = User::all();
        $professeurs = User::role('Enseignant')->get();

        $binome = Binome::findOrFail($id);
        $titlepage = "Modifier le binôme";
        $title = "Binôme";

        return view('app.binomes.edit', compact('binome', 'etudiants', 'professeurs', 'titlepage', 'title'));
    }

    /**
     * Mise à jour de l'enregistrement d'un département.
     */
    public function update(Request $request, $id)
{
    // 1. Validation des données
    $validatedData = $request->validate([
        // 'etudiant1_id' => 'required|exists:users,id',
        // 'etudiant2_id' => 'nullable|exists:users,id|different:etudiant1_id',
        // 'choix_professeur_1_id' => 'required|exists:users,id',
        // 'choix_professeur_2_id' => 'nullable|exists:users,id|different:choix_professeur_1_id',
        // 'choix_professeur_3_id' => 'nullable|exists:users,id|different:choix_professeur_1_id,different:choix_professeur_2_id',
        'maitre_memoire_attribue_id' => 'nullable|exists:users,id',
        // 'statut_attribution' => 'required|in:en attente,attribué,refusé'
    ], [
        // 'etudiant1_id.required' => 'La sélection du premier étudiant est obligatoire',
        // 'etudiant2_id.different' => 'Les deux étudiants doivent être différents',
        // 'choix_professeur_1_id.required' => 'Le premier choix de professeur est obligatoire',
        'exists' => 'Le :attribute sélectionné est invalide',
        'different' => 'Les choix doivent être distincts'
    ]);

    try {
        // 2. Récupération du binôme
        $binome = Binome::findOrFail($id);

        // 3. Vérification des contraintes métier supplémentaires
        if (empty($validatedData['maitre_memoire_attribue_id'])) {
            return back()->withErrors(['maitre_memoire_attribue_id' => 'Un maître de mémoire doit être attribué']);
        }
        // if ($validatedData['statut_attribution'] === 'attribué' && empty($validatedData['maitre_memoire_attribue_id'])) {
        //     return back()->withErrors(['maitre_memoire_attribue_id' => 'Un maître de mémoire doit être attribué lorsque le statut est "attribué"']);
        // }

        // 4. Mise à jour du binôme
        $binome->update([
            // 'etudiant1_id' => $validatedData['etudiant1_id'],
            // 'etudiant2_id' => $validatedData['etudiant2_id'],
            // 'choix_professeur_1_id' => $validatedData['choix_professeur_1_id'],
            // 'choix_professeur_2_id' => $validatedData['choix_professeur_2_id'],
            // 'choix_professeur_3_id' => $validatedData['choix_professeur_3_id'],
            'maitre_memoire_attribue_id' => $validatedData['maitre_memoire_attribue_id'],
            'statut_attribution' => 'Attribué',
            //'updated_by' => auth()->id() // Si vous suivez qui fait les modifications
        ]);

        // 5. Redirection avec message de succès
        return redirect()->route('binomes.index')
            ->with('success', 'Le binôme a été mis à jour avec succès.');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // Binôme non trouvé
        return back()->withErrors(['error' => 'Binôme introuvable.']);
    } catch (\Exception $e) {
        // Erreur générale
        Log::error('Erreur lors de la mise à jour du binôme: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour.']);
    }
}

    /**
     * Suppression (soft delete) d'un département de la base de donnée.
     */
    public function destroy(string $id)
    {
        $binome = Binome::findOrFail($id);

        $binome->delete(); // Soft delete

        return redirect()->route('binomes.index')->with('success', 'Binôme supprimé avec succès.');
    }
}
