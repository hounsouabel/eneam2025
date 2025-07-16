<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Mail\CodeVerificationEtudiant;
use App\Models\AccessLog;
use App\Models\Defense;
use App\Models\Document;
use App\Models\Etudiant;
use App\Models\Fichier;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Entreprise;
use App\Models\GestionMemoires\Memoire;
use App\Models\GestionMemoires\Projet;
use App\Models\GestionMemoires\Stage;
use App\Models\ThesisAssignment;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Str;

class EtudiantController extends Controller
{
    /**
     * Affiche la page d'accès étudiant (formulaire matricule + question dynamique).
     *
     * @return \Illuminate\View\View
     */
    public function showAccessPage()
    {
        // Clear any existing session data
        session()->forget([
            'temp_matricule',
            'code_attendu',
            'code_sent_at',
        ]);

        // Check if étudiant already logged in
        if (session()->has('etudiant_id') && session('expires_at') > now()) {
            // Redirect to previous page if exists, otherwise to welcome page
            return redirect()->back()->withInput()->getTargetUrl() !== url()->current()
                ? redirect()->back()
                : redirect()->route('welcome');
        }

        return view('app.auth.etudiant');
    }

    /**
     * Vérifie le matricule et envoie un code de vérification par email.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkMatricule(Request $request)
    {
        $request->validate([
            'matricule' => ['required', 'string'],
        ]);

        $etudiant = Etudiant::where('matricule', $request->matricule)->first();

        if (!$etudiant) {
            return response()->json(['error' => 'Matricule invalide'], 400);
        }

        if (!$etudiant->email) {
            return response()->json(['error' => 'Aucun email associé à ce matricule'], 400);
        }

        // Generate a 6-digit verification code
        $code_attendu = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            // Send verification code by email
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            // Store verification data in session
            session([
                'temp_matricule' => $request->matricule,
                'code_attendu' => $code_attendu,
                'code_sent_at' => now(),
            ]);

            return response()->json([
                'question' => 'Entrez le code de vérification envoyé à votre adresse email',
                'email_hint' => $this->maskEmail($etudiant->email),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send verification email: ' . $e->getMessage());

            return response()->json(['error' => 'Erreur lors de l\'envoi du code. Veuillez réessayer.'], 500);
        }
    }

    /**
     * Vérifie le code de vérification et crée une session.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyAnswer(Request $request)
    {
        try {
            Log::info("Début de vérification du code pour la session: " . session()->getId());

            $request->validate([
                'answer' => ['required', 'string', 'size:6'],
            ]);

            $code = $request->answer;
            $matricule = session('temp_matricule');
            $code_attendu = session('code_attendu');
            $code_sent_at = session('code_sent_at');

            Log::info("Données de session - Matricule: " . ($matricule ? 'présent' : 'absent') .
                ", Code attendu: " . ($code_attendu ? 'présent' : 'absent') .
                ", Code envoyé à: " . ($code_sent_at ? $code_sent_at : 'absent'));

            // Check if session data exists
            if (!$matricule || !$code_attendu || !$code_sent_at) {
                Log::warning("Données de session manquantes pour la vérification du code");
                return response()->json(['error' => 'Session expirée. Veuillez recommencer.'], 400);
            }

            // Check if code is expired (10 minutes)
            if (now()->diffInMinutes($code_sent_at) > 10) {
                Log::warning("Code expiré pour le matricule: " . $matricule);
                session()->forget(['temp_matricule', 'code_attendu', 'code_sent_at']);
                return response()->json(['error' => 'Code expiré. Veuillez recommencer.'], 400);
            }

            // Verify the code
            if ($code !== $code_attendu) {
                Log::warning("Code incorrect fourni pour le matricule: " . $matricule . " (Code fourni: " . $code . ")");
                return response()->json(['error' => 'Code de vérification incorrect'], 400);
            }

            // Get student data
            $etudiant = Etudiant::where('matricule', $matricule)->first();

            if (!$etudiant) {
                Log::error("Étudiant non trouvé pour le matricule: " . $matricule);
                return response()->json(['error' => 'Identifiants invalides. Veuillez réessayer!'], 400);
            }

            Log::info("Code validé avec succès pour l'étudiant: " . $etudiant->matricule . " (ID: " . $etudiant->id . ")");

            // Create authenticated session
            session([
                'etudiant_id' => $etudiant->id,
                'expires_at' => now()->addMinutes(30),
            ]);

            // Clean up temporary session data
            session()->forget(['temp_matricule', 'code_attendu', 'code_sent_at']);

            // Log the access
            try {
                AccessLog::create([
                    'etudiant_id' => $etudiant->id,
                    'ip_address' => $request->ip(),
                    'accessed_at' => now(),
                    'action' => 'Accès via code de vérification email',
                ]);
            } catch (\Exception $logError) {
                // Log l'erreur mais continue le processus
                Log::warning('Erreur lors de l\'enregistrement du log d\'accès: ' . $logError->getMessage());
            }

            $redirectUrl = session()->pull('url.intended', route('welcome'));
            Log::info("Redirection vers: " . $redirectUrl);

            return response()->json(['redirect' => $redirectUrl]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification du code: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            return response()->json(['error' => 'Erreur serveur lors de la vérification'], 500);
        }
    }

    /**
     * Resend verification code
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resendCode(Request $request)
    {
        $matricule = session('temp_matricule');
        $code_sent_at = session('code_sent_at');

        if (!$matricule) {
            return response()->json(['error' => 'Session expirée. Veuillez recommencer.'], 400);
        }

        // Prevent spam - allow resend only after 1 minute
        if ($code_sent_at && now()->diffInSeconds($code_sent_at) < 60) {
            $waitTime = 60 - now()->diffInSeconds($code_sent_at);

            return response()->json(['error' => "Veuillez attendre {$waitTime} secondes avant de renvoyer le code."], 429);
        }

        $etudiant = Etudiant::where('matricule', $matricule)->first();

        if (!$etudiant || !$etudiant->email) {
            return response()->json(['error' => 'Erreur lors du renvoi du code'], 400);
        }

        // Generate new code
        $code_attendu = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
                'code_attendu' => $code_attendu,
                'code_sent_at' => now(),
            ]);

            return response()->json(['message' => 'Code renvoyé avec succès']);

        } catch (\Exception $e) {
            Log::error('Failed to resend verification email: ' . $e->getMessage());

            return response()->json(['error' => 'Erreur lors du renvoi du code'], 500);
        }
    }

    public function logout()
    {
        session()->forget([
            'etudiant_id',
            'expires_at',
            'temp_matricule',
            'code_attendu',
            'code_sent_at',
        ]);

        return redirect()->route('welcome');
    }

    /**
     * Mask email for security (show only first 2 chars and domain)
     */
    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return 'votre email';
        }

        $username = $parts[0];
        $domain = $parts[1];

        if (strlen($username) <= 2) {
            return $username . '***@' . $domain;
        }

        return substr($username, 0, 2) . '***@' . $domain;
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
     * Summary of depotMemoireLicence
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function depotMemoire(Request $request)
    {
        // Validation des champs
        $request->validate([
            'matricule_etudiant1' => [
                'required',
                'string',
                'max:255',
                Rule::exists('etudiants', 'matricule'),
            ],
            'matricule_etudiant2' => [
                'nullable',
                'string',
                'max:255',
                Rule::exists('etudiants', 'matricule'),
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

        // // Récupérer les utilisateurs correspondants
        $etudiant1 = Etudiant::where('matricule', $request->matricule_etudiant1)->first();
        $etudiant2 = $request->matricule_etudiant2 ? Etudiant::where('matricule', $request->matricule_etudiant2)->first() : null;

        // // Vérifier le rôle des utilisateurs
        // if (!$etudiant1 || !$etudiant1->hasRole('Etudiant')) {
        //     return back()->withErrors([
        //         'matricule_etudiant1' => 'Le matricule de l\'étudiant 1 est invalide ou n\'appartient pas à un étudiant.',
        //     ])->withInput();
        // }

        // if ($request->matricule_etudiant2 && (!$etudiant2 || !$etudiant2->hasRole('Etudiant'))) {
        //     return back()->withErrors([
        //         'matricule_etudiant2' => 'Le matricule de l\'étudiant 2 est invalide ou n\'appartient pas à un étudiant.',
        //     ])->withInput();
        // }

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
                    'annee_id' => getAnnee()->id,
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                // Store the file
                $request->file('fichier')->getSize();
                $path = $request->file('fichier')->store('memoires', 'local');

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
            return redirect()->route('etudiants.memoires.index')->with('success', 'Mémoire soumis avec succès !');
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

    public function depotMemoireFinal(Request $request){
        //
    }
    public function downloadMemoire($encriptedID)
    {

        try {
            $id = decryptid($encriptedID);

            if (is_null($id)) {
                abort(404, 'Lien de téléchargement invalide.');
            }

            $memoire = Memoire::with('fichier')->findOrFail($id);
            if ($memoire->statut !== 'Publié') {
                abort(403, 'Accès non autorisé.');
            }

            $fichier = $memoire->fichier;
            if (!$fichier || !Storage::disk('local')->exists($fichier->chemin)) {
                abort(404, message: 'Lien de téléchargement invalide.');
            }

            $fichier->telechargements++;
            $fichier->save();

            return Storage::download($fichier->chemin, $memoire->theme);
        } catch (\Exception $e) {
            Log::error('Erreur lors du téléchargement du mémoire: ' . $id . $e->getMessage());
            // Return error response
            return back()->withErrors([
                'general' => 'Echec du téléchargement. Veuillez réessayer plus tard.',
            ])->withInput();
        }
    }

    public function depotChoixEncadreur(Request $request) {

        $validated = $request->validate([
            //'matricule_etudiant2' => 'nullable|string|max:8|exists:etudiants,matricule',
            
            'theme' => 'required|string|max:255',
            'problematique' => 'required|string|max:500',
            'objectifs_principaux' => 'required|string|max:500',
            
            // 'encadreur1' => 'required|integer|exists:users, id',
            // 'encadreur2' => 'required|integer|exists:users, id|different:encadreur1',
            // 'encadreur3' => 'required|integer|exists:users, id|different:encadreur1|different:encadreur2',
        ]);

        // Etudiants
        $etudiant1 = Etudiant::where('matricule', session('etudiant_id'))->firstOrFail();
        dd($etudiant1);
        $etudiant2 = null;

         if ($request->matricule_etudiant2) {
            $etudiant2 = Etudiant::where('matricule', $validated['matricule_etudiant2'])->firstOrFail();

            // Vérifications : même classe, cycle, département
            if (
                optional($etudiant1->classe)->niveau !== optional($etudiant1->classe)->niveau ||
                optional($etudiant1->classe->cycle)->id !== optional($etudiant2->classe->cycle)->id ||
                optional($etudiant1->classe->departement)->id !== optional($etudiant2->classe->departement)->id
            ) {
                return redirect()->back()->withErrors([
                    'matricule_etudiant2' => 'Les deux étudiants doivent avoir le même niveau, cycle et département.'
                ])->withInput();
            }
        }

                    DB::beginTransaction();
        try {
        // 1. Création du binôme
            $binome = Binome::create([
                'etudiant1_id' => $etudiant1->id,
                'etudiant2_id' => $etudiant2?->id,
                'choix_professeur_1_id' => 1,
                'choix_professeur_2_id' => 1,
                'choix_professeur_3_id' => 1,
                
                // 'choix_professeur_1_id' => $validated['encadreur1'],
                // 'choix_professeur_2_id' => $validated['encadreur2'],
                // 'choix_professeur_3_id' => $validated['encadreur3'],
                'statut_attribution' => 'en attente',
                'created_by' => $etudiant1->matricule,
            ]);

            // 2. Création du projet
            Projet::create([
                'binome_id' => $binome->id,
                'titre' => $validated['theme'],
                'problematique' => $validated['problematique'],
                'objectifs' => $validated['objectifs_principaux'],
                'statut_validation' => 'En attente',
                'created_by' => $etudiant1->matricule,
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Binôme et projet créés avec succès.');

        } catch (Exception $e) {
            DB::rollBack();

            // Log the error
            Log::error('Erreur lors de la soumission des choix d\'encadreur: ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id() ?? session()->get('etudiant_id'),
            ]);

            // Return error response
            return back()->withErrors([
                'general' => 'Une erreur est survenue lors de la soumission. Veuillez réessayer ou contacter l\'administration.',
            ])->withInput();
           
        }
    }

    /**
     * Affiche la première page d'un PDF de mémoire comme image.
     */
    // public function showMemoirePreview($encriptedID)
    // {
    //     $id = decryptid($encriptedID);

    //     $memoire = Memoire::findOrFail($id);

    //     if (!$memoire->fichier || !Storage::disk('private')->exists($memoire->fichier->chemin)) {
    //         abort(404, 'Fichier de mémoire introuvable ou non lié sur le disque privé.');
    //     }

    //     // --- Récupérer le chemin absolu du fichier depuis le disque 'private' ---
    //     $pdfFilePath = Storage::disk('private')->path($memoire->fichier->chemin);

    //     // 2. Définir le chemin de stockage pour les prévisualisations d'images
    //     // Ces images DOIVENT être sur un disque public pour être affichées dans le navigateur.
    //     $previewDisk = Storage::disk('public'); // Utilise le disque 'public' pour l'accès web
    //     $previewDir = 'memoire_previews'; // Dossier où les images de prévisualisation seront stockées

    //     // Assurez-vous que le dossier de prévisualisation existe
    //     if (!$previewDisk->exists($previewDir)) {
    //         $previewDisk->makeDirectory($previewDir);
    //     }

    //     // 3. Générer un nom unique pour l'image de prévisualisation
    //     $imageFileName = Str::slug($memoire->theme) . '-' . $memoire->id . '.jpg';
    //     $imagePath = $previewDir . '/' . $imageFileName;
    //     $absoluteImagePath = $previewDisk->path($imagePath);

    //     // 4. Vérifier si l'image de prévisualisation existe déjà
    //     if (!$previewDisk->exists($imagePath)) {
    //         try {
    //             // Créer une instance de Pdf avec le chemin du fichier PDF sur le disque privé
    //             $pdf = new Pdf($pdfFilePath);

    //             // Définir la résolution (optionnel)
    //             $pdf->setResolution(300);

    //             // Enregistrer la première page sous forme d'image sur le disque public
    //             $pdf->saveImage($absoluteImagePath);

    //         } catch (\Exception $e) {
    //             // Gérer les erreurs de conversion
    //             return redirect()->back()->with('error', 'Impossible de générer l\'aperçu du PDF : ' . $e->getMessage());
    //         }
    //     }

    //     // 5. Passer l'URL de l'image à la vue
    //     $imageUrl = $previewDisk->url($imagePath);

    //     return view('memoires.preview', compact('memoire', 'imageUrl'));
    // }
}
