<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\CodeVerificationEtudiant;
use App\Models\Classe;
use App\Models\ClasseDeliberation;
use App\Models\DeliberationNote;
use App\Models\Etudiant;
use App\Models\Annee;
use App\Models\Deliberation;
use App\Imports\DeliberationImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DeliberationController extends Controller
{
    //
    public function index() {
        session([
        'code' => false,
        'code_attendu' => null,
        'matricule' => null,
        ]);
        return view('frontend.deliberations.index');
    }

    public function postMatricule(Request $request) {
        $request->validate([
            'matricule' => 'required',
        ]);
        
        $etudiant = Etudiant::where('matricule', $request->matricule)->first();
        
        if($etudiant && $etudiant->email){
            $code_attendu = rand(100000, 999999); 
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
                'code' => false,
                'code_attendu' => $code_attendu,
                'matricule' => $request->matricule,
            ]);
            
            // Format de réponse pour l'API
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'email' => $etudiant->email,
                    'message' => 'Code envoyé avec succès'
                ]);
            }
            
            // Format de réponse pour les requêtes normales (fallback)
            return view('frontend.deliberations.code', compact('etudiant'));
        } else {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Veuillez vérifier votre numéro matricule'
                ], 400);
            }
            
            return redirect()->route('deliberation.index')
                ->with('error', 'Veuillez vérifier votre numéro matricule');
        }
    }

    public function resultats(Request $request)
    {
        try {
            $session = $request->session();
            $code = $request->input('code');
            
            // Journaliser pour déboguer
            Log::info("Traitement de la requête resultats - Session code: " . ($session->get('code') ? 'true' : 'false') . 
                      ", Code reçu: " . ($code ? $code : 'non fourni') . 
                      ", Code attendu: " . ($session->get('code_attendu') ? $session->get('code_attendu') : 'non défini'));
            
            // Vérifier si le code est valide ou déjà validé
            if ($session->get('code') === true || ($code && $code == $session->get('code_attendu'))) {
                // Marquer le code comme validé
                $session->put('code', true);
                $matricule = $session->get('matricule');
                
                if (!$matricule) {
                    Log::error("Session matricule non défini dans resultats()");
                    throw new \Exception("Votre session a expiré. Veuillez recommencer.");
                }
                
                Log::info("Code validé pour matricule: " . $matricule);
                
                // Récupérer l'étudiant
                $etudiant = Etudiant::with(['classe.filiere'])
                    ->where('matricule', $matricule)
                    ->first();
                
                if (!$etudiant) {
                    Log::error("Étudiant avec matricule {$matricule} non trouvé");
                    throw new \Exception("Étudiant non trouvé pour le matricule: " . $matricule);
                }
                
                // Délibération publiée la plus récente
                $deliberation = Deliberation::where('isPublier', true)
                    ->with(['classes', 'annee'])
                    ->latest()
                    ->first();
                
                if (!$deliberation) {
                    Log::error("Aucune délibération publiée trouvée");
                    throw new \Exception("Aucune délibération n'est disponible actuellement.");
                }
                
                // Récupérer les notes de l'étudiant
                $notes = DeliberationNote::where('deliberation_id', $deliberation->id)
                    ->where('matricule', $matricule)
                    ->get();
                
                if ($notes->isEmpty()) {
                    Log::error("Aucune note trouvée pour l'étudiant {$matricule} dans la délibération {$deliberation->id}");
                    throw new \Exception("Aucun résultat n'a été trouvé pour votre matricule.");
                }
                
                // Injecter full_name
                foreach ($notes as $note) {
                    $note->full_name = $etudiant->nom . ' ' . $etudiant->prenoms;
                }
                
                // Format de réponse pour l'API
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true, 
                        'redirect' => route('deliberation.resultats')
                    ]);
                }

                return view('frontend.deliberations.resultats', compact('deliberation', 'notes', 'etudiant'));
            }
            
            // Si code invalide et requête AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Code de vérification erroné. Veuillez réessayer.'
                ], 400);
            }

            // Si code invalide et requête normale
            return redirect()->route('deliberation.index')
                             ->with('error', 'Code de vérification erroné. Veuillez réessayer.');
                             
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des résultats: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('deliberation.index')
                ->with('error', $e->getMessage() ?: 'Une erreur est survenue lors de la récupération des résultats.');
        }
    }


    /**
     * Affiche la liste de toutes les délibérations pour l'administration.
     *
     * @return \Illuminate\View\View
     */
    public function adminIndex()
    {
        $deliberations = Deliberation::with(['classes', 'annee'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.deliberations.index', compact('deliberations'));
    }
    
    /**
     * Affiche le formulaire de création d'une nouvelle délibération pour l'administration.
     *
     * @return \Illuminate\View\View
     */
    public function adminCreate()
    {
        $classes = Classe::orderBy('nom')->get();
        return view('admin.deliberations.create', compact('classes'));
    }

    /**
     * Stocke une nouvelle délibération et importe les données du fichier Excel.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminStore(Request $request)
    {
        $validatedData = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'deliberations' => 'required|array',
            'deliberations.*.nom_complet' => 'required|string|max:255',
            'deliberations.*.semestre' => 'required|string|in:0,1,2',
            'deliberations.*.debut_reclamation' => 'nullable|date',
            'deliberations.*.fin_reclamation' => 'nullable|date|after_or_equal:deliberations.*.debut_reclamation',
            'deliberations.*.fichier_deliberation' => 'required|file|mimes:xlsx,xls',
            'deliberations.*.isPublier' => 'nullable|boolean',
        ]);

        // Récupérer la dernière année académique par ID décroissant
        $annee = Annee::orderBy('id', 'desc')->firstOrFail();
        Log::info("Utilisation de la dernière année académique enregistrée: {$annee->nom} (ID: {$annee->id})");

        $classeId = $validatedData['classe_id'];
        $deliberationsArray = $validatedData['deliberations'];

        DB::beginTransaction();
        $storedFilePaths = []; 

        try {
            foreach ($deliberationsArray as $index => $deliberationData) {
                $file = $request->file("deliberations.{$index}.fichier_deliberation");

                if (!$file || !$file->isValid()) {
                    throw new \Exception("Fichier invalide ou non fourni pour la délibération #".($index+1));
                }

                $originalName = $file->getClientOriginalName();
                $filename = time() . '_' . uniqid() . '_' . $originalName; 
                $filePath = $file->storeAs('deliberations', $filename, 'public');
                $storedFilePaths[] = $filePath; 
                $absoluteFilePath = Storage::disk('public')->path($filePath);

                Log::info("Fichier de délibération stocké publiquement : {$filePath} (Absolu: {$absoluteFilePath}) pour l'item {$index}");

                if (!file_exists($absoluteFilePath)) {
                    throw new \Exception("Fichier non trouvé après stockage pour la délibération #".($index+1)." : " . $absoluteFilePath);
                }

                $deliberation = Deliberation::create([
                    'nom' => $deliberationData['nom_complet'],
                    'semestre' => $deliberationData['semestre'],
                    'debut_reclamation' => $deliberationData['debut_reclamation'] ?? null,
                    'fin_reclamation' => $deliberationData['fin_reclamation'] ?? null,
                    'isPublier' => isset($deliberationData['isPublier']) && $deliberationData['isPublier'] == '1', 
                    'annee_id' => $annee->id,
                    'created_by' => Auth::id(),
                ]);
                Log::info("Enregistrement Deliberation créé avec ID: {$deliberation->id} pour l'item {$index}");

                ClasseDeliberation::create([
                    'document' => $filePath,
                    'deliberation_id' => $deliberation->id,
                    'classe_id' => $classeId,
                ]);
                Log::info("Enregistrement ClasseDeliberation créé pour Deliberation ID: {$deliberation->id} et Classe ID: {$classeId}");

                $import = new DeliberationImport($deliberation->id, $absoluteFilePath);
                Excel::import($import, $absoluteFilePath);
                Log::info("Importation des données Excel terminée pour Deliberation ID: {$deliberation->id}");
            }

            DB::commit();
            Log::info("Toutes les délibérations ont été importées et créées avec succès.");
            return redirect()->route('deliberations.index')->with('success', 'Délibérations importées et créées avec succès.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de la création/importation des délibérations: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            
            foreach ($storedFilePaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                    Log::info("Fichier {$path} supprimé suite à une erreur de transaction.");
                }
            }
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'importation : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Publie une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminPublish(Deliberation $deliberation)
    {
        $deliberation->update(['isPublier' => true]);
        return redirect()->route('deliberations.index')->with('success', 'La délibération a été publiée avec succès.');
    }

    /**
     * Télécharge le fichier Excel original d'une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
     */
    public function adminDownload(Deliberation $deliberation)
    {
        // Récupérer la classe délibération associée
        $classeDeliberation = $deliberation->classes()->first()->pivot;
        
        if (empty($classeDeliberation->document) || !Storage::disk('public')->exists($classeDeliberation->document)) {
            return redirect()->route('deliberations.index')->with('error', 'Le fichier de la délibération est introuvable.');
        }

        $originalFileName = basename($classeDeliberation->document);

        return Storage::disk('public')->download($classeDeliberation->document, $originalFileName);
    }

    /**
     * Affiche les détails d'une délibération spécifique pour l'administration.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\View\View
     */
    public function adminShow(Deliberation $deliberation)
    {
        $deliberation->load(['classes', 'annee', 'deliberation_notes']); // charger toutes les notes
        // Récupérer tous les matricules distincts des notes
        $matricules = $deliberation->deliberation_notes->pluck('matricule')->unique();
        // Charger les étudiants correspondants et les indexer par matricule
        $students = \App\Models\Etudiant::whereIn('matricule', $matricules)->get()->keyBy('matricule');
        // Ajouter le nom complet dans chaque note
        foreach ($deliberation->deliberation_notes as $note) {
            $note->full_name = isset($students[$note->matricule])
                ? $students[$note->matricule]->nom . ' ' . $students[$note->matricule]->prenoms
                : null;
        }
        return view('admin.deliberations.show', compact('deliberation'));
    }

    /**
     * Affiche le formulaire d'édition d'une délibération pour l'administration.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\View\View
     */
    public function adminEdit(Deliberation $deliberation)
    {
        $classes = Classe::orderBy('nom')->get();
        return view('admin.deliberations.edit', compact('deliberation', 'classes'));
    }

    /**
     * Met à jour une délibération existante pour l'administration.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminUpdate(Request $request, Deliberation $deliberation)
    {
        $request->validate([
            'nom' => 'required|string',
            'semestre' => 'required|string|in:0,1,2',
            'classe_id' => 'required|exists:classes,id',
            'debut_reclamation' => 'nullable|date',
            'fin_reclamation' => 'nullable|date',
            'isPublier' => 'nullable|boolean',
            // Ne pas permettre la modification du document ici, ou gérer séparément
        ]);

        $deliberation->update([
            'nom' => $request->input('nom'),
            'semestre' => $request->input('semestre'),
            'debut_reclamation' => $request->input('debut_reclamation'),
            'fin_reclamation' => $request->input('fin_reclamation'),
            'isPublier' => $request->has('isPublier'),
            'updated_by' => Auth::id(),
        ]);

        // Mettre à jour la relation avec la classe si elle a changé
        $classeDeliberation = $deliberation->classes()->first();
        if ($classeDeliberation && $classeDeliberation->id != $request->input('classe_id')) {
            // Remplacer l'association
            $deliberation->classes()->detach();
            $deliberation->classes()->attach($request->input('classe_id'), ['document' => $classeDeliberation->pivot->document]);
        }

        return redirect()->route('deliberations.index')->with('success', 'Délibération mise à jour avec succès.');
    }

    /**
     * Supprime une délibération pour l'administration.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminDestroy(Deliberation $deliberation)
    {
        DB::beginTransaction();
        try {
            // Récupérer le document avant de supprimer la relation
            $classeDeliberation = $deliberation->classes()->first();
            $documentPath = $classeDeliberation ? $classeDeliberation->pivot->document : null;
            
            // Supprimer les notes associées
            $deliberation->deliberation_notes()->delete();
            
            // Détacher les relations avec les classes
            $deliberation->classes()->detach();
            
            // Supprimer le fichier stocké
            if ($documentPath && Storage::disk('public')->exists($documentPath)) {
                Storage::disk('public')->delete($documentPath);
            }
            
            // Supprimer la délibération elle-même
            $deliberation->delete();

            DB::commit();
            return redirect()->route('deliberations.index')->with('success', 'Délibération et données associées supprimées avec succès.');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de la suppression de la délibération: " . $e->getMessage());
            return redirect()->route('deliberations.index')->with('error', 'Une erreur est survenue lors de la suppression: ' . $e->getMessage());
        }
    }
}
