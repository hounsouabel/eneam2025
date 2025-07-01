<?php

namespace App\Services;

use App\Models\GestionMemoires\Binome;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MaitreMemoireAttributionService
{
    public function attribuerMaitresAvecChoix($departement_id, $cycle_id)
    {
        // Récupérer les binômes en attente pour le département et cycle donnés
        $binomes = Binome::whereHas('etudiant1', function ($queryEtudiant) use($cycle_id) {
            // Dans la relation 'etudiant1', on cherche les étudiants qui ont une 'classe'
            $queryEtudiant->whereHas('classe', function ($queryClasse) use($cycle_id) {
                // Dans la relation 'classe', on cherche les classes qui ont un 'cycle'
                $queryClasse->whereHas('cycle', function ($queryCycle) use($cycle_id) {
                    // Et enfin, dans la relation 'cycle', on filtre par l'ID du cycle
                    $queryCycle->where('id', $cycle_id);
                });
            });
        })
            ->whereHas('etudiant1', function ($query) use ($departement_id) {
                $query->where('departement_id', $departement_id);
            })
            ->whereHas('etudiant2', function ($query) use ($departement_id) {
                $query->where('departement_id', $departement_id);
            })
            ->where('statut_attribution', 'en attente')
            ->get();

        // Récupérer les professeurs avec leur capacité d'encadrement
        $professeurs = User::role( 'Enseignant')
            ->where('departement_id', $departement_id)
            ->get()
            ->keyBy('id')
            ->map(function ($prof) {
                $prof->capacite_restante = $prof->limite_etudiants - Binome::where('maitre_memoire_attribue_id', $prof->id)->count();
                return $prof;
            });

        DB::beginTransaction();

        try {
            foreach ($binomes as $binome) {
                $attribution_reussie = false;

                // Vérifier les choix dans l'ordre de priorité
                $choix = [
                    $binome->choix_professeur_1_id,
                    $binome->choix_professeur_2_id,
                    $binome->choix_professeur_3_id,
                ];

                foreach ($choix as $prof_id) {
                    if ($prof_id && isset($professeurs[$prof_id]) && $professeurs[$prof_id]->capacite_restante > 0) {
                        $binome->maitre_memoire_attribue_id = $prof_id;
                        $binome->statut_attribution = 'attribué';
                        $binome->save();

                        $professeurs[$prof_id]->capacite_restante--;
                        $attribution_reussie = true;
                        break;
                    }
                }

                if (!$attribution_reussie) {
                    $binome->statut_attribution = 'en attente';
                    $binome->save();
                }
            }

            DB::commit();
            return [
                'status' => 'success',
                'message' => 'Attribution des maîtres de mémoire effectuée avec succès.',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 'error',
                'message' => 'Erreur lors de l\'attribution : ' . $e->getMessage(),
            ];
        }
    }

    public function attribuerMaitresSansChoix($departement_id, $cycle_id)
    {
        // Récupérer les binômes en attente pour le département et cycle donnés
        $binomes = Binome::where('departement_id', $departement_id)
            ->where('cycle_id', $cycle_id)
            ->where('statut_attribution', 'en attente')
            ->get();

        // Récupérer les professeurs avec leur capacité d'encadrement
        $professeurs = User::role( 'Enseignant')
            ->where('departement_id', $departement_id)
            ->get()
            ->keyBy('id')
            ->map(function ($prof) {
                $prof->capacite_restante = $prof->limite_etudiants - Binome::where('maitre_memoire_attribue_id', $prof->id)->count();
                return $prof;
            })
            ->filter(function ($prof) {
                return $prof->capacite_restante > 0;
            })
            ->shuffle();

        DB::beginTransaction();

        try {
            foreach ($binomes as $binome) {
                $professeur_disponible = $professeurs->firstWhere('capacite_restante', '>', 0);

                if ($professeur_disponible) {
                    $binome->maitre_memoire_attribue_id = $professeur_disponible->id;
                    $binome->statut_attribution = 'attribué';
                    $binome->save();

                    $professeurs[$professeur_disponible->id]->capacite_restante--;
                } else {
                    $binome->statut_attribution = 'en attente';
                    $binome->save();
                }
            }

            DB::commit();
            return [
                'status' => 'success',
                'message' => 'Attribution aléatoire des maîtres de mémoire effectuée avec succès.',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 'error',
                'message' => 'Erreur lors de l\'attribution : ' . $e->getMessage(),
            ];
        }
    }
}