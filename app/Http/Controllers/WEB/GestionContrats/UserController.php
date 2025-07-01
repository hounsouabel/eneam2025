<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Departement;
use App\Models\Role;
use App\Models\Universite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::get();
        if (auth()->user()->hasRole('ROLE_MANAGER')) {
            $users = User::whereUfrId(auth()->user()->ufr_id)->get();
        }
        return view('app.users_.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $universites = Universite::all();
        $departements = Departement::all();
        $roles = Role::all();
        return view('app.users_.create', compact('universites', 'roles', 'departements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        // Hasher le mot de passe
        $validated['ufr_id'] = 1;
        $validated['password'] = Hash::make($validated['password']);

        // Gérer l'upload d'avatar
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        // Créer l'utilisateur
        $user = User::create($validated);

        // Gestion des rôles multiples
        $roleIds = $request->role_id; // Tableau des IDs de rôles
        $roles = \App\Models\Role::whereIn('id', $roleIds)->get();
        $roleNames = $roles->pluck('name')->toArray();

        // Assigner tous les rôles sélectionnés
        $user->assignRole($roleNames);


        // Si l'utilisateur a le rôle "ROLE_ENSEIGNANT", créer un enregistrement dans la table Exercer
        if (in_array('ROLE_ENSEIGNANT', $roleNames)) {
            \App\Models\Exercer::create([
                'user_id' => $user->id,
                'ufr_id' => $user->ufr_id,
                'annee_id' => getAnnee()->id,
                'created_by' => Auth::id(),
                'updated_by' => null,
            ]);
        }

        return redirect()
            ->route('users_.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $users_)
    {
        $users_ = decryptid($users_);
        $users_ = User::findOrFail($users_);
        $user = $users_;
        $universites = Universite::all();
        $departements = Departement::all();
        $roles = Role::all();
        return view('app.users_.show', compact('user', 'universites', 'roles', 'departements'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $users_)
    {
        $users_ = decryptid($users_);
        $users_ = User::findOrFail($users_);
        $user = $users_;
        $universites = Universite::all();
        $departements = Departement::all();
        $roles = Role::all();
        return view('app.users_.edit', compact('user', 'universites', 'roles', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $users_)
    {
        $user = $users_;
        $validated = $request->validated();

        // Récupérer les anciens rôles avant modification
        $oldRoles = $user->roles->pluck('name')->toArray();

        // Gérer l'upload d'avatar
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancien avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Sauvegarder le nouvel avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }
        $validated['ufr_id'] = 1;

        $user->update($validated);

        // Gestion des rôles multiples
        $newRoleIds = $request->role_id;
        $newRoles = \App\Models\Role::whereIn('id', $newRoleIds)->get();
        $newRoleNames = $newRoles->pluck('name')->toArray();
        // Synchroniser les rôles
        $user->syncRoles($newRoleNames);
        // Gestion de la table Exercer
        $wasTeacher = in_array('ROLE_ENSEIGNANT', $oldRoles);
        $isTeacher = in_array('ROLE_ENSEIGNANT', $newRoleNames);

        // Gestion de la table Exercer selon les changements de rôle
        if ($wasTeacher && !$isTeacher) {
            // N'est plus enseignant → supprimer de Exercer
            \App\Models\Exercer::where('user_id', $user->id)->delete();
        } elseif (!$wasTeacher && $isTeacher) {
            // Devient enseignant → ajouter dans Exercer
            \App\Models\Exercer::firstOrCreate([
                'user_id' => $user->id,
                'ufr_id' => $user->ufr_id,
                'annee_id' => getAnnee()->id,
            ], [
                'created_by' => Auth::id(),
                'updated_by' => null,
            ]);
        }

        return redirect()
            ->route('users_.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $users_)
    {
        $user = $users_;
        // Supprimer l'avatar s'il existe
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->delete();
        /* notyf()->addSuccess('Utilisateur supprimé avec succès.'); */
        return redirect()
            ->route('users_.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function deleteMultiple(Request $request)
    {
        $ids = json_decode($request->ids);

        // Récupérer les utilisateurs avec leurs avatars avant suppression
        $users = User::whereIn('id', $ids)->get();

        // Supprimer tous les avatars
        foreach ($users as $user) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
        }

        // Supprimer les utilisateurs
        $deletedCount = User::whereIn('id', $ids)->delete();

        // Message avec le nombre d'utilisateurs supprimés
        $message = $deletedCount === 1
            ? "$deletedCount utilisateur supprimé avec succès."
            : "$deletedCount utilisateurs supprimés avec succès.";

        return redirect()->route('users_.index')->with('success', $message);
    }
}
