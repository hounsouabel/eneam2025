<?php

use App\Models\Cour;
use App\Models\Programmation_rattrapage;
use App\Models\Ufr;
use App\Models\Classe;
use App\Models\Contrat;
use App\Models\Annee;
use App\Models\Cahier;
use App\Models\Cycle;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Ue;
use App\Models\Ecue;
use App\Models\User;
use App\Models\Enseignant;
use App\Models\Programmation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


function showEtat($etat)
{
    if ($etat == 0) {
        return "Programmé";
    } else if ($etat == 1) {
        return "En cours";
    } else if ($etat == 2) {
        return "Terminé";
    } else if ($etat == 3) {
        return "Payé";
    } else {
        return "Inconnu";
    }
}
function getUfr()
{
    $user = Auth::user();
    /* $user = User::first(); */
    if ($user->hasRole('ROLE_ADMINISTRATEUR@')) {
        return Ufr::find(session()->get('UFR_ID'));
    } else if (!$user->hasRole('ROLE_RESPONSABLE')) {
        return Ufr::find($user->ufr_id);
    } else {
        return null;
    }
}

function getClasse()
{
    $user = Auth::user();
    if ($user->hasRole('ROLE_RESPONSABLE')) {
        return Classe::find($user->classe_id);
    } else {
        return Classe::find(session()->get('CLASSE_ID'));
    }
}

function getAnnee()
{
    if (session()->has('ANNEE_ID')) {
        $annee = Annee::find(session()->get('ANNEE_ID'));
    } else {
        $annee = Annee::orderBy('id', 'desc')->first();
        session()->put('ANNEE_ID', $annee ? $annee->id : null);
    }
    return $annee;
}

function getLastAnnee()
{
    $annee = Annee::orderBy('id', 'desc')->first();
    return $annee;
}

function archive()
{
    $annees = Annee::where('id', '<>', getLastAnnee()->id)->orderBy('nom', 'desc')->get();
    return $annees;
}

function getSemestre($niveau)
{
    $debut = 1 + 2 * ($niveau - 1);
    return array($debut, $debut + 1);
}

function getCoursByClasseBySemestre($classe_id, $semestre)
{
    $cours = Cour::where('classe_id', $classe_id)
        ->where('semestre', $semestre)
        ->orderBy('ue_id')
        ->get();

    // ⚠️ Exclure les cours sans ue_id (à part si tu veux les gérer différemment)
    $cours = $cours->filter(fn($c) => $c->ue_id !== null);

    // Grouper par ue_id
    return $cours->groupBy('ue_id')->map(function ($coursGroup) {
        $ueData = $coursGroup->first();

        return [
            'id' => $ueData->ue_id, //Ajouter maintenant
            'code_ue' => $ueData->code_ue ?? '',
            'ue' => $ueData->ue_id ?? '',
            'credit' => $ueData->credit ?? '',
            'ecues' => $coursGroup->map(function ($ecue) {
                return [
                    'cours_id' => $ecue->id, // <= l'ID du cours ici
                    'code_ecue' => $ecue->code_ecue ?? '',
                    'ecue' => $ecue->ecue ?? '',
                    'enseignant' => $ecue->enseignant ?? '',
                    'masse' => $ecue->heure_theorique ?? ''
                ];
            })->values()
        ];
    })->values();
}


function getProgrammationByClasseBySemestre($classe_id, $semestre)
{
    return Programmation::where([
        'classe_id' => $classe_id,
        'semestre' => $semestre,
        'annee_id' => getAnnee()->id,
    ])
        ->with(['ue', 'enseignantRelation', 'ecueRelation']) // relations à définir si ce n'est pas fait
        ->get()
        ->groupBy('ue_id');
}

//Rattrapage
function getProgrammationByClasseBySemestreRattrapage($classe_id, $semestre)
{
    return Programmation_rattrapage::where([
        'classe_id' => $classe_id,
        'semestre' => $semestre,
        'annee_id' => getAnnee()->id,
    ])
        ->with(['ue', 'enseignantRelation', 'ecueRelation']) // relations à définir si ce n'est pas fait
        ->get()
        ->groupBy('ue_id');
}

function getProgrammationByClasseBySemestreV($classe_id, $semestre)
{
    return Programmation::where([
        'classe_id' => $classe_id,
        'semestre' => $semestre,
        'annee_id' => getAnnee()->id,
    ])
        ->where('etat', 1) // Filtrer uniquement les cours programmés
        ->with(['ue', 'enseignantRelation', 'ecueRelation']) // relations à définir si ce n'est pas fait
        ->get()
        ->groupBy('ue_id');
}

function getProgrammationByClasseBySemestreVT($classe_id, $semestre)
{
    return Programmation::where([
        'classe_id' => $classe_id,
        'semestre' => $semestre,
        'annee_id' => getAnnee()->id,
    ])
        // Filtrer uniquement les cours programmés
        ->with(['ue', 'enseignantRelation', 'ecueRelation']) // relations à définir si ce n'est pas fait
        ->get()
        ->groupBy('ue_id');
}

/* Pour les statistques et du tableau de bord de l'adminitrateur */

function getProgrammationByUfr($ufr_id)
{
    return Programmation::with(['classe.filiere.departement'])
        ->where('etat', 1)
        ->whereHas('classe.filiere.departement', function ($query) use ($ufr_id) {
            $query->where('ufr_id', $ufr_id);
        })
        ->where('annee_id', getAnnee()->id)
        ->get();
}

function getEnseignantsByDepartement($departement_id)
{
    return User::whereHas('exercer', function ($query) use ($departement_id) {
        $query->whereHas('ufr.departements', function ($subQuery) use ($departement_id) {
            $subQuery->where('id', $departement_id);
        });
    })->get();
}

function getContratByDepartement($departement_id)
{
    return Contrat::with('user.exercer')
        ->whereHas('user.exercer', function ($query) use ($departement_id) {
            $query->whereHas('ufr.departements', function ($subQuery) use ($departement_id) {
                $subQuery->where('id', $departement_id);
            })
                ->where('annee_id', getAnnee()->id);
        })
        ->get();
}

function getClassesByCycle($cycle_id)
{
    return Classe::where('cycle_id', $cycle_id)->get();
}

/* Fin pour les statistiques et le tebleau de bord */


function getEcueByClasseBySemestre($classe_id, $semestre)
{
    /* $cours = DB::select("SELECT programmations.id, ue_id, code_ue, ecue1 as ecue_id, code_ecue1 as code_ecue, heure_theorique1 as heure_theorique, heure_execute1 as heure_execute, etat1 as etat, date_debut1 as date_debut, date_fin1 as date_fin from programmations where ecue1 is not null and classe_id=" . $classe_id . " and semestre=" . $semestre . " and annee_id=" . getAnnee()->id . "
                         UNION
                         SELECT programmations.id, ue_id, code_ue, ecue2 as ecue_id, code_ecue1 as code_ecue, heure_theorique2 as heure_theorique, heure_execute2 as heure_execute, etat2 as etat, date_debut2 as date_debut, date_fin2 as date_fin from programmations where ecue2 is not null and classe_id=" . $classe_id . " and semestre=" . $semestre . " and annee_id=" . getAnnee()->id);
    return $cours; */
    return DB::table('programmations')
        ->select(
            'programmations.id',
            'programmations.ue_id',
            'programmations.ecue as ecue_id',
            'programmations.heure_theorique',
            'programmations.heure_execute',
            'programmations.etat',
            'programmations.date_debut',
            'programmations.date_fin',
            'ues.code as code_ue',
            'ues.nom as ue_nom',
            'ecues.code as code_ecue',
            'ecues.nom as ecue_nom'
        )
        ->join('ues', 'programmations.ue_id', '=', 'ues.id')
        ->join('ecues', 'programmations.ecue', '=', 'ecues.id')
        ->where('programmations.classe_id', $classe_id)
        ->where('programmations.semestre', $semestre)
        ->where('programmations.annee_id', getAnnee()->id)
        ->whereNotNull('programmations.ecue')
        ->get()
        ->groupBy('ue_id');
}

function getEcueByClasseBySemestreV($classe_id, $semestre)
{
    return DB::table('cours')
        ->select(
            'cours.id',
            'cours.ue_id',
            'cours.ecue as ecue_id',
            'cours.heure_theorique',
            'ues.code as code_ue',
            'ues.nom as ue_nom',
            'ecues.code as code_ecue',
            'ecues.nom as ecue_nom'
        )
        ->join('ues', 'cours.ue_id', '=', 'ues.id')
        ->join('ecues', 'cours.ecue', '=', 'ecues.id')
        ->where('cours.classe_id', $classe_id)
        ->where('cours.semestre', $semestre)
        ->whereNotNull('cours.ecue')
        ->get()
        ->groupBy('ue_id');
}

function getEcueByClasse($classe_id)
{
    /* $cours = DB::select("SELECT programmations.id, ue_id, code_ue, ecue1 as ecue_id, code_ecue1 as code_ecue, heure_theorique1 as heure_theorique, heure_execute1 as heure_execute, etat1 as etat, date_debut1 as date_debut, date_fin1 as date_fin from programmations where ecue1 is not null and classe_id=" . $classe_id  . " and annee_id=" . getAnnee()->id . "
                         UNION
                         SELECT programmations.id, ue_id, code_ue, ecue2 as ecue_id, code_ecue2 as code_ecue, heure_theorique2 as heure_theorique, heure_execute2 as heure_execute, etat2 as etat, date_debut2 as date_debut, date_fin2 as date_fin from programmations where ecue2 is not null and classe_id=" . $classe_id  . " and annee_id=" . getAnnee()->id);
    return $cours; */
    return DB::table('programmations')
        ->select(
            'programmations.id',
            'programmations.ue_id',
            'programmations.ecue',
            'programmations.heure_theorique',
            'programmations.heure_execute',
            'programmations.etat',
            'programmations.date_debut',
            'programmations.date_fin',
            'ues.code as code_ue',
            'ues.nom as ue_nom',
            'ecues.code as code_ecue',
            'ecues.nom as ecue_nom'
        )
        ->join('ues', 'programmations.ue_id', '=', 'ues.id')
        ->join('ecues', 'programmations.ecue', '=', 'ecues.id')
        ->where('programmations.classe_id', $classe_id)
        ->where('programmations.annee_id', getAnnee()->id)
        ->whereNotNull('programmations.ecue')
        ->get()
        ->groupBy('ue_id');
}

function getEcueTermineByClasseBySemestre($classe_id, $semestre)
{
    /* $cours = DB::select("SELECT ue_id, code_ue, ecue1 as ecue_id, code_ecue1 as code_ecue, heure_theorique1 as heure_theorique, heure_execute1 as heure_execute, etat1 as etat, date_debut1 as date_debut, date_fin1 as date_fin from programmations where etat1=2 and classe_id=" . $classe_id . " and semestre=" . $semestre . " and annee_id=" . getAnnee()->id . "
                         UNION
                         SELECT ue_id, code_ue, ecue2 as ecue_id, code_ecue2 as code_ecue, heure_theorique2 as heure_theorique, heure_execute2 as heure_execute, etat2 as etat, date_debut2 as date_debut, date_fin2 as date_fin from programmations where etat2=2 and  classe_id=" . $classe_id . " and semestre=" . $semestre . " and annee_id=" . getAnnee()->id);
    return $cours; */
    return DB::table('programmations')
        ->select(
            'programmations.id',
            'programmations.ue_id',
            'programmations.ecue as ecue_id',
            'programmations.heure_theorique',
            'programmations.heure_execute',
            'programmations.etat',
            'programmations.date_debut',
            'programmations.date_fin',
            'ues.code as code_ue',
            'ues.nom as ue_nom',
            'ecues.code as code_ecue',
            'ecues.nom as ecue_nom'
        )
        ->join('ues', 'programmations.ue_id', '=', 'ues.id')
        ->join('ecues', 'programmations.ecue', '=', 'ecues.id')
        ->where('programmations.classe_id', $classe_id)
        ->where('programmations.semestre', $semestre)
        ->where('programmations.annee_id', getAnnee()->id)
        ->where('programmations.etat', 2)
        ->whereNotNull('programmations.ecue')
        ->get()
        ->groupBy('ue_id');
}

function getEnseignantsByUfr($ufr_id)
{
    return User::whereHas('exercer', function ($query) use ($ufr_id) {
        $query->where('ufr_id', $ufr_id);
    })->get();
}

function getContratByUfr($ufr_id)
{
    $contrats = Contrat::with('user.exercer')
        ->whereHas('user.exercer', function ($query) use ($ufr_id) {
            $query->where('ufr_id', $ufr_id)
                ->where('annee_id', getAnnee()->id);
        })
        ->get();
    return $contrats;
}

function getContratByUfrByEnseignant($ufr_id, $enseignant_id)
{
    $contrats = Contrat::with('user.exercer')
        ->whereHas('user.exercer', function ($query) use ($ufr_id, $enseignant_id) {
            $query->where('ufr_id', $ufr_id)
                ->where('user_id', $enseignant_id)
                ->where('annee_id', getAnnee()->id);
        })
        ->get();
    return $contrats;
}

function resumeCours($cours)
{
    $resume = [
        'heures_theoriques' => 0,
        'details' => [],
    ];

    foreach ($cours as $cycle) {
        if (!empty($cycle) && is_array($cycle)) {
            foreach ($cycle as $item) {
                if (isset($item->heure_theorique) && is_numeric($item->heure_theorique)) {
                    $resume['heures_theoriques'] += $item->heure_theorique;
                    $resume['details'][] = [
                        'cours_id' => $item->cours_id,
                        'ue_id' => $item->ue_id,
                        'ecue_id' => $item->ecue_id,
                        'contrat_id' => $item->contrat_id,
                        'classe_id' => $item->classe_id,
                        'semestre' => $item->semestre,
                        'montant' => $item->montant,
                        'heure_theorique' => $item->heure_theorique,
                        'heure_execute' => $item->heure_execute,
                        'etat' => $item->etat,
                        'date_debut' => $item->date_debut,
                        'date_fin' => $item->date_fin,
                    ];
                }
            }
        }
    }

    return $resume;
}


function getCoursByContrat($contrat_id)
{
    return DB::table('programmations')
        ->where('contrat_id', $contrat_id)
        ->select(
            'ue_id',
            'ecue',
            'contrat_id',
            'classe_id',
            'semestre',
            'montant',
            'heure_theorique',
            'heure_execute',
            'etat',
            'date_debut',
            'date_fin'
        )
        ->get();
}
function getCoursByEnseignantByCycleByUfr($enseignant_id, $cycle_id, $ufr_id)
{
    return DB::table('programmations')
        ->join('classes', 'programmations.classe_id', '=', 'classes.id')
        ->join('filieres', 'classes.filiere_id', '=', 'filieres.id')
        ->join('departements', 'filieres.departement_id', '=', 'departements.id')
        ->where('programmations.enseignant', $enseignant_id)
        ->where('classes.cycle_id', $cycle_id)
        ->where('departements.ufr_id', $ufr_id)
        ->where('programmations.annee_id', getAnnee()->id)
        ->whereNotNull('programmations.date_debut')
        ->whereNotNull('programmations.date_fin')
        ->select(
            'programmations.id as cours_id',
            'programmations.ue_id',
            'programmations.ecue',
            'programmations.contrat_id',
            'programmations.classe_id',
            'programmations.semestre',
            'programmations.montant',
            'programmations.heure_theorique',
            'programmations.heure_execute',
            'programmations.etat',
            'programmations.date_debut',
            'programmations.date_fin'
        )
        ->get();
}

function getCoursByEnseignantByUfr($enseignant_id, $ufr_id)
{
    /* $cours = DB::select("SELECT programmations.id as cours_id, ue_id, ecue1 as ecue_id, contrat1_id as contrat_id, classe_id, semestre, montant, heure_theorique1 as heure_theorique, heure_execute1 as heure_execute, etat1 as etat, date_debut1 as date_debut, date_fin1 as date_fin from programmations, classes, filieres, departements where programmations.classe_id = classes.id  and classes.filiere_id = filieres.id and filieres.departement_id = departements.id AND date_debut1 IS NOT NULL AND date_fin1 IS NOT NULL AND enseignant1=" . $enseignant_id . " and annee_id=" . getAnnee()->id . " and departements.ufr_id=" . $ufr_id . "
                        UNION
                       SELECT programmations.id as cours_id, ue_id, ecue2 as ecue_id, contrat2_id as contrat_id, classe_id, semestre, montant, heure_theorique2 as heure_theorique, heure_execute2 as heure_execute, etat2 as etat, date_debut2 as date_debut, date_fin2 as date_fin from programmations, classes, filieres, departements where programmations.classe_id = classes.id and classes.filiere_id = filieres.id and filieres.departement_id = departements.id AND date_debut2 IS NOT NULL AND date_fin2 IS NOT NULL AND enseignant2=" . $enseignant_id . " and annee_id=" . getAnnee()->id . " and departements.ufr_id=" . $ufr_id);
    return $cours; */
    // Requête pour récupérer les cours liés à un enseignant et un UFR
    $cours = DB::table('programmations')
        ->join('classes', 'programmations.classe_id', '=', 'classes.id')
        ->join('filieres', 'classes.filiere_id', '=', 'filieres.id')
        ->join('departements', 'filieres.departement_id', '=', 'departements.id')
        ->where('programmations.enseignant', $enseignant_id) // Utilise la nouvelle colonne `enseignant_id`
        ->where('departements.ufr_id', $ufr_id) // Filtre par UFR
        ->where('programmations.annee_id', getAnnee()->id) // Filtre par année académique
        ->whereNotNull('programmations.date_debut') // Assure que la date de début est définie
        ->whereNotNull('programmations.date_fin') // Assure que la date de fin est définie
        ->select(
            'programmations.id as cours_id',
            'programmations.ue_id',
            'programmations.ecue',
            'programmations.contrat_id',
            'programmations.classe_id',
            'programmations.semestre',
            'programmations.montant',
            'programmations.heure_theorique',
            'programmations.heure_execute',
            'programmations.etat',
            'programmations.date_debut',
            'programmations.date_fin'
        )
        ->get();

    return $cours;
}

function nombreCoursSansContraByUfr($enseignant_id, $ufr_id)
{
    $nombre = 0;
    foreach (getCoursByEnseignantByUfr($enseignant_id, $ufr_id) as $cours) {
        if ($cours->contrat_id === null) {
            $nombre += 1;
        }
    }
    return $nombre;
}

function nombreCoursSansContratByCycleByUfr($enseignant_id, $cycle_id, $ufr_id)
{
    $nombre = 0;
    foreach (getCoursByEnseignantByCycleByUfr($enseignant_id, $cycle_id, $ufr_id) as $cours) {
        if ($cours->contrat_id === null) {
            $nombre += 1;
        }
    }
    return $nombre;
}

function nombreCoursSansContratByUfr($enseignant_id, $ufr_id)
{
    $nombre = 0;
    foreach (Cycle::get() as $cycle) {
        $nombre += nombreCoursSansContratByCycleByUfr($enseignant_id, $cycle->id, $ufr_id);
    }
    return $nombre;
}

function getTotalHeureByEnseignantByCycleByUfr($enseignant_id, $cycle_id, $ufr_id)
{
    $total_heure_theorique = 0;

    foreach (getCoursByEnseignantByCycleByUfr($enseignant_id, $cycle_id, $ufr_id) as $cours) {
        $total_heure_theorique += $cours->heure_theorique;
    }
    return $total_heure_theorique;
}

function getTotalHeureByEnseignantByUfr($enseignant_id, $ufr_id)
{
    $total_heure_theorique = 0;

    foreach (getCoursByEnseignantByUfr($enseignant_id, $ufr_id) as $cours) {
        $total_heure_theorique += $cours->heure_theorique;
    }
    return $total_heure_theorique;
}

function getTotalHeureByContrat($contrat_id)
{
    $total_heure_theorique = 0;

    foreach (getCoursByContrat($contrat_id) as $cours) {
        $total_heure_theorique += $cours->heure_theorique;
    }
    return $total_heure_theorique;
}

function nombreCoursByEnseignantByUfr($enseignant_id, $ufr_id)
{
    $nombre = 0;
    foreach (Cycle::get() as $cycle) {
        $nombre += count(getCoursByEnseignantByCycleByUfr($enseignant_id, $cycle->id, $ufr_id));
    }
    return $nombre;
}

function rechercherUe($val)
{
    $ue = Ue::find($val);
    if ($ue) {
        return $ue;
    } else {
        $ue = Ue::create([
            'nom' => $val
        ]);
        return $ue;
    }
}

function rechercherEcue($val)
{
    $ecue = Ecue::find($val);
    if ($ecue) {
        return $ecue;
    } else {
        $ecue = Ecue::create([
            'nom' => $val
        ]);
        return $ecue;
    }
}

function rechercherEnseignant($val)
{
    return User::find($val)?->hasRole('Enseignant') ? User::find($val) : null;
}

function rechercherClasse($val)
{
    return Classe::find($val);
}

function isTransmis($departement_id)
{
    $programmations = DB::select("Select programmations.*
                    FROM programmations
                    INNER JOIN classes ON programmations.classe_id = classes.id
                    INNER JOIN filieres ON classes.filiere_id = filieres.id
                    WHERE programmations.annee_id=" . getAnnee()->id . "
                    AND filieres.departement_id=" . $departement_id . "
                    ");
    if (count($programmations) > 0) {
        return true;
    } else {
        return false;
    }
}

function getStatus($etat, $date)
{
    if ($etat == 0) {
        return "Non programmé";
    } else if ($etat == 1) {
        return "Programmé";
    } else if ($etat == 2) {
        return "Terminé";
    }
}

function getStatusColor($etat, $date)
{
    if ($etat == 0) {
        return "danger";
    } else if ($etat == 1) {
        return "warning";
    } else if ($etat == 2) {
        return "success";
    }
}
// function encryptid($id)
// {
//     if ($id) {
//         $key = "@EC0ntr@T@2024$";
//         $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
//         $iv = openssl_random_pseudo_bytes($ivlen);
//         $ciphertext_raw = openssl_encrypt($id, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
//         $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
//         $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
//         return $ciphertext;
//     } else {
//         return null;
//     }
// }
function tronque($chaine, $max)
{
    // Nombre de caractère
    if (strlen($chaine) >= $max) {
        // Met la portion de chaine dans $chaine
        $chaine = substr($chaine, 0, $max);
        // position du dernier espace
        $espace = strrpos($chaine, " ");
        // test si il ya un espace
        if ($espace)
            // si ya 1 espace, coupe de nouveau la chaine
            $chaine = substr($chaine, 0, $espace);
        // Ajoute ... à la chaine
        $chaine .= '...';
    }
    return $chaine;
}


function arrondir_nombre($nombre)
{
    // Si le nombre est un entier, le retourner tel quel
    if (is_int($nombre)) {
        return $nombre;
    }
    // Si le nombre contient une virgule, arrondir à deux chiffres après la virgule
    if (strpos($nombre, '.') !== false) {
        return number_format(round($nombre, 2), 2, ',', ' ');
    }
    // Sinon, retourner le nombre tel quel
    return $nombre;
}

function dureeCours($heure1, $heure2)
{
    $heure1 = strtotime($heure1);
    $heure2 = strtotime($heure2);

    $diff_seconds = abs($heure2 - $heure1); // Calcul de la différence en secondes

    // Conversion de la différence de temps en heures décimales
    $hours = floor($diff_seconds / 3600); // 3600 secondes dans une heure
    $minutes = ($diff_seconds % 3600) / 60; // Reste des secondes converties en minutes
    $decimal_time = $hours + ($minutes / 60); // Convertir les minutes en heures décimales

    return $decimal_time;
}

function heureExecute($programmation_id, $ecue_id)
{
    $params = ['programmation_id' => $programmation_id, 'ecue_id' => $ecue_id];
    $cumul = Cahier::where($params)->sum('duree');
    return $cumul;
}
function getEtatCours($programmation_id, $ecue_id)
{
    $cours = Programmation::find($programmation_id);
    if ($cours->ecue1 == $ecue_id) {
        return $cours->etat1;
    } else {
        return $cours->etat2;
    }
}
function checkEtatCours($programmation_id, $ecue_id)
{
    $cours = Programmation::find($programmation_id);
    $params = ['programmation_id' => $programmation_id, 'ecue_id' => $ecue_id];
    $cumul = Cahier::where($params)->sum('duree');

    if ($cumul >= $cours->heure_theorique) {
        $cours->etat = 2;
        $cours->date_debut = Cahier::where($params)->min('date');
        $cours->date_fin = Cahier::where($params)->max('date');
    } else if ($cumul > 0) {
        $cours->etat = 1;
        $cours->date_debut = Cahier::where($params)->min('date');
        $cours->date_fin = Cahier::where($params)->max('date');
    } else {
        $cours->etat = 0;
    }

    $cours->save();
}

function terminerCours($programmation_id, $ecue_id)
{
    $cours = Programmation::find($programmation_id);

    if (!$cours) {
        return false; // Programmation non trouvée
    }

    // Mettre l'état à 2 (Terminé)
    $cours->etat = 2;

    // Optionnel : Mettre à jour les dates de début et fin basées sur le cahier
    $params = ['programmation_id' => $programmation_id, 'ecue_id' => $ecue_id];
    $dateDebut = Cahier::where($params)->min('date');
    $dateFin = Cahier::where($params)->max('date');

    if ($dateDebut && $dateFin) {
        $cours->date_debut = $dateDebut;
        $cours->date_fin = $dateFin;
    }

    return $cours->save();
}

function getCD($departement_id)
{
    return User::where('departement_id', $departement_id)->first();
}

function getClasseByDepartement($departement_id)
{
    $classes = Classe::with('filiere')
        ->whereHas('filiere', function ($query) use ($departement_id) {
            $query->where('departement_id', $departement_id);
        })
        ->get();
    return $classes;
}

function getClasseByDepartementByCycle($departement_id, $cycle_id)
{
    $classes = Classe::with('filiere')
        ->whereHas('filiere', function ($query) use ($departement_id, $cycle_id) {
            $query->where('departement_id', $departement_id)->where('cycle_id', $cycle_id)->orderBy('filiere_id', 'asc');
        })
        ->get();
    return $classes;
}

function getFilieresByUfr($ufr_id)
{
    return Filiere::with('departement')
        ->whereHas('departement', function ($query) use ($ufr_id) {
            $query->where('ufr_id', $ufr_id);
        })
        ->get();
}

function getClassesByUfr($ufr_id)
{
    return Classe::with('filiere.departement')
        ->whereHas('filiere.departement', function ($query) use ($ufr_id) {
            $query->where('ufr_id', $ufr_id);
        })
        ->get();
}

function formaterDate($date)
{
    return Carbon::createFromFormat('Y-m-d', $date)->locale('fr-FR')->isoFormat('DD MMMM YYYY');
}

function formaterDateOtherFormat($date)
{
    return Carbon::createFromFormat('Y-m-d', $date)->format('d/m/Y');
}

function contratAUnFichier($contratId)
{
    $contrat = Contrat::find($contratId);

    // Si le contrat n'existe pas ou si le champ fichier est null, on retourne false
    if (!$contrat || is_null($contrat->fichier)) {
        return false;
    }

    return true;
}

function getNomFichierContrat($contrat_id)
{
    $contrat = Contrat::find($contrat_id);

    if (!$contrat) {
        return null; // ou throw une exception si tu préfères
    }

    return $contrat->fichier; // retourne null si le champ est vide
}
