<?php
namespace App\Http\Controllers\GestionDeliberation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deliberation;
use App\Models\Annee;
use App\Models\Classe;
use App\Imports\DeliberationImport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DeliberationController extends Controller
{    /**
     * Affiche la liste de toutes les délibérations.
     *
     * @return \Illuminate\View\View
     */    public function index()
    {
        $deliberations = Deliberation::with(['class', 'annee'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.deliberations.index', compact('deliberations'));
    }
    
    /**
     * Affiche le formulaire de création d'une nouvelle délibération.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $classes = Classe::orderBy('nom')->get();
        return view('admin.deliberations.create', compact('classes'));
    }

    /**
     * Stocke une nouvelle délibération et importe les données du fichier Excel.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:Délibération avant réclamation,Délibération après réclamation,Délibération Finale,Rattrapage,Rattrapage après réclamation',
            'semestres' => 'required|string',
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'fichier_deliberation' => 'required|file|mimes:xlsx,xls', // Modifié de 'document' à 'fichier_deliberation'
            'isfinal' => 'nullable|boolean', // isfinal est géré par $request->has('isfinal')
        ]);        // Générer automatiquement le titre de la délibération
        $type = $request->input('type');
        $semestres = $request->input('semestres');
        $classe = Classe::findOrFail($request->input('classe_id'));
        
        // Récupérer l'année académique actuelle ou la dernière par date de fin
        $anneeActuelle = Annee::getAnneeActuelle();
        if ($anneeActuelle->id) {
            $annee = $anneeActuelle;
            Log::info("Utilisation de l'année académique actuelle: {$annee->nom}");
        } else {
            $annee = Annee::orderBy('fin', 'desc')->firstOrFail();
            Log::info("Année académique actuelle non trouvée, utilisation de la dernière année: {$annee->nom}");
        }

        // Générer le titre en fonction du type de délibération
        if ($type === 'Délibération Finale') {
            $titre = "Délibération Finale de l'année académique {$annee->nom} - {$classe->nom}";
        } else {
            $titre = "{$type} {$semestres} - {$classe->nom} ({$annee->nom})";
        }

        $filePath = null; // Initialisation pour le bloc catch

        DB::beginTransaction();

        try {
            $file = $request->file('fichier_deliberation');
            // Utiliser le nom original pour plus de clarté, préfixé par le timestamp pour l'unicité
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $originalName;
            // Stocker dans 'public/deliberations'
            $filePath = $file->storeAs('deliberations', $filename, 'public'); 
            $absoluteFilePath = Storage::disk('public')->path($filePath);

            Log::info("Fichier de délibération stocké publiquement : {$filePath} (Absolu: {$absoluteFilePath})");

            if (!file_exists($absoluteFilePath)) {
                DB::rollBack();
                Log::error("Fichier non trouvé après stockage : " . $absoluteFilePath);
                return redirect()->back()->with('error', "Erreur interne du serveur : le fichier uploadé n'a pas pu être trouvé.")->withInput();
            }

            $spreadsheet = IOFactory::load($absoluteFilePath);
            $sheet = $spreadsheet->getActiveSheet();

            $departement = $sheet->getCell('A1')->getValue(); 
            $option = $sheet->getCell('A2')->getValue();      
            $niveau = $sheet->getCell('A3')->getValue();      

            $deliberation = Deliberation::create([
                'nom' => $titre, // Utiliser le titre généré automatiquement
                'type' => $request->input('type'),
                'document' => $filePath, // Stocker le chemin relatif public
                'date' => $request->input('date'),
                'isfinal' => $request->has('isfinal'), // Gérer la checkbox
                'classe_id' => $classe->id,
                'annee_id' => $annee->id,
                'departement' => $departement, 
                'option' => $option,          
                'niveau' => $niveau,
                'created_by' => Auth::id(), // Assurez-vous que created_by est fillable
            ]);
            Log::info("Enregistrement Deliberation créé avec ID: {$deliberation->id}");

            // DeliberationImport prend l'ID de la délibération et le chemin absolu du fichier.
            // Il n'a plus besoin de semesterColumnMappings.
            $import = new DeliberationImport($deliberation->id, $absoluteFilePath);
            
            // Maatwebsite Excel::import peut prendre directement le chemin absolu.
            // Le troisième argument (disk) n'est pas nécessaire si le chemin est absolu.
            Excel::import($import, $absoluteFilePath); 
            // Supprimer l'appel à $import->processImport(); si la logique est dans collection()

            DB::commit();
            Log::info("Importation de la délibération terminée avec succès pour ID: {$deliberation->id}");
            return redirect()->route('deliberations.index')->with('success', 'Délibération importée et créée avec succès.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de l'importation de la délibération: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath); // Utiliser le bon disque
            }
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'importation : ' . $e->getMessage())->withInput();
        }
    }    /**
     * Publie une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Deliberation $deliberation)
    {
        $deliberation->update(['isfinal' => true]);
        return redirect()->route('deliberations.index')->with('success', 'La délibération a été publiée avec succès.');
    }

    /**
     * Télécharge le fichier Excel original d'une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
     */
    public function download(Deliberation $deliberation)
    {
        // Assurer la cohérence avec la méthode store: utiliser le disque 'public'
        if (empty($deliberation->document) || !Storage::disk('public')->exists($deliberation->document)) {
            return redirect()->route('deliberations.index')->with('error', 'Le fichier de la délibération est introuvable.');
        }

        // Le nom original peut être reconstruit ou stocké séparément si nécessaire.
        // Pour l'instant, basename() sur le chemin stocké suffira.
        $originalFileName = basename($deliberation->document); 

        return Storage::disk('public')->download($deliberation->document, $originalFileName);
    }

    /**
     * Affiche les détails d'une délibération spécifique.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\View\View
     */
    public function show(Deliberation $deliberation)
    {
        $deliberation->load(['class', 'annee', 'deliberationUes.deliberationEcues', 'resultats.user']);
        return view('admin.deliberations.show', compact('deliberation'));
    }

    /**
     * Affiche le formulaire d'édition d'une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\View\View
     */
    public function edit(Deliberation $deliberation)
    {
        $classes = Classe::orderBy('nom')->get();
        return view('admin.deliberations.edit', compact('deliberation', 'classes'));
    }

    /**
     * Met à jour une délibération existante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */    public function update(Request $request, Deliberation $deliberation)
    {
        $request->validate([
            'type' => 'required|string|in:Délibération avant réclamation,Délibération après réclamation,Délibération Finale,Rattrapage,Rattrapage après réclamation',
            'semestres' => 'required|string',
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'isfinal' => 'nullable|boolean',
            // Ne pas permettre la modification du document ici, ou gérer séparément
        ]);

        $classe = Classe::findOrFail($request->input('classe_id'));
        $annee = $deliberation->annee; // Conserver l'année originale
        
        // Générer le titre en fonction du type de délibération
        $type = $request->input('type');
        $semestres = $request->input('semestres');
        
        if ($type === 'Délibération Finale') {
            $titre = "Délibération Finale de l'année académique {$annee->nom} - {$classe->nom}";
        } else {
            $titre = "{$type} {$semestres} - {$classe->nom} ({$annee->nom})";
        }

        $deliberation->update([
            'nom' => $titre,
            'type' => $type,
            'date' => $request->input('date'),
            'isfinal' => $request->has('isfinal'),
            'classe_id' => $classe->id,
            // Mettre à jour departement, option, niveau si nécessaire et si modifiables
        ]);

        return redirect()->route('deliberations.index')->with('success', 'Délibération mise à jour avec succès.');
    }

    /**
     * Supprime une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Deliberation $deliberation)
    {
        DB::beginTransaction();
        try {
            // Supprimer les résultats associés
            $deliberation->resultats()->delete();
            // Supprimer les ECUEs associées (via les UEs)
            foreach ($deliberation->deliberationUes as $ue) {
                $ue->deliberationEcues()->delete();
            }
            // Supprimer les UEs associées
            $deliberation->deliberationUes()->delete();
            
            // Supprimer le fichier stocké
            if (!empty($deliberation->document) && Storage::disk('public')->exists($deliberation->document)) {
                Storage::disk('public')->delete($deliberation->document);
            }
            
            // Supprimer la délibération elle-même
            $deliberation->delete();

            DB::commit();
            return redirect()->route('deliberations.index')->with('success', 'Délibération et données associées supprimées avec succès.');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de la suppression de la délibération: " . $e->getMessage());
            return redirect()->route('deliberations.index')->with('error', 'Une erreur est survenue lors de la suppression: ' . $e->getMessage());
        }
    }
}