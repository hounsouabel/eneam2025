<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exceptions\InvalidExcelDataException;
use App\Models\Etudiant;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Exception;

class EtudiantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Departement::all();
        //dd($etudiants);
        $titlepage = "Gestion des départements";
        $title = "Départements";

        return view('app.etudiants.index', compact('etudiants', 'titlepage', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlepage = "Créer un département";
        $title = "Départements";

        return view('app.etudiants.create', compact('titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:etudiants,code'],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Création du département
        Departement::create([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'ufr_id' => 1, // UFR par défaut
            'slug' => Str::slug($validated['nom']), // Création automatique du slug
            //'created_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('etudiants.index')->with('success', 'Département créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Non utilisé pour l'instant
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $id = $id ? decryptid($id) : $id;
        if (!$id) return redirect()->route('etudiants.index');
        $departement = Departement::findOrFail($id);
        $titlepage = "Modifier le département";
        $title = "Départements";

        return view('app.etudiants.edit', compact('departement', 'titlepage', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $departement = Departement::findOrFail($id);

        // Validation des données
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:etudiants,code,' . $departement->id],
            'nom'  => ['required', 'string', 'max:255'],
        ]);

        // Mise à jour du département
        $departement->update([
            'code' => $validated['code'],
            'nom' => $validated['nom'],
            'slug' => Str::slug($validated['nom']),
            //'updated_by' => auth()->id(), // Si authentification disponible
        ]);

        return redirect()->route('etudiants.index')->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $departement = Departement::findOrFail($id);

        //$departement->deleted_by = auth()->id(); // Si besoin de suivre qui a supprimé
        $departement->save();

        $departement->delete(); // Soft delete

        return redirect()->route('etudiants.index')->with('success', 'Département supprimé avec succès.');
    }

    public function import()
    {
        $classes = Classe::all();
        return view('app.etudiants.import', compact('classes'));
    }

    public function postImport(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $request->validate([
            'fichier' => 'required|fichier|mimes:xlsx,xls',
        ]);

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
        $clieu_naissance=$request->get('lieu_naissance');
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
                $sexe = $worksheet->getCell($csexe . $row)->getCalculatedValue();
                $telephone = $worksheet->getCell($ctelephone . $row)->getCalculatedValue();
                $nationalite = $worksheet->getCell($cnationalite . $row)->getCalculatedValue();
                $annee_etude = $worksheet->getCell($cannee_etude . $row)->getCalculatedValue();
                $date_validation = $worksheet->getCell($cdate_validation . $row)->getCalculatedValue();

                Etudiant::updateOrCreate(
        ['matricule' => $matricule],
            [
                        'nom' => $nom,
                        'prenom' => $prenom,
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
