<?php

namespace App\Http\Controllers\GestionReclamations;

use App\Http\Controllers\Controller;
use App\Models\gestion_reclamation\Quittance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuittanceController extends Controller
{
    /**
     * Afficher la liste des quittances.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $quittances = Quittance::all();
        return view('admin.quittances.index', compact('quittances'));
    }

    /**
     * Afficher le formulaire d'importation d'une quittance.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.quittances.create');
    }

    /**
     * Importer une quittance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf|max:10240', // Valider que le fichier est un PDF
        ]);

        // Stocker le fichier PDF dans le dossier "quittances"
        $filePath = $request->file('file')->store('quittances', 'public');

        // Enregistrer la quittance dans la base de données
        Quittance::create([
            'file_path' => $filePath,
        ]);

        return redirect()->route('quittances.index')->with('success', 'Quittance importée avec succès.');
    }

    public function view($id)
    {
        $quittance = Quittance::findOrFail($id);
    
        // Générer l'URL du fichier PDF
        $fileUrl = asset('storage/' . $quittance->file_path);
    
        return view('admin.quittances.view', compact('fileUrl', 'quittance'));
    }

    /**
     * Supprimer une quittance.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $quittance = Quittance::findOrFail($id);
        Storage::disk('public')->delete($quittance->file_path);
        $quittance->delete();

        return redirect()->route('quittances.index')->with('success', 'Quittance supprimée avec succès.');
    }
}