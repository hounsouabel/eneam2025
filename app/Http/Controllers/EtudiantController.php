<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Classe;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EtudiantsImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Exception;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::with('classe')->orderBy('nom')->orderBy('prenoms')->paginate(15);
        $titlepage = "Gestion des étudiants";
        $title = "Étudiants";
        return view('admin.etudiants.index', compact('etudiants', 'titlepage', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::orderBy('nom')->get();
        $titlepage = "Importer des étudiants";
        $title = "Étudiants";
        return view('admin.etudiants.create', compact('classes', 'titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fichier_etudiants' => 'required|file|mimes:xlsx,xls',
            'classe_id' => 'required|exists:classes,id'
        ]);

        $file = $request->file('fichier_etudiants');
        $classe_id = $request->input('classe_id');

        DB::beginTransaction();
        try {
           Excel::import(new EtudiantsImport($classe_id), $file);
            DB::commit();
            Log::info("Importation des étudiants terminée avec succès pour la classe ID: {$classe_id}.");
            return redirect()->route('admin.etudiants.index')->with('success', 'Liste des étudiants importée avec succès.');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de l'importation des étudiants: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'importation : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Etudiant::with('classe')->findOrFail($id);
        //dd($etudiant);
        $titlepage = "Détails de l'étudiant";
        $title = "Étudiants";
        return view('admin.etudiants.show', compact('etudiant', 'titlepage', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */   
     public function edit(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $classes = Classe::orderBy('nom')->get();
        $titlepage = "Modifier l'étudiant";
        $title = "Étudiants";
        return view('admin.etudiants.edit', compact('etudiant', 'classes', 'titlepage', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etudiant = Etudiant::findOrFail($id);        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenoms' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:etudiants,email,' . $etudiant->id],
            'date_naissance' => ['nullable', 'date'],
            'lieu_naissance' => ['nullable', 'string', 'max:255'],
            'sexe' => ['nullable', 'string', 'max:10'],
            'nationalite' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'annee_etude' => ['nullable', 'string', 'max:50'],
            'date_validation' => ['nullable', 'date'],
            'classe_id' => ['required', 'exists:classes,id'],
        ]);

        $etudiant->update($validated);

        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete(); // Utilise le Soft Delete si actif

        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
    }


    public function import()
    {
        $classes = Classe::all();
        return view('app.etudiants.import', compact('classes'));
    }

    public function postImport(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls',
            'classe_id' => 'required|exists:classes,id',
        ]);
       
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $file = $request->file('fichier');
        $reader = new Xlsx();
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($file->getRealPath());
        $worksheet = $spreadsheet->getSheet(0);
        $highestRow = $worksheet->getHighestRow();

        $cmatricule=$request->get('matricule');
        $cnom=$request->get('nom');
        $cprenom=$request->get('prenom');
        $cemail=$request->get('email');
        $cdate_naissance=$request->get('date_naissance');
        $clieu_naissance = $request->get('lieu_naissance', 'F');  // défaut sur F
        $csexe=$request->get('sexe');
        $ctelephone=$request->get('telephone');
        $cnationalite=$request->get('nationalite');
        $cannee_etude=$request->get('annee_etude');
        $cdate_validation=$request->get('date_validation');

        DB::beginTransaction();
        try {
            for ($row = 2; $row <= $highestRow; $row++) {
                $matricule = $worksheet->getCell($cmatricule . $row)->getCalculatedValue();
                if ($matricule === null || $matricule === '') {
                    continue;
                }
                $nom = $worksheet->getCell($cnom . $row)->getCalculatedValue();
                $prenom = $worksheet->getCell($cprenom . $row)->getCalculatedValue();
                $email = $worksheet->getCell($cemail . $row)->getCalculatedValue();
                $date_naissance = $worksheet->getCell($cdate_naissance . $row)->getCalculatedValue();
                $lieu_naissance = $worksheet->getCell($clieu_naissance . $row)->getCalculatedValue();
                // fallback si vide
                if ($lieu_naissance === null || $lieu_naissance === '') {
                    $lieu_naissance = $worksheet->getCell('F' . $row)->getCalculatedValue();
                }
                $sexe = $worksheet->getCell($csexe . $row)->getCalculatedValue();
                $telephone = $worksheet->getCell($ctelephone . $row)->getCalculatedValue();
                $nationalite = $worksheet->getCell($cnationalite . $row)->getCalculatedValue();
                $annee_etude = $worksheet->getCell($cannee_etude . $row)->getCalculatedValue();
                $date_validation = $worksheet->getCell($cdate_validation . $row)->getCalculatedValue();

                Etudiant::updateOrCreate(
        ['matricule' => $matricule],
            [
                        'nom' => $nom,
                        'prenoms' => $prenom,
                        'email' => $email,
                        'date_naissance' => $date_naissance,
                        'lieu_naissance' => $lieu_naissance,
                        'sexe' => $sexe,
                        'telephone' => $telephone,
                        'nationalite' => $nationalite,
                        'annee_etude' => $annee_etude,
                        'date_validation' => $date_validation,
                        'classe_id' =>$request->classe_id
                    ] 
                );
            }
            DB::commit();
            return redirect()->back()->with('success', 'Liste d\'étudiants importée avec succès');
        }catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur inattendue s\'est produite : '.$e->getMessage());
        }
    }
}
