<?php
namespace App\Http\Controllers\SuiviPresences;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function nommerResponsable($userId)
    {
        $user = User::findOrFail($userId);
        $user->is_senateur = true;
        $user->save();

        return response()->json(['message' => 'Responsable de classe désigné']);
    }

    public function imprimerListePresence(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'classe_id' => 'required|integer',
        ]);

        $cours = Cours::whereDate('date_cours', $request->date)
                     ->where('classe_id', $request->classe_id)
                     ->with('presences.user')
                     ->get();

        return response()->json(['cours' => $cours]);
    }
    public function getQrCodeData($cour_id)
{
    $url = route('api.presence.register', ['cour_id' => $cour_id]);
    return response()->json(['qr_data' => $url]);
}

}