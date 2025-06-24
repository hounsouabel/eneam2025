<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\Defense;
use App\Models\Document;
use App\Models\Fichier;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Entreprise;
use App\Models\GestionMemoires\Memoire;
use App\Models\GestionMemoires\Stage;
use App\Models\ThesisAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    /**
     * Affiche la page d'accès étudiant (formulaire matricule + question dynamique).
     *
     * @return \Illuminate\View\View
     */
    public function showAccessPage()
    {
        return view('app.auth.etudiant');
    }

    /**
     * Vérifie le matricule via API et renvoie la question secrète.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkMatricule(Request $request)
    {
        $request->validate([
            'matricule' => ['required', 'string'],
        ]);
        $etudiant = User::
            // role('etudiant')->
            where('matricule', $request->matricule)->first();

        if (! $etudiant) {
            return response()->json(['error' => 'Matricule invalide'], 400);
        }

        // Stocker matricule en session pour la vérification ultérieure
        session(['temp_matricule' => $request->matricule]);

        return response()->json([
            'question' => 'Quels sont les 4 derniers chiffres de votre numéro de téléphone ?',
        ]);
    }

    public function logout() {
        session()->forget(['etudiant_id', 'expires_at', 'temp_matricule']);

        return redirect()->route('welcome');
    }

    /**
     * Vérifie la réponse à la question secrète et crée une session.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyAnswer(Request $request)
    {
        try {
            $request->validate([
                'answer' => ['required', 'string'],
            ]);

            $answer = $request->answer;
            $matricule = session('temp_matricule');

            if (! $matricule) {
                return response()->json(['error' => 'Session expirée. Veuillez recommencer.'], 400);
            }

            $etudiant = User
                // role('etudiant')->
                ::where('matricule', $matricule)->first();

            if (! $etudiant) {
                return response()->json(['error' => 'Identifiants invalides. Veuillez réessayer!'], 400);
            }

            $phone = $etudiant->telephone;

            if (! $phone) {
                return response()->json(['error' => 'Numéro de téléphone non trouvé.'], 400);
            }

            $phoneWithouSpace = str_replace(' ', '', $phone);
            $lastFour = substr($phoneWithouSpace, -4);

            if ($answer !== $lastFour) {
                return response()->json(['error' => 'Réponse incorrecte'], 400);
            }

            // Success logic...
            session(['etudiant_id' => $etudiant->id, 'expires_at' => now()->addMinutes(30)]);
            session()->forget('temp_matricule');

            AccessLog::create([
                'user_id' => $etudiant->id,
                'ip_address' => $request->ip(),
                'accessed_at' => now(),
                'action' => 'Accès via question secrète',
            ]);

            $redirectUrl = session()->pull('url.intended', route('welcome'));

            return response()->json(['redirect' => $redirectUrl]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Affiche le tableau de bord étudiant.
     *
     * @return \Illuminate\View\View
     */
    // public function dashboard()
    // {
    //     $etudiant = User::findOrFail(session('etudiant_id'));
    //     $defense = Defense::where('student_id', $etudiant->id)->first();
    //     $documents = Document::where('student_id', $etudiant->id)->get();
    //     $thesisAssignment = ThesisAssignment::where('student_id', $etudiant->id)->first();

    //     return view('etudiant.dashboard', compact('etudiant', 'defense', 'documents', 'thesisAssignment'));
    // }

    /**
     * Gère l'upload de documents par l'étudiant.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    // public function uploadDocument(Request $request)
    // {
    //     $request->validate(['file' => 'required|file|mimes:pdf|max:10240']);
    //     $etudiant = User::findOrFail(session('etudiant_id'));

    //     $file = $request->file('file')->store('documents');
    //     Document::create([
    //         'student_id' => $etudiant->id,
    //         'file_path' => $file,
    //         'type' => $request->input('type', 'memoire') // Valeur par défaut
    //     ]);

    //     return back()->with('success', 'Document soumis');
    // }


    /**
     * Summary of depotMemoireLicence
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function depotMemoireLicence(Request $request)
    {
        // Validation des champs
        $request->validate([
            'matricule_etudiant1' => [
                'required',
                'string',
                'max:255',
                Rule::exists('users', 'matricule'),
            ],
            'matricule_etudiant2' => [
                'nullable',
                'string',
                'max:255',
                Rule::exists('users', 'matricule'),
            ],
            'maitre_stage' => 'required|string|max:255',
            'contact_maitre_stage' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'entreprise_nom' => 'required|string|max:255',
            'entreprise_adresse' => 'required|string|max:255',
            'theme' => 'required|string|max:255',
            'resume' => 'required|string|max:5000', // Approx. 500 mots
            'mots_cles' => 'required|string|max:255',
            'fichier' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ], [
            'matricule_etudiant1.exists' => 'Le matricule de l\'étudiant 1 est invalide.',
            'matricule_etudiant2.exists' => 'Le matricule de l\'étudiant 2 est invalide.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        // Récupérer les utilisateurs correspondants
        $etudiant1 = User::where('matricule', $request->matricule_etudiant1)->first();
        $etudiant2 = $request->matricule_etudiant2 ? User::where('matricule', $request-> matricule_etudiant2)->first() : null;

        // Vérifier le rôle des utilisateurs
        if (!$etudiant1 || !$etudiant1->hasRole('Etudiant')) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Le matricule de l\'étudiant 1 est invalide ou n\'appartient pas à un étudiant.',
            ])->withInput();
        }

        if ($request->matricule_etudiant2 && (!$etudiant2 || !$etudiant2->hasRole('Etudiant'))) {
            return back()->withErrors([
                'matricule_etudiant2' => 'Le matricule de l\'étudiant 2 est invalide ou n\'appartient pas à un étudiant.',
            ])->withInput();
        }

        // Vérifier que les deux étudiants sont en binôme
        $binome = Binome::where('etudiant1_id', $etudiant1->id)
            ->where(function ($query) use ($etudiant2) {
                if ($etudiant2) {
                    $query->where('etudiant2_id', $etudiant2->id);
                } else {
                    $query->whereNull('etudiant2_id');
                }
            })
            ->first();

        if (!$binome) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Les étudiants ne font pas partie du même binôme.',
                'matricule_etudiant2' => 'Les étudiants ne font pas partie du même binôme.',
            ])->withInput();
        }

        // Vérifier si le binôme a déjà envoyé la version finale statut du mémoire
        $existingMemoire = Memoire::where('binome_id', $binome->id)
            ->where('statut', 'validé')
            ->first();

        if ($existingMemoire) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Ce binôme a déjà un mémoire validé.',
                'matricule_etudiant2' => 'Ce binôme a déjà un mémoire validé.',
            ])->withInput();
        }

        try {
            $memoire = DB::transaction(function () use ($request, $binome, $etudiant1) {
                // Check for existing enterprise or create new
                $entreprise = Entreprise::where('nom', $request->entreprise_nom)
                    ->where('adresse', $request->entreprise_adresse)
                    ->first();

                if (!$entreprise) {
                    $entreprise = Entreprise::create([
                        'nom' => $request->entreprise_nom,
                        'adresse' => $request->entreprise_adresse,
                        'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                    ]);
                }

                // Create stage
                $stage = Stage::create([
                    'maitre_stage' => $request->maitre_stage,
                    'contact_maitre_stage' => $request->contact_maitre_stage,
                    'service' => $request->service,
                    'date_debut' => $request->date_debut,
                    'date_fin' => $request->date_fin,
                    'etudiant_id' => $etudiant1->id,
                    'entreprise_id' => $entreprise->id,
                    'annee_id' => null, // Set to null or a default value
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                // Store the file
                $path = $request->file('fichier')->store('memoires', 'public');

                // Create fichier record
                $fichier = Fichier::create([
                    'chemin' => $path,
                    'type_document' => 'memoire',
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                // Create mémoire record
                $memoire = Memoire::create([
                    'theme' => $request->theme,
                    'resume' => $request->resume,
                    'mots_cles' => $request->mots_cles,
                    'statut' => 'soumis',
                    'fichier_id' => $fichier->id,
                    'binome_id' => $binome->id,
                    'stage_id' => $stage->id, // Link to stage
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                return $memoire;
            });

            // Message de succès
            return redirect()->route('depot-memoire')->with('success', 'Mémoire soumis avec succès !');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Erreur lors de la soumission du mémoire: ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id() ?? session()->get('etudiant_id'),
            ]);

            // Return error response
            return back()->withErrors([
                'general' => 'Une erreur est survenue lors de la soumission. Veuillez réessayer ou contacter l\'administrateur.',
            ])->withInput();
        }
    }
}
