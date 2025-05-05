<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Banque;
use App\Models\Classe;
use App\Models\Departement;
use App\Models\Grade;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Affiche tous les utilisateurs groupés par rôle.
     */
    public function index()
    {
        // Récupérer tous les rôles disponibles
        $roles = Role::with('users')->get();
        $titlepage = 'Gestion des utilisateurs';
        $title = 'Utilisateurs';

        return view('app.users.index', compact('roles', 'titlepage', 'title'));
    }

     /**
     * Formulaire de création.
     */
    public function create()
    {
        $roles = Role::all();
        $class = Classe::all();
        $statuses = Status::all();
        $grades = Grade::all();
        $departements = Departement::all();
        $banques = Banque::all();
        $titlepage = "Créer un utilisateur";
        $title = "Utilisateurs";

        return view('app.users.create', compact('banques','departements','grades','class','statuses','roles','titlepage', 'title'));
    }

    public function store(Request $request)
    {
        // Récupérer les IDs des rôles "Étudiant" et "Responsable"
        $etudiantRole = Role::where('name', 'like', '%Étudiant%')->first();
        $responsableRole = Role::where('name', 'like', '%Responsable%')->first();
        $etudiantRoleId = $etudiantRole ? $etudiantRole->id : null;
        $responsableRoleId = $responsableRole ? $responsableRole->id : null;

        // Définir les règles de base
        $rules = [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'sexe' => 'required|in:masculin,féminin',
            'password' => 'required|confirmed|min:8',
            'roles' => [
                'required',
                'array',
                // Validation personnalisée pour la restriction "Étudiant"
                function ($attribute, $value, $fail) use ($etudiantRoleId, $responsableRoleId) {
                    if (in_array($etudiantRoleId, $value)) {
                        $invalidRoles = array_filter($value, function ($roleId) use ($etudiantRoleId, $responsableRoleId) {
                            return $roleId != $etudiantRoleId && (!is_null($responsableRoleId) && $roleId != $responsableRoleId);
                        });
                        if (!empty($invalidRoles)) {
                            $fail("Un étudiant ne peut avoir d'autres rôles que Responsable.");
                        }
                    }
                },
            ],
            'roles.*' => 'exists:roles,id',
        ];

        // Ajouter des règles conditionnelles en fonction des rôles
        $selectedRoleIds = $request->input('roles', []);
        $selectedRoleNames = Role::whereIn('id', $selectedRoleIds)->pluck('name')->map(function ($name) {
            return strtolower($name);
        })->toArray();

        if (in_array('étudiant', $selectedRoleNames) || in_array('etudiant', $selectedRoleNames)) {
            $rules = array_merge($rules, [
                'matricule' => 'required|string|max:255',
                'classe' => 'required|exists:classes,id',
                'est_responsable' => 'required|boolean',
            ]);
        }

        if ( in_array('chef de departement', $selectedRoleNames) || in_array('chef de département', $selectedRoleNames)) {
            $rules['departement'] = 'required|exists:departements,id';
        }

        if (in_array('enseignant', $selectedRoleNames) || in_array('maitre mémoire', $selectedRoleNames) || in_array('maitre memoire', $selectedRoleNames)) {
            $rules = array_merge($rules, [
                'npi' => 'required|string|max:255',
                'ifu' => 'required|string|max:255',
                'profession' => 'required|string|max:255',
                'civilite' => 'required|string|max:255',
                'nationalite' => 'required|string|max:255',
                'nb_enfants' => 'nullable|integer|min:0',
                'date_naissance' => 'required|date',
                'lieu_naissance' => 'required|string|max:255',
                'adresse' => 'required|string|max:255',
                'poste_administratif' => 'required|string|max:255',
                'date_prise_service' => 'required|date',
                'structure_origine' => 'required|string|max:255',
                'corps_fonction_publique' => 'required|string|max:255',
                'statut' => 'required|exists:statuses,id',
                'grade' => 'required|exists:grades,id',
                'banque' => 'required|exists:banques,id',
                'compte' => 'required|string|max:255',
                'annee_inscription_cames' => 'required|integer|min:1900|max:2100',
                'corps_cames' => 'required|string|max:255',
                'diplome_recrutement' => 'required|string|max:255',
                'specialite_diplome_recrutement' => 'required|string|max:255',
                'diplome_actuel' => 'required|string|max:255',
                'specialite_diplome_actuel' => 'required|string|max:255',
                'premiere_annee_collaboration' => 'required|integer|min:1900|max:2100',
                'indice' => 'required|string|max:255',
                'limite_etudiants' => 'required|integer|min:0',
                'est_maitre_memoire' => 'required|boolean',
                'est_chef_departement' => 'required|boolean',
            ]);
        }

        // Valider les données
        $validated = $request->validate($rules);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'sexe' => $validated['sexe'],
            'password' => Hash::make($validated['password']),
        ]);

        // Synchroniser les rôles
        $user->syncRoles($validated['roles']);

        // Sauvegarder les champs conditionnels
        if (in_array('étudiant', $selectedRoleNames) || in_array('etudiant', $selectedRoleNames)) {
            $user->matricule = $validated['matricule'];
            $user->classe_id = $validated['classe'];
            $user->est_responsable = $validated['est_responsable'];
        }


        if (in_array('enseignant', $selectedRoleNames) || in_array('maitre mémoire', $selectedRoleNames) || in_array('maitre memoire', $selectedRoleNames)) {
            $user->npi = $validated['npi'];
            $user->ifu = $validated['ifu'];
            $user->profession = $validated['profession'];
            $user->civilite = $validated['civilite'];
            $user->nationalite = $validated['nationalite'];
            $user->nb_enfants = $validated['nb_enfants'];
            $user->date_naissance = $validated['date_naissance'];
            $user->lieu_naissance = $validated['lieu_naissance'];
            $user->adresse = $validated['adresse'];
            $user->poste_administratif = $validated['poste_administratif'];
            $user->date_prise_service = $validated['date_prise_service'];
            $user->structure_origine = $validated['structure_origine'];
            $user->corps_fonction_publique = $validated['corps_fonction_publique'];
            $user->status_id = $validated['statut'];
            $user->grade_id = $validated['grade'];
            $user->banque_id = $validated['banque'];
            $user->compte = $validated['compte'];
            $user->annee_inscription_cames = $validated['annee_inscription_cames'];
            $user->corps_cames = $validated['corps_cames'];
            $user->diplome_recrutement = $validated['diplome_recrutement'];
            $user->specialite_diplome_recrutement = $validated['specialite_diplome_recrutement'];
            $user->diplome_actuel = $validated['diplome_actuel'];
            $user->specialite_diplome_actuel = $validated['specialite_diplome_actuel'];
            $user->premiere_annee_collaboration = $validated['premiere_annee_collaboration'];
            $user->indice = $validated['indice'];
            $user->limite_etudiants = $validated['limite_etudiants'];
            $user->est_maitre_memoire = $validated['est_maitre_memoire'];
            $user->est_chef_departement = $validated['est_chef_departement'];
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user) {
        $roles = Role::all();
        $class = Classe::all();
        $statuses = Status::all();
        $grades = Grade::all();
        $departements = Departement::all();
        $banques = Banque::all();
        $titlepage = "Créer un utilisateur";
        $title = "Utilisateurs";
        //$userRoles = $user->getRoleNames(); //roles()->pluck('id')->toArray();
        $userRoles = $user->roles->pluck('id')->toArray();
        
        return view('app.users.edit', compact('user','banques','departements','grades','class','statuses','roles','titlepage', 'title', 'userRoles'));
    
    }

    public function update(Request $request, User $user)
    {
        // Récupérer les IDs des rôles "Étudiant" et "Responsable"
        $etudiantRole = Role::where('name', 'like', '%Étudiant%')->first();
        $responsableRole = Role::where('name', 'like', '%Responsable%')->first();
        $etudiantRoleId = $etudiantRole ? $etudiantRole->id : null;
        $responsableRoleId = $responsableRole ? $responsableRole->id : null;

        // Définir les règles de base
        $rules = [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'telephone' => 'required|string|max:20',
            'sexe' => 'required|in:masculin,féminin',
            'password' => 'nullable|confirmed|min:8',
            'roles' => [
                'required',
                'array',
                // Validation personnalisée pour la restriction "Étudiant"
                function ($attribute, $value, $fail) use ($etudiantRoleId, $responsableRoleId) {
                    if (in_array($etudiantRoleId, $value)) {
                        $invalidRoles = array_filter($value, function ($roleId) use ($etudiantRoleId, $responsableRoleId) {
                            return $roleId != $etudiantRoleId && (!is_null($responsableRoleId) && $roleId != $responsableRoleId);
                        });
                        if (!empty($invalidRoles)) {
                            $fail("Un étudiant ne peut avoir d'autres rôles que Responsable.");
                        }
                    }
                },
            ],
            'roles.*' => 'exists:roles,id',
        ];

        // Ajouter des règles conditionnelles en fonction des rôles
        $selectedRoleIds = $request->input('roles', []);
        $selectedRoleNames = Role::whereIn('id', $selectedRoleIds)->pluck('name')->map(function ($name) {
            return strtolower($name);
        })->toArray();

        if (in_array('étudiant', $selectedRoleNames) || in_array('etudiant', $selectedRoleNames)) {
            $rules = array_merge($rules, [
                'matricule' => 'required|string|max:255',
                'classe' => 'required|exists:classes,id',
                'est_responsable' => 'required|boolean',
            ]);
        }

        if (in_array('chef de departement', $selectedRoleNames) || in_array('chef de département', $selectedRoleNames)) {
            $rules['departement'] = 'required|exists:departements,id';
        }

        if (in_array('enseignant', $selectedRoleNames) || in_array('maitre mémoire', $selectedRoleNames) || in_array('maitre memoire', $selectedRoleNames)) {
            $rules = array_merge($rules, [
                'npi' => 'required|string|max:255',
                'ifu' => 'required|string|max:255',
                'profession' => 'required|string|max:255',
                'civilite' => 'required|string|max:255',
                'nationalite' => 'required|string|max:255',
                'nb_enfants' => 'nullable|integer|min:0',
                'date_naissance' => 'required|date',
                'lieu_naissance' => 'required|string|max:255',
                'adresse' => 'required|string|max:255',
                'poste_administratif' => 'required|string|max:255',
                'date_prise_service' => 'required|date',
                'structure_origine' => 'required|string|max:255',
                'corps_fonction_publique' => 'required|string|max:255',
                'statut' => 'required|exists:statuses,id',
                'grade' => 'required|exists:grades,id',
                'banque' => 'required|exists:banques,id',
                'compte' => 'required|string|max:255',
                'annee_inscription_cames' => 'required|integer|min:1900|max:2100',
                'corps_cames' => 'required|string|max:255',
                'diplome_recrutement' => 'required|string|max:255',
                'specialite_diplome_recrutement' => 'required|string|max:255',
                'diplome_actuel' => 'required|string|max:255',
                'specialite_diplome_actuel' => 'required|string|max:255',
                'premiere_annee_collaboration' => 'required|integer|min:1900|max:2100',
                'indice' => 'required|string|max:255',
                'limite_etudiants' => 'required|integer|min:0',
                'est_maitre_memoire' => 'required|boolean',
                'est_chef_departement' => 'required|boolean',
            ]);
        }

        // Valider les données
        $validated = $request->validate($rules);

        // Mettre à jour l'utilisateur
        $user->update([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'sexe' => $validated['sexe'],
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        // Synchroniser les rôles
        $user->syncRoles($validated['roles']);

        // Sauvegarder les champs conditionnels
        if (in_array('étudiant', $selectedRoleNames) || in_array('etudiant', $selectedRoleNames)) {
            $user->matricule = $validated['matricule'];
            $user->classe_id = $validated['classe'];
            $user->est_responsable = $validated['est_responsable'];
        } else {
            $user->matricule = null;
            $user->classe_id = null;
            $user->est_responsable = false;
        }

        if (in_array('chef de departement', $selectedRoleNames) || in_array('chef de département', $selectedRoleNames)) {
            $user->departement_id = $validated['departement'];
        } else {
            $user->departement_id = null;
        }

        if (in_array('enseignant', $selectedRoleNames) || in_array('maitre mémoire', $selectedRoleNames) || in_array('maitre memoire', $selectedRoleNames)) {
            $user->npi = $validated['npi'];
            $user->ifu = $validated['ifu'];
            $user->profession = $validated['profession'];
            $user->civilite = $validated['civilite'];
            $user->nationalite = $validated['nationalite'];
            $user->nb_enfants = $validated['nb_enfants'];
            $user->date_naissance = $validated['date_naissance'];
            $user->lieu_naissance = $validated['lieu_naissance'];
            $user->adresse = $validated['adresse'];
            $user->poste_administratif = $validated['poste_administratif'];
            $user->date_prise_service = $validated['date_prise_service'];
            $user->structure_origine = $validated['structure_origine'];
            $user->corps_fonction_publique = $validated['corps_fonction_publique'];
            $user->status_id = $validated['statut'];
            $user->grade_id = $validated['grade'];
            $user->banque_id = $validated['banque'];
            $user->compte = $validated['compte'];
            $user->annee_inscription_cames = $validated['annee_inscription_cames'];
            $user->corps_cames = $validated['corps_cames'];
            $user->diplome_recrutement = $validated['diplome_recrutement'];
            $user->specialite_diplome_recrutement = $validated['specialite_diplome_recrutement'];
            $user->diplome_actuel = $validated['diplome_actuel'];
            $user->specialite_diplome_actuel = $validated['specialite_diplome_actuel'];
            $user->premiere_annee_collaboration = $validated['premiere_annee_collaboration'];
            $user->indice = $validated['indice'];
            $user->limite_etudiants = $validated['limite_etudiants'];
            $user->est_maitre_memoire = $validated['est_maitre_memoire'];
            $user->est_chef_departement = $validated['est_chef_departement'];
        } else {
            $user->npi = null;
            $user->ifu = null;
            $user->profession = null;
            $user->civilite = null;
            $user->nationalite = null;
            $user->nb_enfants = null;
            $user->date_naissance = null;
            $user->lieu_naissance = null;
            $user->adresse = null;
            $user->poste_administratif = null;
            $user->date_prise_service = null;
            $user->structure_origine = null;
            $user->corps_fonction_publique = null;
            $user->status_id = null;
            $user->grade_id = null;
            $user->banque_id = null;
            $user->compte = null;
            $user->annee_inscription_cames = null;
            $user->corps_cames = null;
            $user->diplome_recrutement = null;
            $user->specialite_diplome_recrutement = null;
            $user->diplome_actuel = null;
            $user->specialite_diplome_actuel = null;
            $user->premiere_annee_collaboration = null;
            $user->indice = null;
            $user->limite_etudiants = null;
            $user->est_maitre_memoire = false;
            $user->est_chef_departement = false;
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }
}
