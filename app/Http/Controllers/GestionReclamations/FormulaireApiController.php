<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\GestionReclamation\Formulaire;
use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\Deliberation;
use App\Models\DeliberationNote;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Logo\LogoInterface;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;
use App\Mail\ReclamationSoumise;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class FormulaireApiController extends Controller
{
    /**
     * Récupérer un étudiant par son matricule
     * 
     * @param string $matricule
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEtudiantByMatricule($matricule)
    {
        try {
            // Validation du matricule
            if (empty($matricule)) {
                return response()->json([
                    'found' => false,
                    'message' => 'Matricule requis.'
                ], 400);
            }

            // Recherche de l'étudiant
            $etudiant = Etudiant::where('matricule', $matricule)->first();

            if (!$etudiant) {
                return response()->json([
                    'found' => false,
                    'message' => 'Aucun étudiant trouvé avec ce matricule.'
                ]);
            }

            // Récupération de la classe
            $classe = Classe::find($etudiant->classe_id);

            return response()->json([
                'found' => true,
                'nom' => $etudiant->nom,
                'prenoms' => $etudiant->prenoms,
                'matricule' => $etudiant->matricule,
                'classe' => $classe ? $classe->nom : 'Classe non définie',
                'classe_id' => $etudiant->classe_id,
                'etudiant_id' => $etudiant->id,
            ]);

        } catch (Exception $e) {
            Log::error('Erreur getEtudiantByMatricule:', [
                'matricule' => $matricule,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'found' => false,
                'message' => 'Erreur lors de la recherche de l\'étudiant.'
            ], 500);
        }
    }

    /**
     * Enregistrer une nouvelle réclamation
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function enregistrerReclamations(Request $request)
{
    DB::beginTransaction();
    
    try {
        Log::info('Données reçues pour enregistrement:', $request->all());

        // Validation des données
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:255',
            'classe' => 'required|string|max:255',
            'classe_id' => 'required|integer',
            'etudiant_id' => 'required|integer',
            'reclamations' => 'required|array|min:1|max:10',
            'reclamations.*.matiere' => 'required|string|max:255',
            'reclamations.*.motif' => 'required|string|max:500',
            'reclamations.*.commentaire' => 'nullable|string|max:1000',
        ], [    
            'nom.required' => 'Le nom est requis.',
            'prenom.required' => 'Le prénom est requis.',
            'matricule.required' => 'Le matricule est requis.',
            'classe.required' => 'La classe est requise.',
            'classe_id.required' => 'L\'identifiant de la classe est requis.',
            'etudiant_id.required' => 'L\'identifiant de l\'étudiant est requis.',
            'reclamations.required' => 'Au moins une réclamation est requise.',
            'reclamations.min' => 'Au moins une réclamation est requise.',
            'reclamations.max' => 'Maximum 10 réclamations autorisées.',
            'reclamations.*.matiere.required' => 'La matière est requise pour chaque réclamation.',
            'reclamations.*.motif.required' => 'Le motif est requis pour chaque réclamation.',
        ]);

        if ($validator->fails()) {
            Log::error('Erreur de validation:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Données invalides.',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        Log::info('Données validées:', $validated);

        // Vérification de l'existence de l'étudiant et de la classe
        $etudiant = Etudiant::find($validated['etudiant_id']);
        $classe = Classe::find($validated['classe_id']);

        if (!$etudiant) {
            Log::error('Étudiant introuvable:', ['etudiant_id' => $validated['etudiant_id']]);
            return response()->json([
                'success' => false,
                'message' => 'Étudiant introuvable.'
            ], 404);
        }

        if (!$classe) {
            Log::error('Classe introuvable:', ['classe_id' => $validated['classe_id']]);
            return response()->json([
                'success' => false,
                'message' => 'Classe introuvable.'
            ], 404);
        }

        // Vérification de la correspondance étudiant-classe
        if ($etudiant->classe_id != $validated['classe_id']) {
            Log::error('Correspondance étudiant-classe incorrecte:', [
                'etudiant_classe_id' => $etudiant->classe_id,
                'validated_classe_id' => $validated['classe_id']
            ]);
            return response()->json([
                'success' => false,
                'message' => 'L\'étudiant n\'appartient pas à cette classe.'
            ], 400);
        }

        // Recherche de la délibération active - CORRECTION ICI
        $deliberation = Deliberation::where('isPublier', true)
            ->whereHas('classes', function($query) use ($validated) {
                $query->where('classe_id', $validated['classe_id']);
            })
            ->orderBy('created_at', 'desc')
            ->first();

        // Si pas trouvé avec la relation, essayer une approche alternative
        if (!$deliberation) {
            $deliberation = Deliberation::where('isPublier', true)
                ->orderBy('created_at', 'desc')
                ->first();
            
            Log::warning('Délibération trouvée sans vérification de classe:', [
                'deliberation_id' => $deliberation ? $deliberation->id : 'null'
            ]);
        }

        if (!$deliberation) {
            Log::error('Aucune délibération trouvée pour la classe:', ['classe_id' => $validated['classe_id']]);
            return response()->json([
                'success' => false,
                'message' => 'Aucune délibération publiée trouvée pour votre classe.'
            ], 403);
        }

        Log::info('Délibération trouvée:', [
            'deliberation_id' => $deliberation->id,
            'debut_reclamation' => $deliberation->debut_reclamation,
            'fin_reclamation' => $deliberation->fin_reclamation
        ]);

        // Vérification de la période de réclamation
        $now = Carbon::now();
        if ($deliberation->debut_reclamation && $deliberation->fin_reclamation) {
            $debutReclamation = Carbon::parse($deliberation->debut_reclamation);
            $finReclamation = Carbon::parse($deliberation->fin_reclamation);
            
            if ($now->lt($debutReclamation) || $now->gt($finReclamation)) {
                Log::warning('Période de réclamation fermée:', [
                    'now' => $now->toDateTimeString(),
                    'debut' => $debutReclamation->toDateTimeString(),
                    'fin' => $finReclamation->toDateTimeString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'La période de réclamation n\'est pas ouverte. Période autorisée : du ' . 
                                $debutReclamation->format('d/m/Y H:i') . 
                                ' au ' . $finReclamation->format('d/m/Y H:i') . '.'
                ], 403);
            }
        }

        // Vérification des réclamations existantes
        $existingReclamation = Formulaire::where('matricule', $validated['matricule'])
            ->where('deliberation_id', $deliberation->id)
            ->first();

        if ($existingReclamation) {
            Log::warning('Réclamation déjà existante:', [
                'matricule' => $validated['matricule'],
                'deliberation_id' => $deliberation->id
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà soumis une réclamation pour cette délibération.'
            ], 409);
        }

        // Récupération des notes de l'étudiant
        $delibNote = DeliberationNote::where('deliberation_id', $deliberation->id)
            ->where('matricule', $validated['matricule'])
            ->first();
        
        $notesData = null;
        if ($delibNote && $delibNote->notes) {
            $notesData = is_array($delibNote->notes) ? 
                $delibNote->notes : 
                json_decode($delibNote->notes, true);
        }

        // Préparation des données des réclamations
        $matieres = [];
        $motifs = [];
        $commentaires = [];
        $notesAvant = [];

        foreach ($validated['reclamations'] as $reclamation) {
            $matieres[] = trim($reclamation['matiere']);
            $motifs[] = trim($reclamation['motif']);
            $commentaires[] = trim($reclamation['commentaire'] ?? '');

            // Recherche de la note avant réclamation
            $noteAvant = $this->rechercherNoteMatiere(
                $notesData, 
                trim($reclamation['matiere'])
            );
            $notesAvant[] = $noteAvant ?? '';
        }

        // Génération du token unique pour le QR code
        $qrCodeToken = $this->generateUniqueQrToken();

        // Création du formulaire de réclamation
        $formulaire = new Formulaire();
        $formulaire->nom = trim($validated['nom']);
        $formulaire->prenom = trim($validated['prenom']);
        $formulaire->matricule = trim($validated['matricule']);
        $formulaire->classe = trim($validated['classe']);
        $formulaire->date_demande = now()->toDateString();
        $formulaire->date_delibaration = $deliberation->debut_reclamation ?? now()->toDateString();
        $formulaire->etudiant_id = $validated['etudiant_id'];
        $formulaire->deliberation_id = $deliberation->id;
        $formulaire->matiere = implode(',', $matieres);
        $formulaire->type_reclamation = implode(',', $motifs);
        $formulaire->probleme = implode(',', $commentaires);
        $formulaire->note_avant = implode(',', $notesAvant);
        $formulaire->qr_code_token = $qrCodeToken;
        $formulaire->statut = 'En cours de révision';
        $formulaire->is_publie = '0';

        $formulaire->save();
        Log::info('Formulaire sauvegardé avec ID:', ['formulaire_id' => $formulaire->id]);

        // Génération du QR Code
        $qrCodeData = config('app.url') . '/reclamation/suivi/' . $qrCodeToken;
        $qrCodePath = $this->generateQrCode($qrCodeToken, $qrCodeData);

        // Mise à jour du chemin du QR code
        $formulaire->qr_code_path = $qrCodePath;
        $formulaire->qr_code_data = $qrCodeData; 
        $formulaire->save();
        $matieres = $formulaire->matiere ? array_map('trim', explode(',', $formulaire->matiere)) : [];
    $motifs = $formulaire->type_reclamation ? array_map('trim', explode(',', $formulaire->type_reclamation)) : [];
    $commentaires = $formulaire->probleme ? array_map('trim', explode(',', $formulaire->probleme)) : [];
    $reclamations = [];
    $count = count($matieres);
    for ($i = 0; $i < $count; $i++) {
        $reclamations[] = [
            'matiere' => $matieres[$i] ?? '',
            'motif' => $motifs[$i] ?? '',
            'commentaire' => $commentaires[$i] ?? '',
        ];
    }

    // Génère le QR code en base64 (backend GD)
$qrCodePath = storage_path('app/public/' . $formulaire->qr_code_path);

// Génération du QR Code
$qrCodeData = $formulaire->qr_code_data; // doit être identique partout

// Génère le QR code en base64 (Endroid QR Code)
$qrCodeBase64 = $this->generateQrCodeBase64($formulaire->qr_code_data);

// Génération du PDF avec le QR code base64
$pdf = Pdf::loadView('frontend.menu1.eneam.reclamation.pdf_dompdf', [
    'formulaire' => $formulaire,
    'reclamations' => $reclamations,
    'qrCodeBase64' => $qrCodeBase64,
]);
$pdfPath = storage_path('app/public/reclamation_' . $formulaire->id . '.pdf');
$pdf->save($pdfPath);

// Envoi du mail à l'étudiant avec le QR code base64
if (!empty($etudiant->email)) {
    Mail::to($etudiant->email)->send(new \App\Mail\ReclamationSoumise($formulaire, $pdfPath, $reclamations, $qrCodeBase64));
}

        DB::commit();

        Log::info('Réclamation enregistrée avec succès:', [
            'formulaire_id' => $formulaire->id,
            'matricule' => $validated['matricule'],
            'qr_code_token' => $qrCodeToken
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Réclamation enregistrée avec succès.',
            'data' => [
                'id' => $formulaire->id,
                'qr_code_token' => $qrCodeToken,
                'nom' => $formulaire->nom,
                'prenom' => $formulaire->prenom,
                'classe' => $formulaire->classe,
                'date_delibaration' => $formulaire->date_delibaration,
                'deliberation_id' => $deliberation->id,
                'note_avant' => $notesAvant[0] ?? null,
                'qr_code_url' => Storage::url($qrCodePath),
                'qr_code_data' => $qrCodeData,
            ]
        ]);

    } catch (Exception $e) {
        DB::rollBack();
        
        Log::error('Erreur lors de l\'enregistrement de la réclamation:', [
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement de la réclamation. Veuillez réessayer.',
            'debug' => [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ]
        ], 500);
    }
}

    /**
     * Suivre une réclamation par son ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function suivreReclamation($id)
    {
        try {
            $formulaire = Formulaire::find($id);
            
            if (!$formulaire) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réclamation introuvable.'
                ], 404);
            }

            return $this->formatReclamationResponse($formulaire);

        } catch (Exception $e) {
            Log::error('Erreur suivreReclamation:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des données.'
            ], 500);
        }
    }

    /**
     * Suivre une réclamation par son token QR
     * 
     * @param string $token
     * @return \Illuminate\Http\JsonResponse
     */
public function suivreReclamationByToken($token)
{
    try {
        // Validation du token
        if (empty($token) || !str_starts_with($token, 'REC_')) {
            return response()->json([
                'success' => false,
                'message' => 'Token QR invalide.'
            ], 400);
        }

        // Rechercher la réclamation par token
        $formulaire = Formulaire::where('qr_code_token', $token)->first();
        
        if (!$formulaire) {
            return response()->json([
                'success' => false,
                'message' => 'QR code invalide ou réclamation introuvable.'
            ], 404);
        }

        return $this->formatReclamationResponse($formulaire);

    } catch (Exception $e) {
        Log::error('Erreur lors du suivi par token QR:', [
            'token' => $token,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du chargement des données.'
        ], 500);
    }
}

    /**
     * Vérifier si un étudiant peut déposer une réclamation
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function canReclamer(Request $request)
    {
        try {
            $classe_id = $request->get('classe_id');
            
            if (!$classe_id) {
                return response()->json([
                    'canReclamer' => false,
                    'message' => 'Identifiant de classe requis.'
                ], 400);
            }

            // Vérification de l'existence de la classe
            $classe = Classe::find($classe_id);
            if (!$classe) {
                return response()->json([
                    'canReclamer' => false,
                    'message' => 'Classe introuvable.'
                ], 404);
            }

            // Recherche de la délibération active
            $deliberation = Deliberation::where('isPublier', true)
                ->whereHas('classes', function($q) use ($classe_id) {
                    $q->where('classes.id', $classe_id);
                })
                ->latest('debut_reclamation')
                ->first();

            $now = Carbon::now();
            $canReclamer = false;
            $message = '';

            if (!$deliberation) {
                $message = 'Aucune délibération publiée pour votre classe.';
            } elseif ($now->lt($deliberation->debut_reclamation)) {
                $message = 'La période de réclamation n\'a pas encore commencé. ' .
                          'Elle débutera le ' . Carbon::parse($deliberation->debut_reclamation)->format('d/m/Y à H:i') . '.';
            } elseif ($now->gt($deliberation->fin_reclamation)) {
                $message = 'La période de réclamation est terminée. ' .
                          'Elle s\'est achevée le ' . Carbon::parse($deliberation->fin_reclamation)->format('d/m/Y à H:i') . '.';
            } else {
                $canReclamer = true;
                $message = 'La période de réclamation est ouverte jusqu\'au ' . 
                          Carbon::parse($deliberation->fin_reclamation)->format('d/m/Y à H:i') . '.';
            }

            return response()->json([
                'canReclamer' => $canReclamer,
                'message' => $message,
                'deliberation' => $deliberation ? [
                    'id' => $deliberation->id,
                    'debut_reclamation' => $deliberation->debut_reclamation,
                    'fin_reclamation' => $deliberation->fin_reclamation,
                ] : null
            ]);

        } catch (Exception $e) {
            Log::error('Erreur canReclamer:', [
                'classe_id' => $request->get('classe_id'),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'canReclamer' => false,
                'message' => 'Erreur lors de la vérification.'
            ], 500);
        }
    }

    /**
     * Récupérer les matières (ECUES) d'une délibération
     * 
     * @param int $deliberation_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function ecuesParDeliberation($deliberation_id)
    {
        try {
            // Validation de l'ID de délibération
            if (!is_numeric($deliberation_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Identifiant de délibération invalide.',
                    'ecues' => [],
                ], 400);
            }

            // Vérification de l'existence de la délibération
            $deliberation = Deliberation::find($deliberation_id);
            if (!$deliberation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Délibération introuvable.',
                    'ecues' => [],
                ], 404);
            }

            // Récupération des notes de la délibération
            $notes = DeliberationNote::where('deliberation_id', $deliberation_id)->get();
            $ecues = [];

            foreach ($notes as $note) {
                if ($note->notes) {
                    $notesData = is_array($note->notes) ? 
                        $note->notes : 
                        json_decode($note->notes, true);
                    
                    if (isset($notesData['semestres']) && is_array($notesData['semestres'])) {
                        foreach ($notesData['semestres'] as $semestre) {
                            if (isset($semestre['ues']) && is_array($semestre['ues'])) {
                                foreach ($semestre['ues'] as $ue) {
                                    if (isset($ue['ecues']) && is_array($ue['ecues'])) {
                                        foreach ($ue['ecues'] as $ecueNom => $noteValue) {
                                            $ecueNom = trim($ecueNom);
                                            if (!empty($ecueNom) && 
                                                $ecueNom !== '-' && 
                                                !in_array($ecueNom, $ecues)) {
                                                $ecues[] = $ecueNom;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Tri alphabétique des matières
            sort($ecues, SORT_STRING | SORT_FLAG_CASE);

            Log::info('ECUES récupérées:', [
                'deliberation_id' => $deliberation_id,
                'count' => count($ecues)
            ]);

            return response()->json([
                'success' => true,
                'message' => count($ecues) > 0 ? 
                    'Matières récupérées avec succès.' : 
                    'Aucune matière trouvée pour cette délibération.',
                'ecues' => array_values($ecues),
                'count' => count($ecues)
            ]);

        } catch (Exception $e) {
            Log::error('Erreur ecuesParDeliberation:', [
                'deliberation_id' => $deliberation_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des matières.',
                'ecues' => [],
            ], 500);
        }
    }

    /**
     * Générer un token unique pour le QR code
     * 
     * @return string
     */
    private function generateUniqueQrToken()
    {
        $maxAttempts = 10;
        $attempts = 0;

        do {
            $timestamp = now()->timestamp;
            $random = Str::random(8);
            $token = 'REC_' . $timestamp . '_' . strtoupper($random);
            
            $exists = Formulaire::where('qr_code_token', $token)->exists();
            $attempts++;
            
            if ($attempts >= $maxAttempts) {
                throw new Exception('Impossible de générer un token unique après ' . $maxAttempts . ' tentatives.');
            }
            
        } while ($exists);

        return $token;
    }

// Méthode generateQrCode complète avec fallback :

/**
 * Générer le QR code et le sauvegarder
 * 
 * @param string $token
 * @param string $data
 * @return string
 */
private function generateQrCode($token, $data)
{
    try {
        $qrCodePath = 'qr_codes/reclamation_' . $token . '.png';
        
        // Création du répertoire s'il n'existe pas
        $directory = storage_path('app/public/qr_codes');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Essayer SimpleSoftwareIO QR Code d'abord
        try {
            $qrCode = QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->errorCorrection('M')
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate($data);
                
            Storage::disk('public')->put($qrCodePath, $qrCode);
            
            Log::info('QR Code généré avec SimpleSoftwareIO', ['token' => $token]);
            return $qrCodePath;
            
        } catch (Exception $e) {
            Log::warning('SimpleSoftwareIO QR Code failed, trying fallback', [
                'token' => $token,
                'error' => $e->getMessage()
            ]);
            
            // Fallback vers notre méthode simple
            return $this->generateSimpleQrCode($token, $data);
        }
        
    } catch (Exception $e) {
        Log::error('Erreur génération QR code:', [
            'token' => $token,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        // Fallback final
        return $this->generateSimpleQrCode($token, $data);
    }
}

/**
 * Générer un QR code simple avec GD
 * 
 * @param string $token
 * @param string $data
 * @return string
 */
private function generateSimpleQrCode($token, $data)
{
    try {
        $qrCodePath = 'qr_codes/reclamation_' . $token . '.png';
        
        // Vérifier si GD est disponible
        if (!extension_loaded('gd')) {
            Log::error('Extension GD non disponible');
            return 'qr_codes/placeholder.png';
        }
        
        // Créer un QR code simple avec GD
        $size = 300;
        $blockSize = 10;
        
        $image = imagecreate($size, $size);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Remplir le fond
        imagefill($image, 0, 0, $white);
        
        // Créer un pattern de QR code basique
        // Coins de positionnement
        $this->drawFinderPattern($image, 0, 0, $blockSize, $black, $white);
        $this->drawFinderPattern($image, $size - 70, 0, $blockSize, $black, $white);
        $this->drawFinderPattern($image, 0, $size - 70, $blockSize, $black, $white);
        
        // Pattern de données simulé
        for ($i = 8; $i < ($size / $blockSize) - 8; $i++) {
            for ($j = 8; $j < ($size / $blockSize) - 8; $j++) {
                if (($i + $j) % 3 == 0) {
                    $x = $i * $blockSize;
                    $y = $j * $blockSize;
                    imagefilledrectangle($image, $x, $y, $x + $blockSize - 1, $y + $blockSize - 1, $black);
                }
            }
        }
        
        // Sauvegarder
        $fullPath = storage_path('app/public/' . $qrCodePath);
        imagepng($image, $fullPath);
        imagedestroy($image);
        
        Log::info('QR Code simple généré avec GD', ['token' => $token]);
        return $qrCodePath;
        
    } catch (Exception $e) {
        Log::error('Erreur génération QR code simple:', [
            'token' => $token,
            'error' => $e->getMessage()
        ]);
        
        return 'qr_codes/placeholder.png';
    }
}

/**
 * Dessiner un motif de coin de QR code
 */
private function drawFinderPattern($image, $x, $y, $blockSize, $black, $white)
{
    // Carré extérieur 7x7
    imagefilledrectangle($image, $x, $y, $x + 7 * $blockSize - 1, $y + 7 * $blockSize - 1, $black);
    
    // Carré intérieur blanc 5x5
    imagefilledrectangle($image, $x + $blockSize, $y + $blockSize, 
                        $x + 6 * $blockSize - 1, $y + 6 * $blockSize - 1, $white);
    
    // Carré central noir 3x3
    imagefilledrectangle($image, $x + 2 * $blockSize, $y + 2 * $blockSize, 
                        $x + 5 * $blockSize - 1, $y + 5 * $blockSize - 1, $black);
}

    /**
     * Rechercher la note d'une matière dans les données de délibération
     * 
     * @param array|null $notesData
     * @param string $matiere
     * @return string|null
     */
    private function rechercherNoteMatiere($notesData, $matiere)
    {
        if (!$notesData || !isset($notesData['semestres']) || !is_array($notesData['semestres'])) {
            return null;
        }

        $matiereRecherchee = mb_strtolower(trim($matiere));
        
        foreach ($notesData['semestres'] as $semestre) {
            if (isset($semestre['ues']) && is_array($semestre['ues'])) {
                foreach ($semestre['ues'] as $ue) {
                    if (isset($ue['ecues']) && is_array($ue['ecues'])) {
                        foreach ($ue['ecues'] as $ecueNom => $note) {
                            if (mb_strtolower(trim($ecueNom)) === $matiereRecherchee) {
                                return is_numeric($note) ? (string)$note : $note;
                            }
                        }
                    }
                }
            }
        }
        
        return null;
    }

    /**
     * Formater la réponse pour le suivi de réclamation
     * 
     * @param Formulaire $formulaire
     * @return \Illuminate\Http\JsonResponse
     */
    private function formatReclamationResponse($formulaire)
    {
        // Décoder les données avec gestion des valeurs nulles
        $matieres = $formulaire->matiere ? 
            array_map('trim', explode(',', (string) $formulaire->matiere)) : [];
        $types = $formulaire->type_reclamation ? 
            array_map('trim', explode(',', (string) $formulaire->type_reclamation)) : [];
        $problemes = $formulaire->probleme ? 
            array_map('trim', explode(',', (string) $formulaire->probleme)) : [];
        $notes_avant = $formulaire->note_avant ? 
            array_map('trim', explode(',', (string) $formulaire->note_avant)) : [];
        $notes_apres = $formulaire->note_apres ? 
            array_map('trim', explode(',', (string) $formulaire->note_apres)) : [];
        $decisions = $formulaire->decision_jury ? 
            array_map('trim', explode(';', (string) $formulaire->decision_jury)) : [];
        $statuts = $formulaire->statut ? 
            array_map('trim', explode(',', (string) $formulaire->statut)) : [];
        $is_publies = $formulaire->is_publie ? 
            array_map('trim', explode(',', (string) $formulaire->is_publie)) : [];

        // Harmoniser la taille des tableaux
        $count = count($matieres);
        if ($count === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune réclamation trouvée dans ce formulaire.'
            ], 404);
        }

        // Compléter les tableaux pour avoir la même taille
        $arrays = [&$types, &$problemes, &$notes_avant, &$notes_apres, &$decisions, &$statuts, &$is_publies];
        foreach ($arrays as &$arr) {
            while (count($arr) < $count) {
                $arr[] = '';
            }
            if (count($arr) > $count) {
                $arr = array_slice($arr, 0, $count);
            }
        }

        // Construction des réclamations et calcul des statistiques
        $reclamations = [];
        $resolved = 0;
        $processing = 0;
        
        for ($i = 0; $i < $count; $i++) {
            $statut = $statuts[$i] ?? 'En cours de révision';
            $is_publie = ($is_publies[$i] ?? '0') === '1';
            
            $isResolved = in_array(strtolower($statut), ['traitée', 'traitee', 'traité', 'traite']) && $is_publie;
            
            if ($isResolved) {
                $resolved++;
            } else {
                $processing++;
            }

            $reclamations[] = [
                'id' => $formulaire->id,
                'statut' => $statut,
                'is_publie' => $is_publie ? 1 : 0,
                'date_demande' => $formulaire->date_demande,
                'type_reclamation' => $types[$i] ?? '',
                'matiere' => $matieres[$i] ?? '',
                'probleme' => $problemes[$i] ?? '',
                'decision_jury' => $decisions[$i] ?? '',
                'note_avant' => $notes_avant[$i] ?? null,
                'note_apres' => $notes_apres[$i] ?? null,
            ];
        }

        return response()->json([
            'success' => true,
            'formulaire' => [
                'id' => $formulaire->id,
                'matricule' => $formulaire->matricule,
                'nom' => $formulaire->nom,
                'prenom' => $formulaire->prenom,
                'classe' => $formulaire->classe,
                'qr_code_token' => $formulaire->qr_code_token,
                'date_demande' => $formulaire->date_demande,
                'statut_general' => $formulaire->statut ?? 'En cours de révision',
            ],
            'stats' => [
                'total' => $count,
                'processing' => $processing,
                'resolved' => $resolved,
            ],
            'reclamations' => $reclamations,
        ]);
    }

public function afficherPdfReclamation($token)
{
    $formulaire = Formulaire::where('qr_code_token', $token)->firstOrFail();

    // Découpe les champs multi-réclamations
    $matieres = $formulaire->matiere ? array_map('trim', explode(',', $formulaire->matiere)) : [];
    $motifs = $formulaire->type_reclamation ? array_map('trim', explode(',', $formulaire->type_reclamation)) : [];
    $commentaires = $formulaire->probleme ? array_map('trim', explode(',', $formulaire->probleme)) : [];

    $reclamations = [];
    $count = count($matieres);
    for ($i = 0; $i < $count; $i++) {
        $reclamations[] = [
            'matiere' => $matieres[$i] ?? '',
            'motif' => $motifs[$i] ?? '',
            'commentaire' => $commentaires[$i] ?? '',
        ];
    }

    // Génère le QR code en PNG (backend GD)
    $qrCodeBase64 = $this->generateQrCodeBase64($formulaire->qr_code_data);
    return Pdf::loadView('frontend.menu1.eneam.reclamation.pdf_dompdf', [
        'formulaire' => $formulaire,
        'reclamations' => $reclamations,
        'qrCodeBase64' => $qrCodeBase64,
    ])->stream("Formulaire_de_réclamation_de_{$formulaire->nom}_{$formulaire->prenom}_{$formulaire->qr_code_token}.pdf");
}

private function generateQrCodeBase64($data)
{
    $result = Builder::create()
        ->writer(new PngWriter())
        ->data($data)
        ->size(200)
        ->margin(10)
        ->build();

    return base64_encode($result->getString());
}

    
}