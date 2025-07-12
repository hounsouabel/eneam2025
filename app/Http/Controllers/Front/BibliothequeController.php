<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\GestionMemoires\Memoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\PdfToImage\Pdf;

class BibliothequeController extends Controller
{
    public function index()
    {
        return view('frontend.menu1.eneam.bibliothèque.index');
    }

    public function memoires(Request $request)
    {
        $filieres = Filiere::all();
        $departements = Departement::all();
        $cycles = Cycle::all();

        $query = Memoire::with(['binome.etudiant1', 'binome.etudiant2', 'binome.maitre_memoire_attribue']);

        if ($request->filled('search')) {
            $query
                ->where('theme', 'like', '%' . $request->search . '%')
                ->orWhere('mots_cles', 'like', '%' . $request->search . '%')
            ;
        }

        if ($request->filled('filiere')) {
            $query->whereHas('binome.etudiant1.classe.filiere', function ($q) use ($request) {
                $q->where('id', $request->filiere);
            });
        }

        if ($request->filled('cycle')) {
            $query->whereHas('binome.etudiant1.classe.cycle', function ($q) use ($request) {
                $q->where('id', $request->cycle);
            });
        }

        if ($request->filled('annee')) {
            $query->whereHas('binome.etudiant1', function ($q) use ($request) {
                $q->where('annee', $request->annee);
            });
        }

        // Option de tri
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'ancien':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'popular':
                    $query->whereHas('fichier', function ($q) use ($request) {
                        $q->orderBy('telechargements', 'desc');
                    });
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $query->where('statut', 'Publié');

        $memoires = $query->paginate(9);
        $memoires->appends($request->all()); // Pour conserver les filtres dans les liens

        return view('frontend.menu1.eneam.bibliothèque.memoires', compact('memoires', 'filieres', 'departements', 'cycles'));
    }

    public function detailsMemoire($encryptId)
    {
        $id = decryptid($encryptId);

        $filieres = Filiere::all();
        $relatedMemoires = Memoire::limit(3)->get();
        
        $memoire = Memoire::findOrFail($id);
        $fichier = $memoire->fichier;
        if (!$fichier || !Storage::disk('local')->exists($fichier->chemin)) {
            abort(404, message: 'Fichier introuvable.');
        }
        
        $absoluteFilePath = Storage::disk('local')->path($memoire->fichier->chemin);
        $previewDir = 'memoires_previews';
        if (!Storage::disk('public')->exists($previewDir)) {
            Storage::disk('public')->makeDirectory($previewDir);
        }

        $imageFileName = Str::slug($memoire->theme) . '-' . $memoire->created_at . '.png';
        $imagePath = $previewDir . '/' . $imageFileName;
        $absoluteImagePath = Storage::disk('public')->path($imagePath);
        if (!Storage::disk('public')->exists($imagePath)) {
            try {
                // Créer une instance de Pdf avec le chemin du fichier PDF sur le disque privé
                $pdf = new Pdf($absoluteFilePath);

                // Définir la résolution (optionnel)
                $pdf->setResolution(400);

                // $pdf->setOutputFormat('png');

                // Enregistrer la première page sous forme d'image sur le disque public
                $pdf->saveImage($absoluteImagePath);
            } catch (\Exception $e) {
                // Gérer les erreurs de conversion
                return redirect()->back()->with('error', 'Impossible de générer l\'aperçu du PDF : ' . $e->getMessage());
            }
        }

        $imageUrl = Storage::url($imagePath);
        return view('frontend.menu1.eneam.bibliothèque.detailsmemoire', compact('memoire', 'relatedMemoires', 'imageUrl'));
    }
}
