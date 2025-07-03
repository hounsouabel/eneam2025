<?php

namespace App\Services;

use App\Models\SessionPresence;
use App\Models\Programmation;
use App\Models\User;
use App\Models\Etudiant;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PresenceValidationService
{
    private const ENEAM_LAT = 6.364319;
    private const ENEAM_LNG = 2.408477;
    private const RAYON_MAX = 0.1;

    public function validatePosition(float $latitude, float $longitude): bool
    {
        $distance = $this->calculerDistance(
            $latitude,
            $longitude,
            self::ENEAM_LAT,
            self::ENEAM_LNG
        );

        Log::info('Position check', [
            'provided_lat' => $latitude,
            'provided_lng' => $longitude,
            'distance' => $distance,
            'is_valid' => $distance <= self::RAYON_MAX
        ]);

        return $distance <= self::RAYON_MAX;
    }

    public function validateQrCodeSession(string $qrCode): ?SessionPresence
    {
        $now = Carbon::now();
        
        Log::info('QR Code validation', [
            'qr_code' => $qrCode,
            'current_time' => $now->toDateTimeString()
        ]);

        $session = SessionPresence::where('session_id', $qrCode)
            ->where('date_debut', '<=', $now)
            ->where('date_fin', '>=', $now)
            ->first();

        if ($session) {
            Log::info('Session found', [
                'session_id' => $session->session_id,
                'date_debut' => $session->date_debut,
                'date_fin' => $session->date_fin
            ]);
        } else {
            Log::error('Session not found or not active', [
                'qr_code' => $qrCode
            ]);

            // Recherchons la session sans les contraintes de date pour le débogage
            $sessionInfo = SessionPresence::where('session_id', $qrCode)->first();
            if ($sessionInfo) {
                Log::info('Session exists but not active', [
                    'session_id' => $sessionInfo->session_id,
                    'date_debut' => $sessionInfo->date_debut,
                    'date_fin' => $sessionInfo->date_fin,
                    'is_before_start' => $now->lt($sessionInfo->date_debut),
                    'is_after_end' => $now->gt($sessionInfo->date_fin)
                ]);
            }
        }

        return $session;
    }

    public function findActiveCourse(Etudiant $etudiant): ?Programmation
{
    $now = Carbon::now();
    $currentDayOfWeek = $now->format('l'); // Exemple : "Thursday"
    $currentTime = $now->format('H:i:s');

    Log::info('Looking for active course', [
        'etudiant_id' => $etudiant->id,
        'classe_id' => $etudiant->classe_id,
        'day' => $currentDayOfWeek,
        'time' => $currentTime
    ]);

    $programmation = Programmation::where('classe_id', $etudiant->classe_id)
        ->whereRaw('DAYNAME(plage_debut) = ?', [$currentDayOfWeek])
        ->whereTime('plage_debut', '<=', $currentTime)
        ->whereTime('plage_fin', '>=', $currentTime)
        ->first();

    if ($programmation) {
        Log::info('Active course found', [
            'cours_id' => $programmation->ue_id ?? null
        ]);
    } else {
        Log::error('No active course found', [
            'classe_id' => $etudiant->classe_id,
            'day' => $currentDayOfWeek,
            'time' => $currentTime
        ]);
    }

    return $programmation;
}


    private function calculerDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371;

        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $latDelta = $lat2 - $lat1;
        $lonDelta = $lon2 - $lon1;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($lat1) * cos($lat2) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }
}