<?php
namespace App\Http\Controllers\GestionDeliberation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deliberation;
use App\Models\ClasseDeliberation;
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
        $deliberations = Deliberation::with(['classes', 'annee'])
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
        $validatedData = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'deliberations' => 'required|array',
            'deliberations.*.nom_complet' => 'required|string|max:255',
            'deliberations.*.semestre' => 'required|string|in:0,1,2',
            'deliberations.*.debut_reclamation' => 'nullable|date',
            'deliberations.*.fin_reclamation' => 'nullable|date|after_or_equal:deliberations.*.debut_reclamation',
            'deliberations.*.fichier_deliberation' => 'required|file|mimes:xlsx,xls',
            'deliberations.*.isPublier' => 'nullable|boolean',
        ]);

        // Récupérer la dernière année académique par ID décroissant
        $annee = Annee::orderBy('id', 'desc')->firstOrFail();
        Log::info("Utilisation de la dernière année académique enregistrée: {$annee->nom} (ID: {$annee->id})");

        $classeId = $validatedData['classe_id'];
        $deliberationsArray = $validatedData['deliberations'];

        DB::beginTransaction();
        $storedFilePaths = []; 

        try {
            foreach ($deliberationsArray as $index => $deliberationData) {
                $file = $request->file("deliberations.{$index}.fichier_deliberation");

                if (!$file || !$file->isValid()) {
                    throw new \Exception("Fichier invalide ou non fourni pour la délibération #".($index+1));
                }

                $originalName = $file->getClientOriginalName();
                $filename = time() . '_' . uniqid() . '_' . $originalName; 
                $filePath = $file->storeAs('deliberations', $filename, 'public');
                $storedFilePaths[] = $filePath; 
                $absoluteFilePath = Storage::disk('public')->path($filePath);

                Log::info("Fichier de délibération stocké publiquement : {$filePath} (Absolu: {$absoluteFilePath}) pour l'item {$index}");

                if (!file_exists($absoluteFilePath)) {
                    throw new \Exception("Fichier non trouvé après stockage pour la délibération #".($index+1)." : " . $absoluteFilePath);
                }

                $deliberation = Deliberation::create([
                    'nom' => $deliberationData['nom_complet'],
                    'semestre' => $deliberationData['semestre'],
                    'debut_reclamation' => $deliberationData['debut_reclamation'] ?? null,
                    'fin_reclamation' => $deliberationData['fin_reclamation'] ?? null,
                    'isPublier' => isset($deliberationData['isPublier']) && $deliberationData['isPublier'] == '1', 
                    'annee_id' => $annee->id,
                    'created_by' => Auth::id(),
                ]);
                Log::info("Enregistrement Deliberation créé avec ID: {$deliberation->id} pour l'item {$index}");

                ClasseDeliberation::create([
                    'document' => $filePath,
                    'deliberation_id' => $deliberation->id,
                    'classe_id' => $classeId,
                ]);
                Log::info("Enregistrement ClasseDeliberation créé pour Deliberation ID: {$deliberation->id} et Classe ID: {$classeId}");

                $import = new DeliberationImport($deliberation->id, $absoluteFilePath);
                Excel::import($import, $absoluteFilePath);
                Log::info("Importation des données Excel terminée pour Deliberation ID: {$deliberation->id}");
            }

            DB::commit();
            Log::info("Toutes les délibérations ont été importées et créées avec succès.");
            return redirect()->route('deliberations.index')->with('success', 'Délibérations importées et créées avec succès.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de la création/importation des délibérations: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            
            foreach ($storedFilePaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                    Log::info("Fichier {$path} supprimé suite à une erreur de transaction.");
                }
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
        $deliberation->update(['isPublier' => true]);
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
        // Récupérer la classe délibération associée
        $classeDeliberation = $deliberation->classes()->first()->pivot;
        
        if (empty($classeDeliberation->document) || !Storage::disk('public')->exists($classeDeliberation->document)) {
            return redirect()->route('deliberations.index')->with('error', 'Le fichier de la délibération est introuvable.');
        }

        $originalFileName = basename($classeDeliberation->document);

        return Storage::disk('public')->download($classeDeliberation->document, $originalFileName);
    }

    /**
     * Affiche les détails d'une délibération spécifique.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\View\View
     */
    public function show(Deliberation $deliberation)
    {
        $deliberation->load(['classes', 'annee', 'deliberation_notes.user']);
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
     */
    public function update(Request $request, Deliberation $deliberation)
    {
        $request->validate([
            'nom' => 'required|string',
            'semestre' => 'required|string|in:0,1,2',
            'classe_id' => 'required|exists:classes,id',
            'debut_reclamation' => 'nullable|date',
            'fin_reclamation' => 'nullable|date',
            'isPublier' => 'nullable|boolean',
            // Ne pas permettre la modification du document ici, ou gérer séparément
        ]);

        $deliberation->update([
            'nom' => $request->input('nom'),
            'semestre' => $request->input('semestre'),
            'debut_reclamation' => $request->input('debut_reclamation'),
            'fin_reclamation' => $request->input('fin_reclamation'),
            'isPublier' => $request->has('isPublier'),
            'updated_by' => Auth::id(),
        ]);

        // Mettre à jour la relation avec la classe si elle a changé
        $classeDeliberation = $deliberation->classes()->first();
        if ($classeDeliberation && $classeDeliberation->id != $request->input('classe_id')) {
            // Remplacer l'association
            $deliberation->classes()->detach();
            $deliberation->classes()->attach($request->input('classe_id'), ['document' => $classeDeliberation->pivot->document]);
        }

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
            // Récupérer le document avant de supprimer la relation
            $classeDeliberation = $deliberation->classes()->first();
            $documentPath = $classeDeliberation ? $classeDeliberation->pivot->document : null;
            
            // Supprimer les notes associées
            $deliberation->deliberation_notes()->delete();
            
            // Détacher les relations avec les classes
            $deliberation->classes()->detach();
            
            // Supprimer le fichier stocké
            if ($documentPath && Storage::disk('public')->exists($documentPath)) {
                Storage::disk('public')->delete($documentPath);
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

    public function ecuesParDeliberation($deliberation_id)
{
    $deliberation = \App\Models\Deliberation::find($deliberation_id);
    if (!$deliberation) {
        return response()->json(['success' => false, 'ecues' => []]);
    }

    // Récupérer toutes les notes de la délibération
    $notes = \App\Models\DeliberationNote::where('deliberation_id', $deliberation_id)->get();
    $ecues = [];

    foreach ($notes as $note) {
        $data = json_decode($note->notes, true);
        if (isset($data['semestres'])) {
            foreach ($data['semestres'] as $semestre) {
                if (isset($semestre['ues'])) {
                    foreach ($semestre['ues'] as $ue) {
                        if (isset($ue['ecues'])) {
                            foreach ($ue['ecues'] as $ecueNom => $noteEcue) {
                                $ecues[$ecueNom] = $ecueNom;
                            }
                        }
                    }
                }
            }
        }
    }

    return response()->json(['success' => true, 'ecues' => array_values($ecues)]);
}
}