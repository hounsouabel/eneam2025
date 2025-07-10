<?php

namespace App\Services;

use App\Models\Presence;
use App\Models\Cahier;
use App\Models\Etudiant;
use App\Models\Programmation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class StatuerPresenceService
{
    public function executerStatutDesPresences(): void
    {
        $aujourdHui = Carbon::today();
        $cahiers = Cahier::with('programmation')
            ->whereDate('date', $aujourdHui)
            ->get();

        foreach ($cahiers as $cahier) {
            $classeId = $cahier->programmation->classe_id;
            $etudiants = Etudiant::where('classe_id', $classeId)->get();

            foreach ($etudiants as $etudiant) {
                $presence = Presence::where('etudiant_id', $etudiant->id)
                    ->where('ecue_id', $cahier->ecue_id)
                    ->whereDate('date_presence', $aujourdHui)
                    ->first();

                if ($presence) {
                    $heureScan = Carbon::parse($presence->date_presence);
                    $heureDebut = Carbon::parse($cahier->heure_debut);
                    $heureFin = Carbon::parse($cahier->heure_fin);

                    if ($heureScan->between($heureDebut, $heureFin)) {
                        $presence->status = 'present';
                    } elseif ($heureScan->between($heureDebut->copy()->addMinutes(15), $heureFin)) {
                        $presence->status = 'retard';
                    } else {
                        $presence->status = 'en attente'; // Hors créneau logique mais présent dans la base
                    }

                    $presence->valide = true;
                    $presence->save();
                } else {
                    // L'étudiant n'a pas scanné, on l'ajoute comme absent
                    Presence::create([
                        'etudiant_id' => $etudiant->id,
                        'ecue_id' => $cahier->ecue_id,
                        'date_presence' => now(),
                        'status' => 'absent',
                        'valide' => true,
                        'created_by' => $etudiant->id, // À adapter selon les rôles
                    ]);
                }
            }
        }

        Log::info('StatuerPresenceService terminé pour la date : ' . $aujourdHui->toDateString());
    }
    public function traiterCahier(Cahier $cahier): void
{
    $classeId = $cahier->programmation->classe_id;
    $etudiants = Etudiant::where('classe_id', $classeId)->get();

    foreach ($etudiants as $etudiant) {
        $presence = Presence::where('etudiant_id', $etudiant->id)
            ->whereDate('date_presence', $cahier->date)
            ->first();

        if ($presence) {
    // Si session_id est null, considérer comme absence même si scan
    if (is_null($presence->session_id)) {
        $presence->status = 'absent';
        $presence->valide = false;
    } else {
        $heureScan = Carbon::parse($presence->date_presence);
        $heureDebut = Carbon::parse($cahier->heure_debut);
        $retardMax = $heureDebut->copy()->addMinutes(15);

        if ($heureScan->lessThanOrEqualTo($retardMax)) {
            $presence->status = 'present';
        } else {
            $presence->status = 'retard';
        }

        $presence->valide = true;
    }

    $presence->ecue_id = $cahier->ecue_id;
    $presence->save();
}else {
    // Vérifier s'il existe une présence brute sans session_id
    $presenceSansSession = Presence::where('etudiant_id', $etudiant->id)
        ->whereDate('date_presence', $cahier->date)
        ->whereNull('session_id')
        ->first();

    if ($presenceSansSession) {
        // Mettre à jour la présence existante comme "absent" (scan invalide)
        $presenceSansSession->status = 'absent';
        $presenceSansSession->valide = false;
        $presenceSansSession->ecue_id = $cahier->ecue_id;
        $presenceSansSession->save();

        Log::info("Scan sans session trouvé → marqué absent pour l'étudiant ID {$etudiant->id}, cahier ID {$cahier->id}");
    } else {
        // Aucun scan du tout → créer une ligne d'absence
        Presence::create([
            'etudiant_id' => $etudiant->id,
            'ecue_id' => $cahier->ecue_id,
            'date_presence' => Carbon::parse($cahier->date)->setTimeFromTimeString($cahier->heure_debut),
            'status' => 'absent',
            'valide' => false,
            'created_by' => 1, // système ou admin
        ]);

        Log::info("Aucune trace → absent créé pour étudiant ID {$etudiant->id}, cahier ID {$cahier->id}");
    }
}


}
}}