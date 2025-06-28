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
use App\Models\GestionMemoires\Memoire;
use App\Models\ThesisAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
        // Clear any existing session data
        session()->forget([
            'temp_matricule',
            'code_attendu',
            'code_sent_at',
        ]);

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

        if (! $etudiant) {
            return response()->json(['error' => 'Matricule invalide'], 400);
        }

        if (! $etudiant->email) {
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
            Log::error('Failed to send verification email: '.$e->getMessage());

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
            if (! $matricule || ! $code_attendu || ! $code_sent_at) {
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

            if (! $etudiant) {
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

        if (! $matricule) {
            return response()->json(['error' => 'Session expirée. Veuillez recommencer.'], 400);
        }

        // Prevent spam - allow resend only after 1 minute
        if ($code_sent_at && now()->diffInSeconds($code_sent_at) < 60) {
            $waitTime = 60 - now()->diffInSeconds($code_sent_at);

            return response()->json(['error' => "Veuillez attendre {$waitTime} secondes avant de renvoyer le code."], 429);
        }

        $etudiant = Etudiant::where('matricule', $matricule)->first();

        if (! $etudiant || ! $etudiant->email) {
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
            Log::error('Failed to resend verification email: '.$e->getMessage());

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
            return $username.'***@'.$domain;
        }

        return substr($username, 0, 2).'***@'.$domain;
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
            'theme' => 'required|string|max:255',
            'resume' => 'required|string|max:5000', // Approx. 500 mots
            'mots_cles' => 'required|string|max:255',
            'fichier' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ], [
            'matricule_etudiant1.exists' => 'Le matricule de l\'étudiant 1 est invalide.',
            'matricule_etudiant2.exists' => 'Le matricule de l\'étudiant 2 est invalide.',
        ]);

        // Récupérer les utilisateurs correpondants
        $etudiant1 = User::where('matricule', $request->matricule_etudiant1)->first();
        $etudiant2 = $request->matricule_etudiant2 ? User::where('matricule', $request->matricule_etudiant2)->first() : null;

        // Vérifier le rôle des utilisateurs
        if (! $etudiant1 || ! $etudiant1->hasRole('Etudiant')) {
            return back()->withErrors([
                'matricule_etudiant1' => 'Le matricule de l\'étudiant 1 est invalide ou n\'appartient pas à un étudiant.',
            ])->withInput();
        }

        if ($request->matricule_etudiant2 && (! $etudiant2 || ! $etudiant2->hasRole('student'))) {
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

        if (! $binome) {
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

            $memoire = DB::transaction(function () use ($request, $binome) {

                // Stocker le fichier dans storage
                $path = $request->file('fichier')->store('memoires', 'public');

                // Enregistrer le path dans fichier
                $fichier = Fichier::create([
                    'chemin' => $path,
                    'type_document' => 'memoire',
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                // Enregistrer le mémoire dans la table mémoire
                $memoire = Memoire::create([
                    'theme' => $request->theme,
                    'resume' => $request->resume,
                    'mots_cles' => $request->mots_cles,
                    'statut' => 'soumis',
                    'fichier_id' => $fichier->id,
                    'binome_id' => $binome->id,
                    'created_by' => Auth::id() ?? session()->pull('etudiant_id', null),
                ]);

                return $memoire;
            });

            // Message de succès de l'opération
            return redirect()->route('depot-memoire')->with('success', 'Mémoire soumis avec succès !');
        } catch (\Exception $e) {
            // Enregistrement des erreurs dans les logs
            Log::error('Erreur lors de la soumission du mémoire: '.$e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id() ?? session()->get('etudiant_id'),
            ]);

            // Return error response to user
            return back()->withErrors([
                'general' => 'Une erreur est survenue lors de la soumission. Veuillez réessayer ou contacter l\'administrateur.',
            ])->withInput();
        }
    }
}
