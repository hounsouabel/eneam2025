<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\CodeVerificationEtudiant;
use App\Mail\DeliberationCreated;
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
use App\Services\ExcelAnalyzer;
use Illuminate\Http\UploadedFile;
use App\Jobs\PublishAllDeliberationsJob;
use Illuminate\Support\Facades\Bus;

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
            // Validation du matricule et du code en session
            $etudiantId = session('etudiant_id');
            if (!$etudiantId) {
                throw new \Exception("Session expirée ou invalide. Veuillez vous reconnecter.");
            }

            $etudiant = Etudiant::find($etudiantId);
            if (!$etudiant) {
                throw new \Exception("Étudiant introuvable. Veuillez vous reconnecter.");
            }

            $matricule = $etudiant->matricule;

            Log::info("Code validé pour matricule: " . $matricule);
                // Récupérer l'étudiant
            $etudiant = Etudiant::with(['classe.filiere'])
                ->where('matricule', $matricule)
                ->first();

            if (!$etudiant) {
                Log::error("Étudiant avec matricule {$matricule} non trouvé");
                throw new \Exception("Étudiant non trouvé pour le matricule: " . $matricule);
            }

            if (!$etudiant->classe_id) {
                Log::error("Étudiant {$matricule} n'a pas de classe assignée");
                throw new \Exception("Aucune classe n'est assignée à votre compte. Veuillez contacter l'administration.");
            }

            Log::info("Recherche de délibération pour l'étudiant {$matricule} de la classe {$etudiant->classe_id}");

            // Délibération publiée la plus récente pour la classe de l'étudiant
            $deliberation = Deliberation::where('isPublier', true)
                ->whereHas('classes', function($query) use ($etudiant) {
                    $query->where('classe_id', $etudiant->classe_id);
                })
                ->with(['classes', 'annee'])
                ->latest('created_at')
                ->first();

            Log::info("Délibérations trouvées: " . Deliberation::where('isPublier', true)->count());
            Log::info("Délibérations pour la classe {$etudiant->classe_id}: " .
                Deliberation::where('isPublier', true)
                    ->whereHas('classes', function($query) use ($etudiant) {
                        $query->where('classe_id', $etudiant->classe_id);
                    })->count());
                if (!$deliberation) {
                // Debug : Essayer une recherche alternative
                Log::info("Recherche alternative via table classe_deliberations");

                $deliberationIds = DB::table('classe_deliberations')
                    ->where('classe_id', $etudiant->classe_id)
                    ->pluck('deliberation_id');

                Log::info("IDs délibérations trouvés pour classe {$etudiant->classe_id}: " . $deliberationIds->implode(','));

                if ($deliberationIds->isNotEmpty()) {
                    $deliberation = Deliberation::where('isPublier', true)
                        ->whereIn('id', $deliberationIds)
                        ->with(['classes', 'annee'])
                        ->latest('created_at')
                        ->first();

                    if ($deliberation) {
                        Log::info("Délibération trouvée via méthode alternative: {$deliberation->nom}");
                    }
                }
            }

            if (!$deliberation) {
                // Debug : Lister toutes les délibérations publiées
                $toutes = Deliberation::where('isPublier', true)->with('classes')->get();
                $debugInfo = $toutes->map(function($d) {
                    return "ID:{$d->id} - {$d->nom} - Classes: [" . $d->classes->pluck('id')->implode(',') . "]";
                })->implode(' | ');
                Log::info("Toutes les délibérations publiées: " . $debugInfo);

                // Recherche alternative : toute délibération publiée (fallback)
                $anyDeliberation = Deliberation::where('isPublier', true)->latest('created_at')->first();
                    if ($anyDeliberation) {
                    $classeNom = $etudiant->classe ? $etudiant->classe->nom : 'classe inconnue';
                    Log::error("Délibération publiée existe mais pas pour la classe {$etudiant->classe_id}. Délibération trouvée: {$anyDeliberation->nom}");
                    throw new \Exception("Aucune délibération n'est disponible pour votre classe ({$classeNom}) actuellement. Veuillez contacter l'administration.");
                } else {
                    Log::error("Aucune délibération publiée trouvée dans le système");
                    throw new \Exception("Aucune délibération n'est publiée actuellement. Veuillez contacter l'administration.");
                }
            }

            Log::info("Délibération trouvée: {$deliberation->nom} (ID: {$deliberation->id})");

            // Récupérer les notes de l'étudiant
            $notes = DeliberationNote::where('deliberation_id', $deliberation->id)
                ->where('matricule', $matricule)
                ->get();

            if ($notes->isEmpty()) {
                Log::error("Aucune note trouvée pour l'étudiant {$matricule} dans la délibération {$deliberation->id}");
                throw new \Exception("Aucun résultat n'a été trouvé pour votre matricule.");
            }
                // Injecter full_name et filtrer les semestres vides
            foreach ($notes as $note) {
                $note->full_name = $etudiant->nom . ' ' . $etudiant->prenoms;

                // Décoder et filtrer les données JSON
                if ($note->notes) {
                    $notesData = json_decode($note->notes, true);

                    if (isset($notesData['semestres']) && is_array($notesData['semestres'])) {
                        $semestresNonVides = [];
                            foreach ($notesData['semestres'] as $semestreKey => $semestre) {
                            // Vérifier si le semestre a des données non vides
                            $hasData = $this->semestreHasData($semestre);
                            Log::info("Semestre '{$semestre['nom']}' - Contient des données: " . ($hasData ? 'Oui' : 'Non'));

                            if ($hasData) {
                                $semestresNonVides[$semestreKey] = $semestre;
                            }
                        }

                        Log::info("Nombre de semestres avant filtrage: " . count($notesData['semestres']));
                        Log::info("Nombre de semestres après filtrage: " . count($semestresNonVides));

                        // Mettre à jour les données avec seulement les semestres non vides
                        $notesData['semestres'] = $semestresNonVides;
                        $note->notes = json_encode($notesData);
                    }
                }
            }

            Log::info("Notes filtrées pour l'étudiant {$matricule} - Nombre d'enregistrements: " . $notes->count());

            // Format de réponse pour l'API
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('deliberation.resultats')
                ]);
            }

            return view('frontend.deliberations.resultats', compact('deliberation', 'notes', 'etudiant'));




        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des résultats: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 500);
            }

            return redirect()->route('etudiant.acces')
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
    }    /**
     * Vérifie s'il existe une délibération finale pour la classe/année donnée
     */
    private function hasDeliberationFinale($classeId, $anneeId)
    {
        return Deliberation::whereHas('classes', function($query) use ($classeId) {
                $query->where('classe_id', $classeId);
            })
            ->where('annee_id', $anneeId)
            ->where(function ($query) {
                $query->where('nom', 'like', '%Délibération Finale%')
                      ->orWhere('nom', 'like', '%Deliberation finale avant réclamation%');
            })
            ->exists();
    }    /**
     * Trouve et supprime les délibérations existantes pour permettre l'écrasement par classe
     */
    private function findAndDeleteExistingDeliberations($classeId, $anneeId)
    {
        $existingDeliberations = Deliberation::whereHas('classes', function($query) use ($classeId) {
                $query->where('classe_id', $classeId);
            })
            ->where('annee_id', $anneeId)
            ->get();

        foreach ($existingDeliberations as $existing) {
            // Vérifier si c'est une délibération finale (ne pas écraser)
            if (str_contains($existing->nom, 'Délibération Finale') || str_contains($existing->nom, 'Deliberation finale avant réclamation')) {
                throw new \Exception("Impossible d'écraser une Délibération Finale. Les délibérations finales sont définitives.");
            }

            Log::info("Suppression de la délibération existante (écrasement par classe): {$existing->nom} (ID: {$existing->id})");

            // Supprimer les notes associées
            $existing->deliberation_notes()->delete();

            // Supprimer le fichier associé
            $classeDeliberation = $existing->classes()->first();
            if ($classeDeliberation && $classeDeliberation->pivot->document) {
                if (Storage::disk('public')->exists($classeDeliberation->pivot->document)) {
                    Storage::disk('public')->delete($classeDeliberation->pivot->document);
                }
            }

            // Détacher les relations et supprimer
            $existing->classes()->detach();
            $existing->delete();
        }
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
            'deliberations.*.type_deliberation' => 'required|string|in:Délibération avant réclamation,Délibération après réclamation,Deliberation finale avant réclamation,Délibération Finale,Rattrapage,Rattrapage après réclamation',
            'deliberations.*.semestre' => 'required|string|in:0,1,2',
            'deliberations.*.debut_reclamation' => 'nullable|date|after_or_equal:today',
            'deliberations.*.fin_reclamation' => 'nullable|date|after_or_equal:deliberations.*.debut_reclamation|after_or_equal:today',
            'deliberations.*.fichier_deliberation' => 'required|file|mimes:xlsx,xls',
            'deliberations.*.isPublier' => 'nullable|boolean',
        ], [
            'deliberations.*.debut_reclamation.after_or_equal' => 'La date de début de réclamation ne peut pas être antérieure à aujourd\'hui.',
            'deliberations.*.fin_reclamation.after_or_equal' => 'La date de fin de réclamation doit être postérieure ou égale à la date de début et ne peut pas être antérieure à aujourd\'hui.',
        ]);

        $annee = Annee::orderBy('id', 'desc')->firstOrFail();
        $classe = Classe::findOrFail($validatedData['classe_id']);
        $deliberationsArray = $validatedData['deliberations'];

        if ($this->hasDeliberationFinale($classe->id, $annee->id)) {
            return redirect()->back()
                ->with('error', 'Une Délibération Finale existe déjà pour cette classe. Les délibérations finales sont définitives et ne peuvent être modifiées.')
                ->withInput();
        }

        DB::beginTransaction();
        $storedFilePaths = [];

        try {
            $this->findAndDeleteExistingDeliberations($classe->id, $annee->id);

            foreach ($deliberationsArray as $index => $deliberationData) {
                $file = $request->file("deliberations.{$index}.fichier_deliberation");
                if (!$file || !$file->isValid()) {
                    throw new \Exception("Fichier invalide pour la délibération #".($index+1));
                }

                // Utiliser la nouvelle logique de nommage
                $semestreInfo = $this->generateDeliberationNameInfo($classe, $deliberationData['type_deliberation'], $deliberationData['semestre']);
                $nomComplet = $semestreInfo['label'];

                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('deliberations', $filename, 'public');
                $storedFilePaths[] = $filePath;
                $absoluteFilePath = Storage::disk('public')->path($filePath);

                $deliberation = Deliberation::create([
                    'nom' => $nomComplet,
                    'semestre' => $deliberationData['semestre'],
                    'debut_reclamation' => $deliberationData['debut_reclamation'] ?? null,
                    'fin_reclamation' => $deliberationData['fin_reclamation'] ?? null,
                    'isPublier' => isset($deliberationData['isPublier']) && $deliberationData['isPublier'] == '1',
                    'annee_id' => $annee->id,
                    'created_by' => Auth::id(),
                ]);

                ClasseDeliberation::create([
                    'document' => $filePath,
                    'deliberation_id' => $deliberation->id,
                    'classe_id' => $classe->id,
                ]);

                Excel::import(new DeliberationImport($deliberation->id, $absoluteFilePath), $absoluteFilePath);
            }

            DB::commit();

            $deliberationsPubliees = Deliberation::where('annee_id', $annee->id)
                ->where('isPublier', true)
                ->whereHas('classes', fn($q) => $q->where('classe_id', $classe->id))
                ->get();

            if ($deliberationsPubliees->isNotEmpty()) {
                foreach ($deliberationsPubliees as $deliberation) {
                    $this->sendDeliberationNotifications($classe->id, [], $deliberation);
                }
                return redirect()->route('deliberations.index')->with('success', 'Délibérations créées et publiées avec succès. Les étudiants ont été notifiés.');
            }

            return redirect()->route('deliberations.index')->with('success', 'Délibérations importées et créées avec succès.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de la création/importation: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            foreach ($storedFilePaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Génère le nom de la délibération et l'information de semestre.
     */
    private function generateDeliberationNameInfo(Classe $classe, string $typeDeliberation, string $semestreEnum): array
    {
        preg_match('/[1-3]/', $classe->nom, $matches);
        $anneeEtude = $matches[0] ?? null;

        if (!$anneeEtude) {
            if (stripos($classe->nom, '1') !== false) $anneeEtude = 1;
            elseif (stripos($classe->nom, '2') !== false) $anneeEtude = 2;
            elseif (stripos($classe->nom, '3') !== false) $anneeEtude = 3;
            else {
                // Fallback si l'année n'est pas trouvée
                $semestreLabel = 'Semestre Inconnu';
                if ($semestreEnum === '1') $semestreLabel = 'Semestres Impairs';
                if ($semestreEnum === '2') $semestreLabel = 'Semestres Pairs';
                if ($semestreEnum === '0') $semestreLabel = 'Annuel';
                return ['label' => "{$classe->nom} - {$typeDeliberation} - {$semestreLabel}"];
            }
        }

        $semestreLabel = '';
        if ($typeDeliberation === 'Délibération Finale' || $semestreEnum === '0') {
            $s1 = ($anneeEtude - 1) * 2 + 1;
            $s2 = $anneeEtude * 2;
            $semestreLabel = "Semestres {$s1} & {$s2}";
        } else {
            $semestrePair = $anneeEtude * 2;
            $semestreLabel = "Semestre {$semestrePair}";
        }

        return [
            'label' => "{$classe->nom} - {$typeDeliberation} - {$semestreLabel}"
        ];
    }    /**
     * Publie une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminPublish(Deliberation $deliberation)
    {
        $deliberation->update(['isPublier' => true]);

        // Envoyer les notifications aux étudiants concernés lors de la publication
        if ($deliberation->classes->isNotEmpty()) {
            $classeId = $deliberation->classes->first()->id;
            Log::info("Publication de la délibération {$deliberation->nom} - Envoi des notifications aux étudiants de la classe {$classeId}");
            $this->sendDeliberationNotifications($classeId, [], $deliberation);
        }

        return redirect()->route('deliberations.index')->with('success', 'La délibération a été publiée avec succès. Les étudiants ont été notifiés par email.');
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
    }    /**
     * Supprime une délibération pour l'administration.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminDestroy(Deliberation $deliberation)
    {
        // Bloquer la suppression des délibérations finales
        if (str_contains($deliberation->nom, 'Délibération Finale') || str_contains($deliberation->nom, 'Deliberation finale avant réclamation')) {
            return redirect()->route('deliberations.index')
                ->with('error', 'Impossible de supprimer une Délibération Finale. Les délibérations finales sont définitives.');
        }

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

    /**
     * Vérifie les délibérations existantes pour une classe donnée (AJAX)
     *
     * @param  int  $classeId
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkDeliberationFinale($classeId)
    {
        $annee = Annee::orderBy('id', 'desc')->firstOrFail();

        // Vérifier s'il existe une délibération finale
        $hasFinale = $this->hasDeliberationFinale($classeId, $annee->id);
          // Récupérer les délibérations existantes pour information
        $existingDeliberations = Deliberation::whereHas('classes', function($query) use ($classeId) {
                $query->where('classe_id', $classeId);
            })
            ->where('annee_id', $annee->id)
            ->get()
            ->map(function($deliberation) {
                // Extraire le type de délibération du nom
                $parts = explode(' - ', $deliberation->nom);
                $type = count($parts) >= 2 ? $parts[1] : $deliberation->nom;

                return [
                    'id' => $deliberation->id,
                    'nom' => $deliberation->nom,
                    'type' => $type,
                    'semestre' => $deliberation->semestre,
                    'is_finale' => str_contains($deliberation->nom, 'Délibération Finale') || str_contains($deliberation->nom, 'Deliberation finale avant réclamation')
                ];
            });

        return response()->json([
            'has_finale' => $hasFinale,
            'existing_deliberations' => $existingDeliberations,
            'can_create' => !$hasFinale,
            'message' => $existingDeliberations->isNotEmpty() ?
                'Toutes les délibérations existantes pour cette classe seront écrasées (progression LMD).' :
                'Aucune délibération existante pour cette classe.'
        ]);
    }

    /**
     * Méthode de débogage pour vérifier les délibérations et relations
     */
    public function debugDeliberations(Request $request)
    {
        $matricule = $request->get('matricule', '');

        if (!$matricule) {
            return response()->json(['error' => 'Matricule requis'], 400);
        }

        $etudiant = Etudiant::with(['classe'])->where('matricule', $matricule)->first();

        if (!$etudiant) {
            return response()->json(['error' => 'Étudiant non trouvé'], 404);
        }

        $deliberations = Deliberation::where('isPublier', true)->with(['classes'])->get();

        $debugInfo = [
            'etudiant' => [
                'matricule' => $etudiant->matricule,
                'nom' => $etudiant->nom . ' ' . $etudiant->prenoms,
                'classe_id' => $etudiant->classe_id,
                'classe_nom' => $etudiant->classe ? $etudiant->classe->nom : 'Aucune classe'
            ],
            'deliberations_publiees' => $deliberations->map(function($deliberation) {
                return [
                    'id' => $deliberation->id,
                    'nom' => $deliberation->nom,
                    'isPublier' => $deliberation->isPublier,
                    'classes_associees' => $deliberation->classes->pluck('id')->toArray(),
                    'classes_noms' => $deliberation->classes->pluck('nom')->toArray()
                ];
            }),
            'deliberations_pour_classe' => Deliberation::where('isPublier', true)
                ->whereHas('classes', function($query) use ($etudiant) {
                    $query->where('classe_id', $etudiant->classe_id);
                })
                ->with(['classes'])
                ->get()
                ->map(function($deliberation) {
                    return [
                        'id' => $deliberation->id,
                        'nom' => $deliberation->nom,
                        'isPublier' => $deliberation->isPublier
                    ];
                }),
            'relation_classe_deliberation' => DB::table('classe_deliberations')
                ->where('classe_id', $etudiant->classe_id)
                ->get()
        ];

        return response()->json($debugInfo);
    }    /**
     * Vérifie si un semestre contient des données non vides
     */
    private function semestreHasData($semestre)
    {
        // Vérifier si le semestre a un nom valide
        if (empty($semestre['nom']) || trim($semestre['nom']) === '') {
            return false;
        }

        // Vérifier s'il y a des UEs avec des données
        if (!isset($semestre['ues']) || !is_array($semestre['ues']) || empty($semestre['ues'])) {
            return false;
        }

        $hasValidData = false;

        // Parcourir chaque UE pour vérifier s'il y a des notes non vides
        foreach ($semestre['ues'] as $ueNom => $ue) {
            // Ignorer les UEs avec des noms vides
            if (empty(trim($ueNom))) {
                continue;
            }

            // Vérifier si l'UE a une moyenne valide
            if (isset($ue['moy']) && !is_null($ue['moy']) && $ue['moy'] !== '' && $ue['moy'] !== 0 && is_numeric($ue['moy'])) {
                $hasValidData = true;
                break;
            }

            // Vérifier s'il y a des ECUEs avec des notes valides
            if (isset($ue['ecues']) && is_array($ue['ecues'])) {
                foreach ($ue['ecues'] as $ecueNom => $ecueNote) {
                    // Ignorer les ECUEs avec des noms vides
                    if (empty(trim($ecueNom))) {
                        continue;
                    }

                    // Vérifier si la note est valide (non nulle, non vide, et numérique ou '-')
                    if (!is_null($ecueNote) && $ecueNote !== '' && $ecueNote !== 0 &&
                        ($ecueNote === '-' || is_numeric($ecueNote))) {
                        $hasValidData = true;
                        break 2; // Sortir des deux boucles
                    }
                }
            }
        }
          return $hasValidData;
    }    /**
     * Envoie les notifications email aux étudiants concernés par les nouvelles délibérations
     *
     * @param int $classeId
     * @param array $deliberationsArray
     * @param \App\Models\Deliberation|null $specificDeliberation
     * @return void
     */
    private function sendDeliberationNotifications($classeId, $deliberationsArray = [], $specificDeliberation = null)
    {
        try {
            Log::info("Début de l'envoi des notifications email pour la classe ID: {$classeId}");

            // Récupérer tous les étudiants de la classe avec une adresse email
            $etudiants = Etudiant::where('classe_id', $classeId)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->where('email', 'not like', '%@example.%')
                ->get();

            Log::info("Nombre d'étudiants trouvés avec email pour la classe {$classeId}: " . $etudiants->count());

            if ($etudiants->isEmpty()) {
                Log::warning("Aucun étudiant avec email trouvé pour la classe {$classeId}");
                return;
            }

            // Utiliser la délibération spécifique si fournie, sinon récupérer la dernière
            if ($specificDeliberation) {
                $deliberationPourNotification = $specificDeliberation;
                Log::info("Utilisation de la délibération spécifique: {$deliberationPourNotification->nom} (ID: {$deliberationPourNotification->id})");
            } else {
                // Récupérer la dernière délibération créée pour cette classe
                $deliberationPourNotification = Deliberation::whereHas('classes', function($query) use ($classeId) {
                        $query->where('classe_id', $classeId);
                    })
                    ->with(['annee'])
                    ->latest('created_at')
                    ->first();

                if ($deliberationPourNotification) {
                    Log::info("Délibération la plus récente trouvée: {$deliberationPourNotification->nom} (ID: {$deliberationPourNotification->id})");
                }
            }

            if (!$deliberationPourNotification) {
                Log::error("Aucune délibération trouvée pour envoyer les notifications");
                return;
            }

            $emailsEnvoyes = 0;
            $emailsErreur = 0;

            // Envoyer un email à chaque étudiant
            foreach ($etudiants as $etudiant) {
                try {
                    Log::info("Envoi d'email à {$etudiant->email} pour l'étudiant {$etudiant->matricule}");

                    Mail::to($etudiant->email)
                        ->send(new DeliberationCreated($etudiant, $deliberationPourNotification));

                    $emailsEnvoyes++;
                    Log::info("Email envoyé avec succès à {$etudiant->email}");

                } catch (\Exception $e) {
                    $emailsErreur++;
                    Log::error("Erreur lors de l'envoi d'email à {$etudiant->email}: " . $e->getMessage());
                }
            }

            Log::info("Notifications terminées - Emails envoyés: {$emailsEnvoyes}, Erreurs: {$emailsErreur}");

        } catch (\Exception $e) {
            Log::error("Erreur générale lors de l'envoi des notifications: " . $e->getMessage());
        }
    }

    /**
     * Affiche le formulaire d'importation multiple
     */
    public function adminImportMultiple()
    {
        return view('admin.deliberations.import-multiple');
    }

    /**
     * Analyse les fichiers uploadés et retourne les correspondances de classes
     */
    public function analyzeFiles(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|mimes:xlsx,xls|max:10240' // 10MB max
        ]);

        try {
            $analyzer = new ExcelAnalyzer();
            $results = [];
            $tempFiles = [];

            foreach ($request->file('files') as $index => $file) {
                // Stocker temporairement le fichier
                $tempPath = $file->store('temp_deliberations', 'local');
                $tempFiles[] = $tempPath;

                // Construire le chemin absolu correct
                $absolutePath = Storage::disk('local')->path($tempPath);

                Log::info("Fichier stocké temporairement: {$tempPath}");
                Log::info("Chemin absolu: {$absolutePath}");
                Log::info("Fichier existe: " . (file_exists($absolutePath) ? 'OUI' : 'NON'));

                // Analyser le fichier
                $analysis = $analyzer->analyzeFile($absolutePath);
                $analysis['temp_path'] = $tempPath;
                $analysis['original_name'] = $file->getClientOriginalName();

                $results[] = $analysis;
            }

            // Stocker les chemins temporaires en session pour le nettoyage ultérieur
            session(['temp_deliberation_files' => $tempFiles]);

            return response()->json([
                'success' => true,
                'results' => $results,
                'total_files' => count($results),
                'valid_files' => count(array_filter($results, fn($r) => $r['status'] === 'ok')),
                'files_with_issues' => count(array_filter($results, fn($r) => $r['status'] !== 'ok'))
            ]);

        } catch (\Exception $e) {
            // Nettoyer les fichiers temporaires en cas d'erreur
            if (isset($tempFiles)) {
                foreach ($tempFiles as $tempFile) {
                    if (Storage::disk('local')->exists($tempFile)) {
                        Storage::disk('local')->delete($tempFile);
                    }
                }
            }

            Log::error("Erreur lors de l'analyse des fichiers: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'analyse des fichiers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Traite l'importation multiple de délibérations
     */
    public function adminStoreMultiple(Request $request)
    {
        $validatedData = $request->validate([
            'semestres' => 'required|array|min:1',
            'semestres.*' => 'in:1,2,3,4,5,6,annuel',
            'type_deliberation' => 'required|string|in:Délibération avant réclamation,Délibération après réclamation,Deliberation finale avant réclamation,Délibération Finale,Rattrapage,Rattrapage après réclamation',
            'debut_reclamation' => 'nullable|date|after_or_equal:today',
            'fin_reclamation' => 'nullable|date|after:debut_reclamation',
            'files_data' => 'required|array|min:1',
            'files_data.*.temp_path' => 'required|string',
            'files_data.*.classe_id' => 'required|exists:classes,id',
            'files_data.*.original_name' => 'required|string',
            'isPublier' => 'nullable|string|in:true,false'
        ]);

        $globalConfig = $request->only('type_deliberation', 'semestres', 'debut_reclamation', 'fin_reclamation', 'isPublier');
        $globalConfig['user_id'] = Auth::id();

        $jobs = [];
        foreach ($validatedData['files_data'] as $fileData) {
            $jobs[] = new \App\Jobs\ProcessDeliberationFile($fileData, $globalConfig);
        }

        try {
            $batch = \Illuminate\Support\Facades\Bus::batch($jobs)
                ->then(function (\Illuminate\Bus\Batch $batch) {
                    // Tout les jobs ont été exécutés avec succès...
                    Log::info("Batch {$batch->id} terminé avec succès.");
                })->catch(function (\Illuminate\Bus\Batch $batch, \Throwable $e) {
                    // Un job du lot a échoué...
                    Log::error("Batch {$batch->id} a échoué. Erreur: " . $e->getMessage());
                })->finally(function (\Illuminate\Bus\Batch $batch) {
                    // Le lot est terminé (avec ou sans erreur)...
                    Log::info("Batch {$batch->id} est terminé.");
                    // Stocker dans la session un indicateur que le batch est terminé
                    \Illuminate\Support\Facades\Cache::put('batch_completed_'.$batch->id, true, 3600);
                })->name('Importation de délibérations')
                ->dispatch();

            // Stocker les informations importantes dans la session pour la page de statut
            session()->flash('batch_id', $batch->id);
            session()->flash('batch_file_count', count($validatedData['files_data']));
            session()->flash('batch_start_time', now()->toDateTimeString());

            // Corriger le nom du paramètre pour correspondre à la définition de la route
            return redirect()->route('deliberations.batch-status', ['batchId' => $batch->id])
                ->with('info', 'L\'importation des délibérations a commencé. Suivez la progression sur cette page.');

        } catch (\Exception $e) {
            Log::error("Erreur lors du lancement du batch: " . $e->getMessage());
            return redirect()->route('deliberations.import-multiple')
                ->with('error', 'Une erreur est survenue lors du lancement de l\'importation: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function batchStatus($batchId)
    {
        $batch = \Illuminate\Support\Facades\Bus::findBatch($batchId);
        return view('admin.deliberations.batch-status', compact('batch'));
    }

    public function batchStatusJson($batchId)
    {
        $batch = \Illuminate\Support\Facades\Bus::findBatch($batchId);
        return response()->json($batch);
    }

    /**
     * Convertit les semestres sélectionnés en information lisible
     */
    private function getSemestreInfo(array $semestres): string
    {
        if (in_array('annuel', $semestres)) {
            return 'Annuel';
        }

        $semestreLabels = [];
        foreach ($semestres as $semestre) {
            switch ($semestre) {
                case '1': case '3': case '5':
                    $semestreLabels[] = 'S' . $semestre;
                    break;
                case '2': case '4': case '6':
                    $semestreLabels[] = 'S' . $semestre;
                    break;
            }
        }

        return implode(', ', $semestreLabels);
    }

    /**
     * Convertit les semestres en valeur enum pour la base de données
     */
    private function convertSemestresToEnum(array $semestres): string
    {
        if (in_array('annuel', $semestres)) {
            return '0';
        }

        // Logique pour déterminer si c'est impair (1) ou pair (2)
        $impairs = array_intersect($semestres, ['1', '3', '5']);
        $pairs = array_intersect($semestres, ['2', '4', '6']);

        if (!empty($impairs) && empty($pairs)) {
            return '1';
        } elseif (empty($impairs) && !empty($pairs)) {
            return '2';
        } else {
            return '0'; // Mix ou autre cas
        }
    }

    public function publishAll(Request $request)
    {
        $unpublishedCount = Deliberation::where('isPublier', false)->count();

        if ($unpublishedCount === 0) {
            return redirect()->route('deliberations.index')->with('info', 'Aucune délibération à publier.');
        }

        $batch = Bus::batch([
            new PublishAllDeliberationsJob(),
        ])->then(function ($batch) {
            // Success
            Log::info("Batch {$batch->id} (Publish All) completed successfully.");
        })->catch(function ($batch, $e) {
            // Failure
            Log::error("Batch {$batch->id} (Publish All) failed. Error: " . $e->getMessage());
        })->name('Publication de toutes les délibérations')->dispatch();

        return redirect()->route('deliberations.index')
            ->with('success', "La publication en masse de {$unpublishedCount} délibération(s) a été lancée.")
            ->with('batch_id', $batch->id);
    }

    /**
     * Réinitialise le processus d'importation multiple en supprimant les fichiers temporaires.
     */
    public function resetImport(Request $request)
    {
        $request->validate([
            'temp_paths' => 'required|array',
            'temp_paths.*' => 'string'
        ]);

        $tempPaths = $request->input('temp_paths');
        $deletedCount = 0;

        foreach ($tempPaths as $path) {
            // Sécurité : s'assurer que le chemin est bien dans le dossier attendu
            if (str_starts_with($path, 'temp_deliberations/')) {
                if (Storage::disk('local')->exists($path)) {
                    Storage::disk('local')->delete($path);
                    $deletedCount++;
                }
            }
        }

        // Vider également la clé de session pour être sûr
        session()->forget('temp_deliberation_files');

        Log::info("Réinitialisation de l'importation multiple: {$deletedCount} fichier(s) temporaire(s) supprimé(s).");

        return response()->json(['success' => true, 'deleted_count' => $deletedCount]);
    }

    /**
     * Annule un traitement par batch en cours
     */
    public function batchCancel($batchId, Request $request)
    {
        try {
            $batch = Bus::findBatch($batchId);

            if (!$batch) {
                return redirect()->route('deliberations.index')
                    ->with('error', 'Traitement introuvable.');
            }

            if ($batch->finished()) {
                return redirect()->route('deliberations.batch-status', ['batchId' => $batchId])
                    ->with('info', 'Ce traitement est déjà terminé et ne peut pas être annulé.');
            }

            // Annuler le batch
            $batch->cancel();

            // Nettoyage des ressources pour les jobs non traités
            // Récupérer les jobs qui n'ont pas encore été traités
            $pendingJobs = DB::table('jobs')->where('payload', 'like', '%"batchId":"'.$batchId.'"%')->get();

            foreach ($pendingJobs as $job) {
                try {
                    $payload = json_decode($job->payload, true);
                    // Extraire la commande (le job) sérialisée
                    $command = unserialize($payload['data']['command']);

                    // Vérifier si le job est bien notre ProcessDeliberationFile et a un temp_path
                    if ($command instanceof \App\Jobs\ProcessDeliberationFile && isset($command->fileData['temp_path'])) {
                        $tempPath = $command->fileData['temp_path'];
                        if (Storage::disk('local')->exists($tempPath)) {
                            Storage::disk('local')->delete($tempPath);
                            Log::info("Fichier temporaire {$tempPath} supprimé suite à l'annulation du batch {$batchId}.");
                        }
                    }
                } catch (\Throwable $e) {
                    // Si la désérialisation échoue, on loggue l'erreur mais on continue le processus
                    Log::warning("Impossible de désérialiser un job en attente pour le nettoyage du batch {$batchId}. Erreur: " . $e->getMessage());
                    continue;
                }
            }

            Log::info("Batch {$batchId} annulé manuellement par l'utilisateur " . Auth::id());

            return redirect()->route('deliberations.batch-status', ['batchId' => $batchId])
                ->with('success', 'Le traitement a été annulé avec succès. Les tâches restantes ont été nettoyées.');

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'annulation du batch {$batchId}: " . $e->getMessage());

            return redirect()->route('deliberations.batch-status', ['batchId' => $batchId])
                ->with('error', 'Une erreur est survenue lors de l\'annulation: ' . $e->getMessage());
        }
    }
}
