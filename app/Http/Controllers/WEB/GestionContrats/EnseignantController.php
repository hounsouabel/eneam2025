<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnseignantRequest;
use App\Http\Requests\UpdateEnseignantRequest;
use App\Models\Banque;
use App\Models\Enseignant;
use App\Models\Exercer;
use App\Models\Grade;
use App\Models\Status;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {


        /* $user = Auth::user(); */
        $user = User::first(); // Pour les tests, utilisez un utilisateur fixe

        $enseignants = getEnseignantsByUfr($user->ufr_id);
        if ($user->hasRole('ROLE_ADMINISTRATEUR')) {
            $enseignants = User::role('ROLE_ENSEIGNANT')
                ->get();
        }


        return view('app.enseignants.index', compact('enseignants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, $npi, $departement_id = null): View
    {
        $banques = Banque::get();
        $grades = Grade::get();
        $status = Status::get();

        // Récupérer le département si l'ID est fourni
        $departement = null;
        if ($departement_id) {
            $departement = \App\Models\Departement::find($departement_id);
        }

        return view(
            'app.enseignants.create',
            compact('banques', 'grades', 'status', 'npi', 'departement', 'departement_id')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEnseignantRequest $request): RedirectResponse
    {

        // $this->authorize('create', Enseignant::class);
        $validated = $request->validated();
        $validated['date_prise_service'] = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['date_prise_service'])->format('Y-m-d');
        $validated['date_naissance'] = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['date_naissance'])->format('Y-m-d');
        /* $validated['password'] = Hash::make($validated['password']); */ // Hash du mot de passe
        $validated['ufr_id'] = 1;

        // Ajouter le département s'il est fourni
        if ($request->departement_id) {
            $validated['departement_id'] = $request->departement_id;
        }

        $enseignant = User::create($validated);
        $user = Auth::user();
        if ($user->hasRole('ROLE_MANAGER') || $user->hasRole('ROLE_ADMINISTRATEUR')) {
            Exercer::create([
                'user_id' => $enseignant->id,
                'ufr_id' => $user->ufr_id,
                'annee_id' => getAnnee()->id,
                'created_by' => Auth::id(),
                'updated_by' => $validated['updated_by'] ?? null,
            ]);
        }
        $enseignant->assignRole('ROLE_ENSEIGNANT');

        // Si un département est spécifié, assigner aussi le rôle de chef de département
        if ($request->departement_id) {
            $enseignant->assignRole('ROLE_CD');
        }
        /* notyf()->addSuccess('Enseignant crée avec success.'); */
        return redirect()->route('enseignants.index')->with('success', 'Enseignant créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $enseignant): View
    {
        // dd($enseignant->grade);
        $enseignant = decryptid($enseignant);
        if (!$enseignant) {
            return view('app.index');
        }
        $enseignant = User::findOrFail($enseignant);
        $grades = Grade::get();
        return view('app.enseignants.show', compact('enseignant', 'grades'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $enseignant): View
    {
        $enseignant = decryptid($enseignant);
        if (!$enseignant) {
            return view('app.index');
        }
        $enseignant = User::findOrFail($enseignant);
        $banques = Banque::get();
        $status = Status::get();
        $grades = Grade::get();

        return view(
            'app.enseignants.edit',
            compact('enseignant', 'banques', 'grades', 'status')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        // $this->authorize('update', $enseignant);
        $validator = Validator::make($request->all(), [
            'nom' => ['required', 'max:191', 'string'],
            'prenom' => ['required', 'max:191', 'string'],
            'adresse' => ['required', 'max:191', 'string'],
            'telephone' => ['required', 'max:191', 'string'],
            'civilite' => ['required', 'max:191', 'string'],
            'npi' => ['required', 'max:191', 'string'],
            'banque_id' => ['required', 'integer', 'exists:banques,id'],
            'compte' => ['required', 'max:191', 'string'],
            'ifu' => ['required', 'string'],
            'nationalite' => ['required', 'max:191', 'string'],
            'sexe' => ['required', 'max:191', 'string'],
            'email' => ['required', 'max:191', 'string', 'email'],
            'profession' => ['required', 'max:191', 'string'],
            'date_naissance' => ['required', 'date_format:d/m/Y', 'before:today'],
            'slug' => ['max:191', 'string'],
            'lieu_naissance' => ['required', 'max:191', 'string'],
            'structure_origine' => ['required', 'max:191', 'string'],
            'corps_cames' => ['max:191', 'string'],
            'annee_inscription_cames' => ['required', 'digits:4', 'integer', 'lt:' . now()->year],
            'premiere_annee_collaboration' => ['required', 'digits:4', 'integer', 'lte:' . date('Y')],
            'corps_fonction_publique' => ['required', 'max:191', 'string'],
            'grade_id' => ['required'],
            'status_id' => ['required'],
            'indice' => ['required', 'max:191', 'string'],
            'nb_enfants' => ['required', 'integer'],
            'poste_administratif' => ['max:191', 'string'],
            'date_prise_service' => ['date_format:d/m/Y', 'before:today'],
            'diplome_recrutement' => ['max:191', 'string'],
            'specialite_diplome_recrutement' => ['required', 'max:191', 'string'],
            'diplome_actuel' => ['required', 'max:191', 'string'],
            'specialite_diplome_actuel' => ['required', 'max:191', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $enseignant = User::findOrFail($id);
        $data = $validator->validated();
        $data['date_prise_service'] = \Carbon\Carbon::createFromFormat('d/m/Y', $data['date_prise_service'])->format('Y-m-d');
        $data['date_naissance'] = \Carbon\Carbon::createFromFormat('d/m/Y', $data['date_naissance'])->format('Y-m-d');
        $enseignant->update($data);
        $enseignant->assignRole('ROLE_ENSEIGNANT');
        /* notyf()->addSuccess('Enseignant modifiée avec success.'); */
        return redirect()
            ->route('enseignants.index')->with('success', 'Enseignant modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        User $enseignant
    ): RedirectResponse {
        // $this->authorize('delete', $enseignant);

        // Supprimer tous les enregistrements "exercer" liés à cet enseignant
        Exercer::where('user_id', $enseignant->id)->delete();
        $enseignant->delete();

        /* notyf()->addSuccess('Enseignant supprimé avec success.'); */
        return redirect()
            ->route('enseignants.index')->with('success', 'Enseignant supprimé avec succès.');
    }

    public function deleteMultiple(Request $request)
    {
        try {
            // Récupérer les IDs depuis le JSON
            $idsJson = $request->input('ids');
            $ids = json_decode($idsJson, true);

            if (empty($ids)) {
                return redirect()
                    ->route('enseignants.index')
                    ->with('error', 'Aucun enseignant sélectionné.');
            }

            // Supprimer les enseignants sélectionnés
            $deletedCount = User::whereIn('id', $ids)->delete();

            return redirect()
                ->route('enseignants.index')
                ->with('success', $deletedCount . ' enseignant(s) supprimé(s) avec succès.');

        } catch (\Exception $e) {
            return redirect()
                ->route('enseignants.index')
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function searchByNpi()
    {
        return view('app.enseignants.recherche-enseignant.search');
    }

    public function findByNpi(Request $request)
    {
        $enseignant = User::whereNpi($request->npi)->get()->first();
        if ($enseignant) {
            return redirect()->route('enseignants.edit', encryptid($enseignant->id));
        } else {
            //Passer l'ID du département s'il existe
            $departementId = $request->departement_id ? $request->departement_id : null;
            if ($departementId) {
                return redirect()->route('enseignants.create', ['npi' => $request->npi, 'departement_id' => $departementId]);
            }
            return redirect()->route('enseignants.create', $request->npi);
        }
    }
}
