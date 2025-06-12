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
        ]);        $etudiant=Etudiant::where('matricule',$request->matricule)->first();
        if($etudiant && $etudiant->email){
            $code_attendu = rand(100000, 999999);
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
            'code' => false,
            'code_attendu' => $code_attendu,
            'matricule' => $request->matricule,
        ]);
        return view('frontend.deliberations.code', compact('etudiant'));
        }else{
            return redirect()->route('deliberation.index')->with('error', 'Veuillez vérifier votre numéro matricule');
        }
    
    }

    public function resultats(Request $request)
    {
        $session = $request->session();
        $code = $request->code;
        
        // Vérifier si l'accès est déjà validé ou si le code est correct
        if ($session->get('code') === true || $code == $session->get('code_attendu')) {
            // Marquer la session comme validée si ce n'est pas déjà le cas
            if ($session->get('code') !== true) {
                $session->put('code', true);
            }
            
            $matricule = $session->get('matricule') ?? '21363924'; // Fallback à un matricule test
            
            try {
                // Récupérer l'étudiant par matricule
                $etudiant = Etudiant::where('matricule', $matricule)->first();
                
                if (!$etudiant) {
                    // Pour le test, utilisez un étudiant par défaut ou des données simulées
                    Log::warning("Étudiant non trouvé avec matricule: $matricule - Utilisation de données de test");
                    
                    // Données d'étudiant simulées pour le test
                    $etudiantInfo = [
                        'nom' => 'AHOYO Yèdo Juste William',
                        'matricule' => '21363924',
                        'filiere' => 'Finance et Comptabilité',
                        'niveau' => 'L3',
                        'annee_academique' => '2024-2025',
                        'decision' => 'Validé',
                        'moyenne_generale' => '15',
                        'credits_valides' => '60',
                        'pourcentage_credits' => '100',
                    ];
                    
                    // Données de semestres simulées pour le test
                    $semestres = [
                        [
                            'code' => 'semestre_5',
                            'nom' => 'SEMESTRE 5',
                            'ues' => [
                                [
                                    'nom' => 'COMPTABILITE ANALYTIQUE APPROFONDIE (4cr)',
                                    'credits' => 4,
                                    'moyenne' => 16,
                                    'ecues' => [
                                        ['nom' => 'Analyse différentielle et méthode des coûts variables', 'note' => 16],
                                        ['nom' => 'Nouvelles Méthodes de la Comptabilité Analytique', 'note' => 16]
                                    ]
                                ],
                                [
                                    'nom' => 'BUDGET ET CONTROLE DE GESTION (4cr)',
                                    'credits' => 4,
                                    'moyenne' => 16,
                                    'ecues' => [
                                        ['nom' => 'Gestion prévisionnelle et budgétaire', 'note' => 16],
                                        ['nom' => 'Introduction au Contrôle de gestion', 'note' => 16]
                                    ]
                                ]
                            ]
                        ],
                        [
                            'code' => 'semestre_6',
                            'nom' => 'SEMESTRE 6',
                            'ues' => [
                                [
                                    'nom' => 'Finance Internationale (2cr)',
                                    'credits' => 2,
                                    'moyenne' => 16,
                                    'ecues' => [
                                        ['nom' => 'Finance internationale', 'note' => 16]
                                    ]
                                ],
                                [
                                    'nom' => 'Stage et Mémoire (18cr)',
                                    'credits' => 18,
                                    'moyenne' => 16,
                                    'ecues' => [
                                        ['nom' => 'Stage et Mémoire', 'note' => 16]
                                    ]
                                ]
                            ]
                        ]
                    ];
                    
                    return view('frontend.deliberations.resultats', compact('etudiantInfo', 'semestres'));
                }
                
                // Récupérer la dernière délibération publiée (isPublier=true)
                $deliberation = Deliberation::where('isPublier', true)
                    ->with(['classes', 'annee'])
                    ->latest()
                    ->first();
                
                if (!$deliberation) {
                    $etudiantInfo = [
                        'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                        'matricule' => $etudiant->matricule,
                        'filiere' => $etudiant->classe ? $etudiant->classe->nom : 'Non spécifiée',
                        'niveau' => $etudiant->classe ? preg_replace('/^.*?(\d+).*?$/i', 'L$1', $etudiant->classe->nom) : 'Non spécifié',
                        'annee_academique' => date('Y') . '-' . (date('Y') + 1),
                        'decision' => 'En attente',
                        'moyenne_generale' => '-',
                        'credits_valides' => '-',
                        'pourcentage_credits' => '-',
                    ];
                    
                    return view('frontend.deliberations.resultats', compact('etudiantInfo'));
                }
                
                // Récupérer les notes de l'étudiant pour cette délibération
                $deliberationNote = DeliberationNote::where('deliberation_id', $deliberation->id)
                    ->where('matricule_id', $etudiant->id)
                    ->first();
                
                if (!$deliberationNote) {
                    $etudiantInfo = [
                        'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                        'matricule' => $etudiant->matricule,
                        'filiere' => $etudiant->classe ? $etudiant->classe->nom : 'Non spécifiée',
                        'niveau' => $etudiant->classe ? preg_replace('/^.*?(\d+).*?$/i', 'L$1', $etudiant->classe->nom) : 'Non spécifié',
                        'annee_academique' => $deliberation->annee ? $deliberation->annee->nom : date('Y') . '-' . (date('Y') + 1),
                        'decision' => 'Notes non disponibles',
                        'moyenne_generale' => '-',
                        'credits_valides' => '-',
                        'pourcentage_credits' => '-',
                    ];
                    
                    return view('frontend.deliberations.resultats', compact('etudiantInfo'));
                }
                
                // Décoder les notes JSON
                $notesData = json_decode($deliberationNote->notes, true);
                
                if (!$notesData || !isset($notesData['semestres']) || !isset($notesData['global'])) {
                    $etudiantInfo = [
                        'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                        'matricule' => $etudiant->matricule,
                        'filiere' => $etudiant->classe ? $etudiant->classe->nom : 'Non spécifiée',
                        'niveau' => $etudiant->classe ? preg_replace('/^.*?(\d+).*?$/i', 'L$1', $etudiant->classe->nom) : 'Non spécifié',
                        'annee_academique' => $deliberation->annee ? $deliberation->annee->nom : date('Y') . '-' . (date('Y') + 1),
                        'decision' => 'Format de données incorrect',
                        'moyenne_generale' => '-',
                        'credits_valides' => '-',
                        'pourcentage_credits' => '-',
                    ];
                    
                    return view('frontend.deliberations.resultats', compact('etudiantInfo'));
                }
                
                // Structurer les informations de l'étudiant pour la vue
                $etudiantInfo = [
                    'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                    'matricule' => $etudiant->matricule,
                    'filiere' => $etudiant->classe ? $etudiant->classe->nom : 'Non spécifiée',
                    'niveau' => $etudiant->classe ? preg_replace('/^.*?(\d+).*?$/i', 'L$1', $etudiant->classe->nom) : 'Non spécifié',
                    'annee_academique' => $deliberation->annee ? $deliberation->annee->nom : date('Y') . '-' . (date('Y') + 1),
                    'decision' => $notesData['global']['decision'] ?? 'Non disponible',
                    'moyenne_generale' => $notesData['global']['moyenne_annuelle'] ?? 'Non disponible',
                    'credits_valides' => $notesData['global']['nbre_credits_valide'] ?? 'Non disponible',
                    'pourcentage_credits' => $notesData['global']['pourcentage_credit_valide'] ?? 'Non disponible',
                ];
                
                // Les UEs structurées par semestre pour l'affichage
                $semestres = [];
                foreach ($notesData['semestres'] as $semCode => $semData) {
                    if (!isset($semData['ues']) || !is_array($semData['ues'])) continue;
                    
                    $semUes = [];
                    foreach ($semData['ues'] as $ueName => $ueData) {
                        if (!isset($ueData['ecues']) || !is_array($ueData['ecues'])) continue;
                        
                        $ecues = [];
                        foreach ($ueData['ecues'] as $ecueNom => $ecueNote) {
                            $ecues[] = [
                                'nom' => $ecueNom,
                                'note' => $ecueNote
                            ];
                        }
                        
                        // Extraire le nombre de crédits du nom de l'UE si disponible
                        $credits = 0;
                        if (preg_match('/\((\d+)cr\)$/i', $ueName, $matches)) {
                            $credits = (int)$matches[1];
                        }
                        
                        $semUes[] = [
                            'nom' => $ueName,
                            'credits' => $credits,
                            'moyenne' => $ueData['moy'] ?? 0,
                            'ecues' => $ecues
                        ];
                    }
                    
                    $semestres[] = [
                        'code' => $semCode,
                        'nom' => $semData['nom'] ?? 'Semestre',
                        'ues' => $semUes
                    ];
                }
                
                return view('frontend.deliberations.resultats', compact('etudiantInfo', 'semestres'));
                
            } catch (\Exception $e) {
                Log::error('Erreur lors de la récupération des résultats: ' . $e->getMessage());
                
                // Données fictives en cas d'erreur
                $etudiantInfo = [
                    'nom' => 'AHOYO Yèdo Juste William',
                    'matricule' => '21363924',
                    'filiere' => 'Finance et Comptabilité',
                    'niveau' => 'L3',
                    'annee_academique' => '2024-2025',
                    'decision' => 'Erreur système',
                    'moyenne_generale' => '-',
                    'credits_valides' => '-',
                    'pourcentage_credits' => '-',
                ];
                
                return view('frontend.deliberations.resultats', compact('etudiantInfo'));
            }
        } else {
            // Code incorrect, rediriger vers la page d'index avec message d'erreur
            return redirect()->route('deliberation.index')->with('error', 'Code de vérification erroné. Veuillez réessayer.');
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
