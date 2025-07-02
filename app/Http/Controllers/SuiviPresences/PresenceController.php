<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PresenceController extends Controller
{
    // Lister les présences de l'utilisateur connecté
    public function index()
    {
        $user = Auth::user();

        $presences = Presence::where('etudiant_id', $user->id)
            ->with('cours.ue')
            ->with('cours')
            ->latest()
            ->get();

        return response()->json($presences);
    }
    public function presencesEtudiant($etudiantId)
{
    $presences = Presence::with('cours.ue')
        ->where('etudiant_id', $etudiantId)
        ->orderBy('date_presence', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'data' => $presences,
    ]);
}

    // Enregistrement d'une présence après scan QR + géolocalisation
    public function store(Request $request)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'qr_code'     => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
        ]);

        $user  = Auth::user();
        $cours = Cour::find($request->cours_id);

        // Vérification du QR code (dans cet exemple on le compare avec un slug du cours)
        if ($request->qr_code !== $cours->slug) {
            return response()->json(['message' => 'QR code invalide'], 422);
        }

        // Vérification géographique
        if (!$this->isInEneamZone($request->latitude, $request->longitude)) {
            return response()->json(['message' => 'Vous n’êtes pas dans la zone autorisée (ENEAM)'], 403);
        }

        // Vérifie s’il a déjà pointé ce jour pour ce cours
        $existe = Presence::where('etudiant_id', $user->id)
            ->where('cours_id', $cours->id)
            ->whereDate('date_presence', Carbon::now()->toDateString())
            ->first();

        if ($existe) {
            return response()->json(['message' => 'Présence déjà enregistrée pour ce cours'], 409);
        }

        $presence = Presence::create([
            'cours_id'      => $cours->id,
            'etudiant_id'   => $user->id,
            'qr_code'       => $request->qr_code,
            'date_presence' => Carbon::now(),
            'localisation'  => $request->latitude . ',' . $request->longitude,
            'status'        => 'présent',
            'valide'        => false, // En attente de code de validation (à venir)
            'created_by'    => $user->id,
        ]);

        return response()->json([
            'message' => 'Présence enregistrée. Un code vous sera envoyé par mail.',
            'data'    => $presence
        ]);
    }

    // Valider une présence manuellement (à améliorer plus tard avec code envoyé par mail)
    public function validerPresence($id)
    {
        $presence = Presence::findOrFail($id);
        $presence->valide = true;
        $presence->save();

        return response()->json(['message' => 'Présence validée']);
    }

    // Vérifie si les coordonnées sont dans le périmètre de l’ENEAM (~100m)
    private function isInEneamZone($latitude, $longitude)
    {
        $eneamLat = 6.364319;
        $eneamLng = 2.408477;
        $radius   = 0.1; // en kilomètres

        $distance = $this->haversineDistance($latitude, $longitude, $eneamLat, $eneamLng);

        return $distance <= $radius;
    }

    // Calcul de distance en kilomètres entre deux coordonnées GPS
    private function haversineDistance($latFrom, $lonFrom, $latTo, $lonTo, $earthRadius = 6371)
    {
        $latFrom = deg2rad($latFrom);
        $lonFrom = deg2rad($lonFrom);
        $latTo   = deg2rad($latTo);
        $lonTo   = deg2rad($lonTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }
}
