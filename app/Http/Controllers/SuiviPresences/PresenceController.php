<?php

namespace App\Http\Controllers\SuiviPresences;

use App\Models\Presence;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    // Liste toutes les présences
    public function index()
    {
        return Presence::with(['user', 'cour'])->get();
    }

    // Enregistrement de présence (scanner un QR code)
    public function store(Request $request)
    {
        $request->validate([
            'cour_id' => 'required|exists:cours,id',
        ]);

        $presence = Presence::create([
            'user_id' => Auth::id(),
            'cour_id' => $request->cour_id,
            'date' => now(),
            'est_validee' => false
        ]);

        return response()->json(['message' => 'Présence enregistrée', 'data' => $presence], 201);
    }

    // Valider une présence 
    public function valider($id)
    {
        $presence = Presence::findOrFail($id);
        $presence->est_validee = true;
        $presence->save();

        return response()->json(['message' => 'Présence validée']);
    }

    // Liste des présences d’un utilisateur
    public function byUser($userId)
    {
        return Presence::with('cour')->where('user_id', $userId)->get();
    }

    
}
