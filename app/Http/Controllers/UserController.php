<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Exercer;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Mail;
use App\Mail\CodeVerificationEtudiant;

class UserController extends Controller
{
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
        ],);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors()));
        }
        $session = $request->session();
        $code = $request->code;

        if ($session->get('reclam_code') === true || $code == $session->get('reclam_code_attendu')) {
            if ($session->get('reclam_code') !== true) {
                $session->put('reclam_code', true);
            }
            // Récupérer l'utilisateur depuis la session (adapter selon ton code)
    $userData = $session->get('student');

    // Exemple : si $userData contient juste les données, il faut retrouver le modèle Etudiant
    // Suppose que tu as un champ 'id' dans $userData
    $user = \App\Models\Etudiant::find($userData['id']);

    // Créer un token
    $token = $user->createToken('auth_token');
            return response()->json([
                'success' => true,
                'message' => "Succ\u00e8s de l'authentification",
                'data' => $session->get('student'),
                'token' => $token->plainTextToken
            ]);
        } else {
            return response()->json([
                'error' => 'Code de v\u00e9rification erron\u00e9. Veuillez r\u00e9essayer.'
            ], 422);
        }
    }

    public function sendCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matricule' => 'required|string',
        ],);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors()));
        }

        $etudiant = Etudiant::where('matricule', $request->matricule)->first();

        if ($etudiant && $etudiant->email) {
            $code_attendu = rand(100000, 999999);
            Mail::to($etudiant->email)
                ->send(new CodeVerificationEtudiant($etudiant, $code_attendu));

            session([
                'reclam_code' => false,
                'reclam_code_attendu' => $code_attendu,
                'reclam_matricule' => $request->matricule,
                'student' => $etudiant,
            ]);

            return response()->json([
                'success' => true,
                'email' => $etudiant->email,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => 'Matricule ou email non trouvé.'
            ], 422);
        }
    }
    public function getAuthenticatedUser(Request $request)
    {
        try {
            $user = Auth::user();
            return response()->json([
                'suscess' => true,
                'data' => $user,
                'message' => 'Utilisateur récup\u00e9r\u00e9 avec succ\u00e8s'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la r\u00e9cupération des données' : $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        // try {
        //vérification email et mot de passe
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'L\'adresse e-mail est requise.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors()));
        }

        // $credentials = $request->only('email', 'password');
        // $remember = $request->has('remember');
        $user = Etudiant::where('email', $request->email)->first();

        if ($user || Hash::check($request->password, $user->password))
        // (Auth::guard('api')->attempt($credentials)) 
        {
            // Création d'un Bearer Token à prendre en compte dans les requêtes vers les routes protégées
            $token = $user->createToken('auth_token');

            return response()->json([
                'success' => true,
                'message' => "Connect\u00e9 avec succ\u00e8s !",
                'user' => $user,
                'token' => $token->plainTextToken,
            ]);
        }
        return response()->json([
            'success' => false,
            'error' => 'Identifiants incorrectes',
            'message' => "Echec de la connexion",
        ]);
        // } catch (Exception $e) {
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'Erreur générale',
        //         'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la connexion' : $e->getMessage()
        //     ], 500);
        // }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();

            //suppression du token 
            $request->user()->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'D\u00e9connect\u00e9 avec succ\u00e8s !',
                'user' =>  Auth::user()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => env('APP_ENV') == 'production' ? 'Erreur lors de la d\u00e9connexion' : $e->getMessage()
            ], 500);
        }
    }
    /**
     * Display a listing of users.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $users = User::with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])->get();

            return response()->json([
                'success' => true,
                'data' => $users,
                'message' => 'Liste des utilisateurs récupérée avec succès.'
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'telephone' => 'nullable|string',
                'sexe' => 'nullable|in:M,F',
                'email' => 'required|email|unique:users,email',
                'ufr_id' => 'nullable|exists:ufrs,id',
                'departement_id' => 'nullable|exists:departements,id',
                'classe_id' => 'nullable|exists:classes,id',
                'annee_id' => 'nullable|exists:annees,id',
                'password' => 'required|min:8',
                'avatar' => 'nullable|string',
                'slug' => 'nullable|string|unique:users,slug',
                'npi' => 'nullable|string|unique:users,npi',
                'civilite' => 'nullable|string',
                'adresse' => 'nullable|string',
                'compte' => 'nullable|string',
                'ifu' => 'nullable|string|unique:users,ifu',
                'nationalite' => 'nullable|string',
                'profession' => 'nullable|string',
                'date_naissance' => 'nullable|date',
                'lieu_naissance' => 'nullable|string',
                'status_id' => 'nullable|exists:statuses,id',
                'structure_origine' => 'nullable|string',
                'corps_cames' => 'nullable|string',
                'annee_inscription_cames' => 'nullable|string',
                'premiere_annee_collaboration' => 'nullable|string',
                'corps_fonction_publique' => 'nullable|string',
                'grade' => 'nullable|string',
                'indice' => 'nullable|string',
                'nb_enfants' => 'nullable|integer',
                'poste_administratif' => 'nullable|string',
                'date_prise_service' => 'nullable|date',
                'diplome_recrutement' => 'nullable|string',
                'specialite_diplome_recrutement' => 'nullable|string',
                'diplome_actuel' => 'nullable|string',
                'specialite_diplome_actuel' => 'nullable|string',
                'limite_etudiants' => 'nullable|integer',
                'grade_id' => 'nullable|exists:grades,id',
                'banque_id' => 'nullable|exists:banques,id',
                'matricule' => 'nullable|string|unique:users,matricule',
                'created_by' => 'required|exists:users,id',
                'updated_by' => 'nullable|exists:users,id',
                'deleted_by' => 'nullable|exists:users,id',
                'roles' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) {
                        foreach ($value as $roleName) {
                            if (!Role::where('name', $roleName)->exists()) {
                                $fail("Le rôle '$roleName' n'existe pas.");
                            }
                        }
                    }
                ]
            ]);

            $validated['password'] = Hash::make($validated['password']);

            $user = User::create($validated);

            // Assigner les rôles
            if (!empty($validated['roles'])) {
                $user->assignRole($validated['roles']);
            }

            if (!empty($validated['roles']) && in_array('Enseignant', $validated['roles'])) {
                // On vérifie que l'ufr_id est bien fourni
                \App\Models\Exercer::create([
                    'user_id' => $user->id,
                    'ufr_id' => 1,
                    'annee_id' => getAnnee()->id,
                    'created_by' => $validated['created_by'],
                    'updated_by' => $validated['updated_by'] ?? null,
                ]);
            }

            // Charger toutes les relations
            $user->load(['departement', 'classe', 'banque', 'grade_relation', 'status', 'ufr', 'annee']);

            $roles = $user->getRoleNames();

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'Utilisateur créé avec succès.'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $user = User::with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])
                ->findOrFail($id);

            $roles = $user->getRoleNames();

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'Utilisateur trouvé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Utilisateur non trouvé',
                'message' => 'L\'utilisateur avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        try {
            $user = User::with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])
                ->findOrFail($id);
            $roles = $user->getRoleNames();
            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'Utilisateur trouvé pour édition.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Utilisateur non trouvé',
                'message' => 'L\'utilisateur avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'nom' => 'sometimes|required|string|max:255',
                'prenom' => 'sometimes|required|string|max:255',
                'telephone' => 'nullable|string',
                'sexe' => 'nullable|in:M,F',
                'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($id)],
                'ufr_id' => 'nullable|exists:ufrs,id',
                'departement_id' => 'nullable|exists:departements,id',
                'classe_id' => 'nullable|exists:classes,id',
                'annee_id' => 'nullable|exists:annees,id',
                'avatar' => 'nullable|string',
                'slug' => ['required', 'string', Rule::unique('users')->ignore($id)],
                'npi' => ['nullable', 'string', Rule::unique('users')->ignore($id)],
                'civilite' => 'nullable|string',
                'adresse' => 'nullable|string',
                'compte' => 'nullable|string',
                'ifu' => ['nullable', 'string', Rule::unique('users')->ignore($id)],
                'nationalite' => 'nullable|string',
                'profession' => 'nullable|string',
                'date_naissance' => 'nullable|date',
                'lieu_naissance' => 'nullable|string',
                'status_id' => 'nullable|exists:statuses,id',
                'structure_origine' => 'nullable|string',
                'corps_cames' => 'nullable|string',
                'annee_inscription_cames' => 'nullable|string',
                'premiere_annee_collaboration' => 'nullable|string',
                'corps_fonction_publique' => 'nullable|string',
                'grade' => 'nullable|string',
                'indice' => 'nullable|string',
                'nb_enfants' => 'nullable|integer',
                'poste_administratif' => 'nullable|string',
                'date_prise_service' => 'nullable|date',
                'diplome_recrutement' => 'nullable|string',
                'specialite_diplome_recrutement' => 'nullable|string',
                'diplome_actuel' => 'nullable|string',
                'specialite_diplome_actuel' => 'nullable|string',
                'limite_etudiants' => 'nullable|integer',
                'grade_id' => 'nullable|exists:grades,id',
                'banque_id' => 'nullable|exists:banques,id',
                'matricule' => ['nullable', 'string', Rule::unique('users')->ignore($id)],
                'updated_by' => 'required|exists:users,id',
                'roles' => [
                    'sometimes',
                    'required',
                    'array',
                    function ($attribute, $value, $fail) {
                        foreach ($value as $roleName) {
                            if (!Role::where('name', $roleName)->exists()) {
                                $fail("Le rôle '$roleName' n'existe pas.");
                            }
                        }
                    }
                ]
            ]);

            if ($request->has('password') && !empty($request->password)) {
                $validated['password'] = Hash::make($request->password);
            }

            $user->update($validated);

            // Mettre à jour les rôles si fournis
            if (!empty($validated['roles'])) {
                $user->syncRoles($validated['roles']);
            }

            // Charger toutes les relations
            $user->load(['departement', 'classe', 'banque', 'grade', 'status', 'ufr', 'annee']);
            $roles = $user->getRoleNames();
            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'Utilisateur mis à jour avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Utilisateur non trouvé',
                'message' => 'L\'utilisateur avec cet ID n\'existe pas.'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Utilisateur supprimé avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Utilisateur non trouvé',
                'message' => 'L\'utilisateur avec cet ID n\'existe pas.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsersByRole($role)
    {
        try {
            $users = User::role($role)
                ->with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])
                ->get();

            if ($users->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Aucun utilisateur trouvé avec le rôle ' . $role
                ], 200);
            }

            // Ajout des rôles pour chaque utilisateur
            $usersWithRoles = $users->map(function ($user) {
                $userData = $user->toArray();
                $userData['roles'] = $user->getRoleNames();
                return $userData;
            });

            return response()->json([
                'success' => true,
                'data' => $usersWithRoles,
                'message' => 'Liste des utilisateurs avec le rôle ' . $role . ' récupérée avec succès.'
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsersByDepartement($departement_id)
    {
        try {
            $users = User::where('departement_id', $departement_id)
                ->with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])
                ->get();

            if ($users->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Aucun utilisateur trouvé dans ce département ' . $departement_id
                ], 200);
            }

            // Ajout des rôles pour chaque utilisateur
            $usersWithRoles = $users->map(function ($user) {
                $userData = $user->toArray();
                $userData['roles'] = $user->getRoleNames();
                return $userData;
            });

            return response()->json([
                'success' => true,
                'data' => $usersWithRoles,
                'message' => 'Liste des utilisateurs du département récupérée avec succès.'
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsersByClasse($classe_id)
    {
        try {
            $users = User::where('classe_id', $classe_id)
                ->with(['departement', 'classe', 'banque', 'grade_relation', 'status', 'annee'])
                ->get();

            if ($users->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Aucun utilisateur trouvé dans cette classe.'
                ], 200);
            }


            $classe = Classe::findOrFail($classe_id);

            // Ajout des rôles pour chaque utilisateur
            $usersWithRoles = $users->map(function ($user) {
                $userData = $user->toArray();
                $userData['roles'] = $user->getRoleNames();
                return $userData;
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'classe' => $classe->nom,
                    'users' => $usersWithRoles,
                    'total' => $users->count()
                ],
                'message' => 'Liste des utilisateurs de la classe récupérée avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Classe non trouvée',
                'message' => 'La classe avec cet ID n\'existe pas.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function changePassword(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'current_password' => [
                    'required',
                    function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('Le mot de passe actuel est incorrect.');
                        }
                    }
                ],
                'new_password' => 'required|string|min:8|different:current_password',
                'new_password_confirmation' => 'required|same:new_password'
            ]);

            $user->password = Hash::make($validated['new_password']);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe modifié avec succès.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Utilisateur non trouvé',
                'message' => 'L\'utilisateur avec cet ID n\'existe pas.'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
