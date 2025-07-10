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
        $presences = Presence::with('ecue')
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
    Log::info('Début validation présence (scan géolocalisation seulement)', [
        'user_id' => Auth::guard('api')->id(),
        'qr_code' => $request->qr_code,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);

    $request->validate([
        'qr_code' => 'required|string',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $etudiant = Auth::guard('api')->user();

    if (!$etudiant) {
        return response()->json([
            'success' => false,
            'message' => 'Étudiant non authentifié'
        ], 401);
    }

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

    $dejaPresente = Presence::where('etudiant_id', $etudiant->id)
        ->whereDate('date_presence', now()->toDateString())
        ->where('session_id', $session->id)
        ->first();

    if ($dejaPresente) {
        return response()->json([
            'success' => false,
            'message' => 'Scan déjà effectué aujourd\'hui pour cette session.'
        ], 409);
    }

    $presence = new Presence();
$presence->etudiant_id = $etudiant->id;
$presence->session_id = $session->id;
$presence->ecue_id = null; // autorisé maintenant
$presence->status = null;  // autorisé maintenant
$presence->date_presence = now();
$presence->qr_code = $request->qr_code;
$presence->localisation = $request->latitude . ',' . $request->longitude;
$presence->valide = false;
$presence->created_by = $etudiant->id;
$presence->save();


    Log::info('Présence enregistrée (en attente)', ['presence_id' => $presence->id]);

    return response()->json([
        'success' => true,
        'message' => 'Présence enregistrée en attente de validation',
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
