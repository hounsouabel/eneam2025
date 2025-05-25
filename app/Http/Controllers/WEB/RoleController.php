<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Affiche une liste des roles.
     */
    public function index()
    {
        $roles = Role::all(); 
        $titlepage = "Gestion des roles";
        $title = "roles";

        return view('app.roles.index', compact('roles', 'titlepage', 'title'));
    }

    /**
     * Affiche le formulaire de création d'un role.
     */
    public function create()
    {
        $titlepage = "Création d'un rôle";
        $title = "Créer un rôle";

        return view('app.roles.create', compact('titlepage', 'title'));
    }

    /**
     * Enregistre un nouveau rôle.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
                'name' => ['required','string','max:255','unique:roles,name,'],
                //'created_by' => auth()->id(), // Si authentification disponible
            ]);

            $salle = Role::create([
                'name' => $validated['nom'],
            ]);
        return redirect()->route('roles.index')->with('success', 'Rôle créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'une salle.
     */
    public function edit(Role $role)
    {
        $titlepage = "Modification du rôle";
        $title = "Modifier le rôle";

        return view('app.roles.edit', compact('role', 'titlepage', 'title'));
    }

    /**
     * Met à jour un role existant.
     */
    public function update(Request $request, Role $role)
    {
        $validated =$request->validate([
            'name' => ['required','string','max:255','unique:roles,name,'],
        ]);

        $role->name = $validated['name'];
        $role->save();

        return redirect()->route('roles.index')->with('success', 'Rôle modifié avec succès.');
    }

    /**
     * Supprime un rôle (soft delete).
     */
    public function destroy(Role $role)
    {
        //$role->deleted_by = auth()->id();
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Rôle supprimé.');
    }

    /**
     * Fiche de détails d'un role.
     */
    public function show(Role $role)
{
    // Charger les permissions associées si nécessaire
    $role->with('permissions');
    dd($role);
    
    return view('app.roles.show', [
        'role' => $role,
        'titlepage' => 'Détails du rôle',
        'title' => 'Détails'
    ]);
}

}
