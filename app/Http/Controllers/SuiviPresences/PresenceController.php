<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\PresenceValidationService;

class PresenceController extends Controller
{
    private $presenceValidationService;

    public function __construct(PresenceValidationService $presenceValidationService)
    {
        $this->presenceValidationService = $presenceValidationService;
        $this->middleware('auth:api')->except(['presencesEtudiant']);
    }

    // Lister les présences de l'étudiant connecté
    public function index()
    {
        $etudiant = Auth::guard('api')->user();

        $presences = Presence::with('ue')
            ->where('etudiant_id', $etudiant->id)
            ->latest()
            ->get();

        return response()->json($presences);
    }

    // Lister les présences par ID d'étudiant
    public function presencesEtudiant($etudiantId)
    {
        $presences = Presence::with('ue')
            ->where('etudiant_id', $etudiantId)
            ->orderBy('date_presence', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $presences,
        ]);
    }

    public function validerPresence(Request $request)
    {
        Log::info('Début validation présence', [
            'user_id' => Auth::guard('api')->id(),
            'qr_code' => $request->qr_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'bearer_token' => $request->bearerToken() ? 'Présent' : 'Absent'
        ]);

        $request->validate([
            'qr_code' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $etudiant = Auth::guard('api')->user();

        if (!$etudiant) {
            Log::error('Étudiant non authentifié');
            return response()->json([
                'success' => false,
                'message' => 'Étudiant non authentifié'
            ], 401);
        }

        Log::info('Étudiant authentifié', [
            'id' => $etudiant->id,
            'classe_id' => $etudiant->classe_id
        ]);

        if (!$this->presenceValidationService->validatePosition($request->latitude, $request->longitude)) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'êtes pas dans la zone autorisée (ENEAM)'
            ], 403);
        }

        $session = $this->presenceValidationService->validateQrCodeSession($request->qr_code);
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Session QR Code invalide ou expirée'
            ], 422);
        }

        $programmation = $this->presenceValidationService->findActiveCourse($etudiant);
        if (!$programmation) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun cours actif trouvé pour votre classe à cette heure'
            ], 404);
        }
        $etatCours = \App\Models\EtatCour::where('programmation_id', $programmation->id)
    ->where('date', now()->toDateString())
    ->first();

if ($etatCours && $etatCours->statut === 'annule') {
    return response()->json([
        'success' => false,
        'message' => 'Le cours est annulé aujourd\'hui, vous ne pouvez pas valider de présence.'
    ], 403);
}

        $existingPresence = Presence::where('etudiant_id', $etudiant->id)
            ->where('ue_id', $programmation->ue_id)
            ->whereDate('date_presence', now()->toDateString())
            ->first();

        if ($existingPresence) {
            return response()->json([
                'success' => false,
                'message' => 'Présence déjà validée pour cette UE aujourd\'hui'
            ], 409);
        }

        $presence = new Presence();
        $presence->session_id = $session->id;
        $presence->etudiant_id = $etudiant->id;
        $presence->cours_id = $programmation->id; 
        $presence->ue_id = $programmation->ue_id;
        $presence->date_presence = now();
        $presence->status = 'present';
        $presence->qr_code = $request->qr_code;
        $presence->localisation = $request->latitude . ',' . $request->longitude;
        $presence->valide = 1;
        $presence->created_by = $etudiant->id;
        $presence->save();

        Log::info('Présence enregistrée', [
            'id' => $presence->id,
            'ue_id' => $presence->ue_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Présence validée avec succès',
            'data' => $presence
        ]);
    }

    // Méthode privée de distance (non utilisée ici mais utile pour tests manuels)
    private function isInEneamZone($latitude, $longitude)
    {
        $eneamLat = 6.364319;
        $eneamLng = 2.408477;
        $radius = 0.1; // 100 mètres

        return $this->haversineDistance($latitude, $longitude, $eneamLat, $eneamLng) <= $radius;
    }

    private function haversineDistance($latFrom, $lonFrom, $latTo, $lonTo, $earthRadius = 6371)
    {
        $latFrom = deg2rad($latFrom);
        $lonFrom = deg2rad($lonFrom);
        $latTo = deg2rad($latTo);
        $lonTo = deg2rad($lonTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $angle * $earthRadius;
    }
}
