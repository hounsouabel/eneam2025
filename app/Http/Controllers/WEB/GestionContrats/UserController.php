<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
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
        if (auth()->user()->hasRole('Manager')) {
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
        $roles = Role::all();
        return view('app.users_.create', compact('universites', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        // Hasher le mot de passe
        $validated['password'] = Hash::make($validated['password']);

        // Gérer l'upload d'avatar
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        // Créer l'utilisateur
        $user = User::create($validated);

        // Assigner le rôle
        $role = \App\Models\Role::find($request->role_id);
        $user->assignRole($role->name);

        // Si le rôle est "Enseignant", créer un enregistrement dans la table Exercer
        if ($role->name === 'Enseignant') {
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
    public function show(User $users_)
    {
        $user = $users_;
        $universites = Universite::all();
        $roles = Role::all();
        return view('app.users_.show', compact('user', 'universites', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $users_)
    {
        $user = $users_;
        $universites = Universite::all();
        $roles = Role::all();
        return view('app.users_.edit', compact('user', 'universites', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $users_)
    {
        $user = $users_;
        $validated = $request->validated();

        // Récupérer l'ancien rôle avant modification
        $oldRole = $user->roles->first();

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

        $user->update($validated);

        // Gestion des rôles
        $newRole = \App\Models\Role::find($request->role_id);
        $user->syncRoles([$newRole->name]);

        // Gestion de la table Exercer selon les changements de rôle
        if ($oldRole && $oldRole->name === 'Enseignant' && $newRole->name !== 'Enseignant') {
            // L'utilisateur était enseignant et ne l'est plus → supprimer de Exercer
            \App\Models\Exercer::where('user_id', $user->id)->delete();
        } elseif ((!$oldRole || $oldRole->name !== 'Enseignant') && $newRole->name === 'Enseignant') {
            // L'utilisateur n'était pas enseignant et le devient → ajouter dans Exercer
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
