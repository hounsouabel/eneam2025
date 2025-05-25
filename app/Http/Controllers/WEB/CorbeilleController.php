<?php

// namespace App\Http\Controllers\WEB;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Str;

// class CorbeilleController extends Controller
// {
//     /**
//      * Liste des éléments supprimés d'une table.
//      */
//     public function index(string $model)
//     {
//         $modelClass = $this->resolveModel($model);

//         $items = $modelClass::onlyTrashed()->get();
//         $titlepage = "Corbeille - " . class_basename($modelClass);
//         $title = "Corbeille";

//         return view('app.corbeille.index', compact('items', 'titlepage', 'title', 'model'));
//     }

//     /**
//      * Restaurer un élément supprimé.
//      */
//     public function restore(string $model, string $id)
//     {
//         $modelClass = $this->resolveModel($model);

//         $item = $modelClass::withTrashed()->findOrFail($id);

//         if ($item->trashed()) {
//             $item->restore();
//             return redirect()->route('corbeille.index', $model)->with('success', class_basename($modelClass) . ' restauré avec succès.');
//         }

//         return redirect()->route('corbeille.index', $model)->with('info', 'Élément non trouvé ou pas supprimé.');
//     }

//     /**
//      * Supprimer définitivement un élément.
//      */
//     public function forceDestroy(string $model, string $id)
//     {
//         $modelClass = $this->resolveModel($model);

//         $item = $modelClass::withTrashed()->findOrFail($id);

//         $item->forceDelete();

//         return redirect()->route('corbeille.index', $model)->with('success', class_basename($modelClass) . ' supprimé définitivement.');
//     }

//     /**
//      * Résout le modèle en fonction du nom donné.
//      */
//     private function resolveModel(string $model)
//     {
//         $models = [
//             'departements' => \App\Models\Departement::class,
//             'ufrs' => \App\Models\Ufr::class,
//             'salles' => \App\Models\Salle::class,
//             // Ajoutez ici d'autres modèles si besoin
//         ];

//         if (!array_key_exists($model, $models)) {
//             abort(404, "Modèle non supporté.");
//         }

//         return $models[$model];
//     }
// }

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class CorbeilleController extends Controller
{
    // Méthode pour afficher les éléments dans la corbeille (soft deletes)
    public function index($modelName)
    {
        // Dynamically resolve the model class
        $model = "App\Models\\" . ucfirst($modelName);

        // Vérifiez si le modèle existe
        if (!class_exists($model)) {
            return redirect()->route($modelName . '.index')->with('error', 'Modèle ' . ucfirst($modelName) . ' non trouvé');        }

        // Récupérez les éléments supprimés (soft deleted)
        $items = $model::onlyTrashed()->get();

        // Passer à la vue
        return view('app.corbeille.index', compact('items', 'modelName'));
    }

    // Méthode pour restaurer un élément
    public function restore($modelName, $id)
    {
        $model = "App\Models\\" . ucfirst($modelName);

        if (!class_exists($model)) {
            return redirect()->route($modelName . '.index')->with('error', 'Modèle ' . ucfirst($modelName) . ' non trouvé');        }

        $item = $model::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()->route('corbeille.index', ['modelName' => $modelName])->with('success', 'Élément restauré avec succès');
    }

    // Méthode pour supprimer définitivement un élément
    public function destroy($modelName, $id)
    {
        $model = "App\Models\\" . ucfirst($modelName);

        if (!class_exists($model)) {
            return redirect()->route($modelName . '.index')->with('error', 'Modèle ' . ucfirst($modelName) . ' non trouvé');        
        }

        $item = $model::onlyTrashed()->findOrFail($id);
        $item->forceDelete();

        return redirect()->route('corbeille.index', ['modelName' => $modelName])->with('success', 'Élément supprimé définitivement');
    }
}
