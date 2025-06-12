<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Annee;
use App\Models\Defense;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Soutenance;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PlanificationSoutenanceController extends Controller
{
    public function test()
    {
        return view('app.planification.test');
    }

    /**
     * affiche la page de plannification des soutenances
     * @return \Illuminate\Contracts\View\View
     */
    public function showPage()
    {
        $titlepage = "Planification Manuelle";
        $title = "Soutenances";
        // $binomesAPlanifier = Binome::whereDoesntHave('soutenances', function($query) {
        //     $query->whereIn('statut', ['Planifiée', 'Confirmée']);
        // })
        // ->with(['etudiant1', 'etudiant2', 'maitre_memoire_attribue'])
        // ->get();
    
        // // Soutenances existantes
        // $soutenances = Soutenance::with(['binome.etudiant1', 'binome.etudiant2', 'salle'])
        //     ->get();

        // return view(view: 'app.planification.manuelle', compact( 'titlepage', 'title','binomesAPlanifier','soutenances'));

        // Binômes sans soutenance planifiée
    $unplannedBinomes = Binome::whereDoesntHave('soutenances')
    ->with(['etudiant1', 'etudiant2'])
    ->get();

// Soutenances déjà planifiées (formatées pour FullCalendar)
$plannedSoutenances = Soutenance::with(['binome.etudiant1', 'binome.etudiant2'])
    ->get()
    ->map(function ($soutenance) {
        return [
            'title' => $soutenance->binome->etudiant1->name . ' & ' . $soutenance->binome->etudiant2->name,
            'start' => $soutenance->date . 'T' . $soutenance->debut_creneau,
            'end' => $soutenance->date . 'T' . $soutenance->fin_creneau,
            'extendedProps' => [
                'binome_id' => $soutenance->binome_id,
                'soutenance_id' => $soutenance->id
            ],
            'backgroundColor' => '#0d6efd',
            'borderColor' => '#0d6efd'
        ];
    });

        return view('app.planification.manuelle', compact( 'titlepage', 'title','plannedSoutenances','unplannedBinomes'));

    }

    public function storePlanning(Request $request)
{
    $request->validate([
        'soutenances' => 'required|array',
        'soutenances.*.binome_id' => 'required|exists:binomes,id',
        'soutenances.*.date' => 'required|date',
        'soutenances.*.debut_creneau' => 'required|date_format:H:i:s',
        'soutenances.*.fin_creneau' => 'required|date_format:H:i:s|after:soutenances.*.debut_creneau',
    ]);

    DB::beginTransaction();

    try {
        // Supprimer les anciennes soutenances non confirmées
        Soutenance::where('statut', 'Planifiée')->delete();

        // Créer les nouvelles soutenances
        foreach ($request->soutenances as $soutenanceData) {
            Soutenance::create([
                'binome_id' => $soutenanceData['binome_id'],
                'date' => $soutenanceData['date'],
                'debut_creneau' => $soutenanceData['debut_creneau'],
                'fin_creneau' => $soutenanceData['fin_creneau'],
                'statut' => 'Planifiée',
                'annee_id' => Annee::current()->id,
                // 'created_by' => auth()->id()    public function store(Request $request)
// {
//     $request->validate([
//         'binome_id' => 'required|exists:binomes,id',
//         'date' => 'required|date',
//         'debut_creneau' => 'required',
//         'fin_creneau' => 'required'
//     ]);

//     $soutenance = Soutenance::create([
//         'binome_id' => $request->binome_id,
//         'date' => $request->date,
//         'debut_creneau' => $request->debut_creneau,
//         'fin_creneau' => $request->fin_creneau,
//         'statut' => 'Planifiée',
//         'salle_id' => 1, // Par défaut ou à choisir
//         // 'created_by' => auth()->id()
//     ]);

//     return response()->json([
//         'id' => $soutenance->id,
//         'message' => 'Soutenance planifiée avec succès'
//     ]);
// }

// public function savePlanning(Request $request)
// {
//     $request->validate([
//         'planning' => 'required|array',
//         'planning.*.binome_id' => 'required|exists:binomes,id'
//     ]);

//     DB::beginTransaction();
//     try {
//         foreach ($request->planning as $item) {
//             if ($item['id']) {
//                 // Mise à jour existante
//                 Soutenance::find($item['id'])->update([
//                     'date' => $item['date'],
//                     'debut_creneau' => $item['debut_creneau'],
//                     'fin_creneau' => $item['fin_creneau'],
//                     // 'updated_by' => auth()->id()
//                 ]);
//             } else {
//                 // Nouvelle soutenance
//                 Soutenance::create([
//                     'binome_id' => $item['binome_id'],
//                     'date' => $item['date'],
//                     'debut_creneau' => $item['debut_creneau'],
//                     'fin_creneau' => $item['fin_creneau'],
//                     'statut' => 'Planifiée',
//                     'salle_id' => 1, // Par défaut ou à choisir
//                     // 'created_by' => auth()->id()
//                 ]);
//             }
//         }
        
//         DB::commit();
//         return response()->json(['message' => 'Planning enregistré avec succès']);
//     } catch (\Exception $e) {
//         DB::rollBack();
//         return response()->json(['message' => 'Erreur lors de l\'enregistrement'], 500);
//     }
// }
            ]);
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Planning enregistré avec succès']);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

//     public function store(Request $request)
// {
//     $request->validate([
//         'binome_id' => 'required|exists:binomes,id',
//         'date' => 'required|date',
//         'debut_creneau' => 'required',
//         'fin_creneau' => 'required'
//     ]);

//     $soutenance = Soutenance::create([
//         'binome_id' => $request->binome_id,
//         'date' => $request->date,
//         'debut_creneau' => $request->debut_creneau,
//         'fin_creneau' => $request->fin_creneau,
//         'statut' => 'Planifiée',
//         'salle_id' => 1, // Par défaut ou à choisir
//         // 'created_by' => auth()->id()
//     ]);

//     return response()->json([
//         'id' => $soutenance->id,
//         'message' => 'Soutenance planifiée avec succès'
//     ]);
// }

// public function savePlanning(Request $request)
// {
//     $request->validate([
//         'planning' => 'required|array',
//         'planning.*.binome_id' => 'required|exists:binomes,id'
//     ]);

//     DB::beginTransaction();
//     try {
//         foreach ($request->planning as $item) {
//             if ($item['id']) {
//                 // Mise à jour existante
//                 Soutenance::find($item['id'])->update([
//                     'date' => $item['date'],
//                     'debut_creneau' => $item['debut_creneau'],
//                     'fin_creneau' => $item['fin_creneau'],
//                     // 'updated_by' => auth()->id()
//                 ]);
//             } else {
//                 // Nouvelle soutenance
//                 Soutenance::create([
//                     'binome_id' => $item['binome_id'],
//                     'date' => $item['date'],
//                     'debut_creneau' => $item['debut_creneau'],
//                     'fin_creneau' => $item['fin_creneau'],
//                     'statut' => 'Planifiée',
//                     'salle_id' => 1, // Par défaut ou à choisir
//                     // 'created_by' => auth()->id()
//                 ]);
//             }
//         }
        
//         DB::commit();
//         return response()->json(['message' => 'Planning enregistré avec succès']);
//     } catch (\Exception $e) {
//         DB::rollBack();
//         return response()->json(['message' => 'Erreur lors de l\'enregistrement'], 500);
//     }
// }
    
    public function generate(Request $request)
    {
    //     $start_date = Carbon::parse($request->start_date);
    //     $end_date = Carbon::parse($request->end_date);
    //     $time_slots = explode(',', $request->time_slots === '8-17' ? '08:00,09:00,10:00,11:00,12:00,13:00,14:00,15:00,16:00' : $request->time_slots);
    //     $jury_size = 2;

    //     $students = User::where('role', 'student')->get();
    //     $rooms = Room::all();
    //     $teachers = User::where('role', 'teacher')->get();
    //     $defenses = [];
    //     $non_planned = [];

    //     foreach ($students as $student) {
    //         $assigned = false;
    //         for ($date = $start_date->copy(); $date <= $end_date; $date->addDay()) {
    //             if ($date->isWeekend()) continue;
    //             foreach ($time_slots as $time) {
    //                 $available_rooms = Room::whereJsonContains('availabilities', ['date' => $date->toDateString(), 'time' => $time])
    //                     ->whereNotIn('id', Defense::where('date', $date)->where('time', $time)->pluck('room_id'))
    //                     ->get();
    //                 if ($available_rooms->isEmpty()) continue;

    //                 $available_teachers = User::where('role', 'teacher')
    //                     ->whereHas('availabilities', fn($q) => $q->where('date', $date)->where('time', $time))
    //                     ->whereNotIn('id', Defense::where('date', $date)->where('time', $time)->pluck('jury_ids')->flatten())
    //                     ->get();
    //                 if ($available_teachers->count() < $jury_size) continue;

    //                 $room = $available_rooms->first();
    //                 $jury = $available_teachers->take($jury_size)->pluck('id')->toArray();

    //                 $defenses[] = [
    //                     'student_id' => $student->id,
    //                     'student_name' => $student->name,
    //                     'date' => $date->toDateString(),
    //                     'time' => $time,
    //                     'room_id' => $room->id,
    //                     'room_name' => $room->name,
    //                     'jury_ids' => $jury,
    //                     'jury_names' => User::whereIn('id', $jury)->pluck('name')->toArray(),
    //                     'status' => 'pending'
    //                 ];
    //                 $assigned = true;
    //                 break;
    //             }
    //             if ($assigned) break;
    //         }
    //         if (!$assigned) {
    //             $non_planned[] = ['id' => $student->id, 'name' => $student->name];
    //         }
    //     }

    //     Defense::truncate();
    //     Defense::insert($defenses);

    //     return response()->json(['defenses' => $defenses, 'non_planned' => $non_planned]);
    // }

    // public function index()
    // {
    //     $defenses = Defense::with(['student', 'room', 'juries'])->get()->map(function ($d) {
    //         return [
    //             'id' => $d->id,
    //             'student_id' => $d->student_id,
    //             'student_name' => $d->student->name,
    //             'date' => $d->date,
    //             'time' => $d->time,
    //             'room_id' => $d->room_id,
    //             'room_name' => $d->room->name,
    //             'jury_ids' => $d->juries->pluck('id')->toArray(),
    //             'jury_names' => $d->juries->pluck('name')->toArray(),
    //             'status' => $d->status
    //         ];
    //     });
    //     $non_planned = User::where('role', 'student')
    //         ->whereNotIn('id', Defense::pluck('student_id'))
    //         ->get(['id', 'name'])
    //         ->toArray();
    //     return response()->json(['defenses' => $defenses, 'non_planned' => $non_planned]);
    // }

    // public function validate(Request $request)
    // {
    //     Defense::where('status', 'pending')->update(['status' => 'confirmed']);
    //     return response()->json(['message' => 'Planning validé']);
    // }

    // public function update(Request $request, $id)
    // {
    //     $defense = Defense::findOrFail($id);
    //     $defense->update([
    //         'date' => $request->date,
    //         'time' => $request->time,
    //         'room_id' => $request->room_id,
    //         'jury_ids' => $request->jury_ids
    //     ]);
    //     return response()->json(['message' => 'Soutenance mise à jour']);
    }

    public function assign(Request $request)
    {
        // $defense = Defense::create([
        //     'student_id' => $request->student_id,
        //     'date' => $request->date,
        //     'time' => $request->time,
        //     'room_id' => $request->room_id,
        //     'jury_ids' => $request->jury_ids,
        //     'status' => 'pending'
        // ]);
        // return response()->json(['message' => 'Soutenant assignée']);
    }
}