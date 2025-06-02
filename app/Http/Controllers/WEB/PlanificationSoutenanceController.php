<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Defense;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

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
        $titlepage = "Planification";
        $title = "Soutenances";

        return view('app.planification.index', compact( 'titlepage', 'title'));
    }
    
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