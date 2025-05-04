<?php
namespace App\Http\Controllers\GestionDeliberation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deliberation;
use App\Models\Annee;
use App\Models\Classe;
use App\Imports\NotesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;

class DeliberationController extends Controller
{
    public function index()
    {
        // Affiche la liste des délibérations
        $deliberations = Deliberation::with(['class', 'annee'])
            ->orderBy('date', 'desc')
            ->paginate(10);
            
        return view('admin.deliberations.index', compact('deliberations'));
    }
    
    /**
     * Affiche le formulaire de création d'une délibération
     */
    public function create()
    {
        $annees = Annee::orderBy('nom', 'desc')->get();
        $classes = Classe::orderBy('nom')->get();
        
        return view('admin.deliberations.create', compact('annees', 'classes'));
    }
    
    /**
     * Traite l'importation du fichier Excel et enregistre les délibérations
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'date' => 'required|date',
            'semestre' => 'required|integer|min:1|max:6',
            'annee_id' => 'required|exists:annees,id',
            'classe_id' => 'required|exists:classes,id',
            'isfinal' => 'boolean',
            'document' => 'required|file|max:10240',
        ]);
        
        try {
            // Démarrage d'une transaction principale
            DB::beginTransaction();
            
            Log::info('Démarrage du processus de création de délibération', [
                'nom' => $validated['nom'],
                'classe_id' => $validated['classe_id'],
                'annee_id' => $validated['annee_id'],
                'user_id' => Auth::id()
            ]);
            
            // Vérification supplémentaire que le fichier est présent et valide
            if (!$request->hasFile('document') || !$request->file('document')->isValid()) {
                throw new \Exception('Le fichier de délibération est invalide ou corrompu.');
            }
            
            $file = $request->file('document');
            
            // Vérification de la taille du fichier (max 10MB)
            if ($file->getSize() > 10 * 1024 * 1024) {
                throw new \Exception('Le fichier est trop volumineux. Taille maximum: 10MB');
            }
            
            // Génération d'un nom de fichier unique avec extension explicite
            $originalName = $file->getClientOriginalName();
            $originalExtension = strtolower($file->getClientOriginalExtension());
            
            // Force l'extension à être .xlsx, .xls ou .csv même si le type MIME est incorrect
            if (!in_array($originalExtension, ['xlsx', 'xls', 'csv'])) {
                $fileName = time() . '_' . pathinfo($originalName, PATHINFO_FILENAME) . '.xlsx';
                $readerType = 'Xlsx'; // Type par défaut
            } else {
                $fileName = time() . '_' . $originalName;
                // Détermine le type de lecteur en fonction de l'extension
                $readerType = $originalExtension === 'csv' ? 'Csv' : ($originalExtension === 'xls' ? 'Xls' : 'Xlsx');
            }
            
            // Stockage temporaire du fichier
            $tempPath = $file->getRealPath();
            
            // Validation préalable du contenu du fichier Excel avec type explicite
            try {
                $tempImport = new NotesImport(null);
                
                // Utilisation du type de lecteur explicite
                $data = Excel::toCollection($tempImport, $tempPath, null, $readerType);
                
                if (empty($data) || $data->isEmpty() || $data[0]->isEmpty()) {
                    throw new \Exception('Le fichier est vide ou ne contient pas de données valides.');
                }
                
                // Vérification basique du format des données
                $firstRow = $data[0]->first();
                if (!isset($firstRow['Matricule'])) {
                    // Si la première ligne ne contient pas de matricule, vérifier si c'est un problème d'en-tête
                    // Parfois les en-têtes ne sont pas correctement détectés
                    $hasMatriculeColumn = false;
                    foreach ($firstRow as $key => $value) {
                        if (strtolower($key) === 'matricule' || 
                            (is_string($value) && strtolower($value) === 'matricule')) {
                            $hasMatriculeColumn = true;
                            break;
                        }
                    }
                    
                    if (!$hasMatriculeColumn) {
                        throw new \Exception('Le fichier ne contient pas la colonne "matricule" requise. Vérifiez le format de votre fichier et assurez-vous que la première ligne contient les en-têtes.');
                    }
                }
            } catch (Throwable $e) {
                throw new \Exception('Erreur lors de la validation du fichier: ' . $e->getMessage());
            }
            
            // À ce stade, le fichier est valide, on peut le stocker définitivement
            $filePath = $file->storeAs('deliberations', $fileName, 'public');
            
            if (!$filePath) {
                throw new \Exception('Erreur lors de l\'enregistrement du fichier.');
            }
            
            // Création de la délibération
            $deliberation = Deliberation::create([
                'nom' => $validated['nom'],
                'type' => $validated['type'],
                'date' => $validated['date'],
                'semestre' => $validated['semestre'],
                'annee_id' => $validated['annee_id'],
                'classe_id' => $validated['classe_id'],
                'isfinal' => $request->has('isfinal'),
                'document' => $filePath,
                'created_by' => Auth::id(),
            ]);
            
            Log::info('Délibération créée', ['id' => $deliberation->id, 'readerType' => $readerType]);
            
            // Importation des données Excel avec la délibération créée
            $import = new NotesImport($deliberation);
            
            // L'importation ici utilise le type de lecteur explicite
            $success = $import->collection(Excel::toCollection($import, $file, null, $readerType)[0]);
            
            // Vérification des erreurs d'importation
            $errors = $import->getErrors();
            $warnings = $import->getWarnings();
            $processedCount = $import->getProcessedCount();
            
            // Journalisation des résultats
            Log::info('Résultat de l\'importation', [
                'deliberation_id' => $deliberation->id,
                'success' => $success,
                'processed_count' => $processedCount,
                'errors_count' => count($errors),
                'warnings_count' => count($warnings)
            ]);
            
            // Si l'importation a échoué ou qu'il y a des erreurs critiques
            if (!$success || !empty($errors)) {
                DB::rollBack();
                
                // Suppression du fichier
                Storage::disk('public')->delete($filePath);
                
                $errorMessage = !empty($errors) 
                    ? implode("<br>", $errors) 
                    : "Une erreur est survenue lors de l'importation des données.";
                
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['import_errors' => $errorMessage]);
            }
            
            // Si aucun étudiant n'a été traité
            if ($processedCount === 0) {
                DB::rollBack();
                
                // Suppression du fichier
                Storage::disk('public')->delete($filePath);
                
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['import_errors' => 'Aucun étudiant valide n\'a été trouvé dans le fichier.']);
            }
            
            // Si tout s'est bien passé, mais avec des avertissements
            if (!empty($warnings)) {
                // On valide la transaction mais on informe l'utilisateur des avertissements
                DB::commit();
                
                $warningMessages = implode("<br>", $warnings);
                
                return redirect()->route('deliberations.index')
                    ->with('warning', 'Délibération créée avec succès, mais avec des avertissements:<br>' . $warningMessages)
                    ->with('success', "Délibération créée avec succès. {$processedCount} étudiants ont été traités.");
            }
            
            // Tout s'est parfaitement déroulé
            DB::commit();
            
            Log::info('Processus de création de délibération terminé avec succès', [
                'deliberation_id' => $deliberation->id,
                'processed_students' => $processedCount
            ]);
            
            return redirect()->route('deliberations.index')
                ->with('success', "Délibération créée avec succès. {$processedCount} étudiants ont été traités.");
                
        } catch (Throwable $e) {
            // Annulation de toute la transaction en cas d'erreur
            DB::rollBack();
            
            Log::error('Erreur lors de la création de la délibération', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            // Si un fichier a été stocké mais que la transaction a échoué, on le supprime
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur grave est survenue: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Affiche les détails d'une délibération
     */
    public function show(Deliberation $deliberation)
    {
        $deliberation->load(['resultats.user', 'class', 'annee']);
        
        return view('admin.deliberations.show', compact('deliberation'));
    }
    
    /**
     * Télécharge le document de délibération
     */
    public function downloadDocument(Deliberation $deliberation)
    {
        if (!Storage::disk('public')->exists($deliberation->document)) {
            return back()->with('error', 'Le document n\'est pas disponible.');
        }
        
        return Storage::disk('public')->download($deliberation->document);
    }
    
    /**
     * Affiche le formulaire de modification
     */
    public function edit(Deliberation $deliberation)
    {
        $annees = Annee::orderBy('nom', 'desc')->get();
        $classes = Classe::orderBy('nom')->get();
        
        return view('admin.deliberations.edit', compact('deliberation', 'annees', 'classes'));
    }
    
    /**
     * Modifie les informations de la délibération
     */
    public function update(Request $request, Deliberation $deliberation)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'date' => 'required|date',
            'semestre' => 'required|integer|min:1|max:6',
            'annee_id' => 'required|exists:annees,id',
            'classe_id' => 'required|exists:classes,id',
            'isfinal' => 'boolean',
            'document' => 'nullable|file|max:10240',
        ]);
        
        try {
            DB::beginTransaction();
            
            Log::info('Démarrage du processus de mise à jour de délibération', [
                'deliberation_id' => $deliberation->id,
                'user_id' => Auth::id()
            ]);
            
            $updateData = [
                'nom' => $validated['nom'],
                'type' => $validated['type'],
                'date' => $validated['date'],
                'semestre' => $validated['semestre'],
                'annee_id' => $validated['annee_id'],
                'classe_id' => $validated['classe_id'],
                'isfinal' => $request->has('isfinal'),
                'updated_by' => Auth::id(),
            ];
            
            $processedCount = 0;
            $oldFilePath = $deliberation->document;
            
            // Traitement du nouveau fichier si fourni
            if ($request->hasFile('document') && $request->file('document')->isValid()) {
                $file = $request->file('document');
                
                // Vérification de la taille du fichier (max 10MB)
                if ($file->getSize() > 10 * 1024 * 1024) {
                    throw new \Exception('Le fichier est trop volumineux. Taille maximum: 10MB');
                }
                
                // Génération d'un nom de fichier unique avec extension explicite
                $originalName = $file->getClientOriginalName();
                $originalExtension = strtolower($file->getClientOriginalExtension());
                
                // Force l'extension à être .xlsx, .xls ou .csv même si le type MIME est incorrect
                if (!in_array($originalExtension, ['xlsx', 'xls', 'csv'])) {
                    $fileName = time() . '_' . pathinfo($originalName, PATHINFO_FILENAME) . '.xlsx';
                    $readerType = 'Xlsx'; // Type par défaut
                } else {
                    $fileName = time() . '_' . $originalName;
                    // Détermine le type de lecteur en fonction de l'extension
                    $readerType = $originalExtension === 'csv' ? 'Csv' : ($originalExtension === 'xls' ? 'Xls' : 'Xlsx');
                }
                
                // Validation préalable du contenu du fichier Excel avec type explicite
                try {
                    $tempImport = new NotesImport(null);
                    
                    // Utilisation du type de lecteur explicite
                    $data = Excel::toCollection($tempImport, $file, null, $readerType);
                    
                    if (empty($data) || $data->isEmpty() || $data[0]->isEmpty()) {
                        throw new \Exception('Le fichier est vide ou ne contient pas de données valides.');
                    }
                    
                    // Vérification basique du format des données
                    $firstRow = $data[0]->first();
                    if (!isset($firstRow['matricule'])) {
                        // Si la première ligne ne contient pas de matricule, vérifier si c'est un problème d'en-tête
                        $hasMatriculeColumn = false;
                        foreach ($firstRow as $key => $value) {
                            if (strtolower($key) === 'matricule' || 
                                (is_string($value) && strtolower($value) === 'matricule')) {
                                $hasMatriculeColumn = true;
                                break;
                            }
                        }
                        
                        if (!$hasMatriculeColumn) {
                            throw new \Exception('Le fichier ne contient pas la colonne "matricule" requise. Vérifiez le format de votre fichier.');
                        }
                    }
                } catch (Throwable $e) {
                    throw new \Exception('Erreur lors de la validation du fichier: ' . $e->getMessage());
                }
                
                // À ce stade, le fichier est valide, on peut le stocker définitivement
                $filePath = $file->storeAs('deliberations', $fileName, 'public');
                
                if (!$filePath) {
                    throw new \Exception('Erreur lors de l\'enregistrement du fichier.');
                }
                
                $updateData['document'] = $filePath;
                
                // Suppression des anciens résultats
                $deliberation->resultats()->delete();
                
                // Mise à jour de la délibération d'abord pour avoir l'ID correct
                $deliberation->update($updateData);
                
                // Importation des nouvelles données avec type explicite
                $import = new NotesImport($deliberation);
                $success = $import->collection(Excel::toCollection($import, $file, null, $readerType)[0]);
                
                // Vérification des erreurs d'importation
                $errors = $import->getErrors();
                $warnings = $import->getWarnings();
                $processedCount = $import->getProcessedCount();
                
                // Journalisation des résultats
                Log::info('Résultat de la mise à jour d\'importation', [
                    'deliberation_id' => $deliberation->id,
                    'success' => $success,
                    'processed_count' => $processedCount,
                    'errors_count' => count($errors),
                    'warnings_count' => count($warnings)
                ]);
                
                // Si l'importation a échoué ou qu'il y a des erreurs critiques
                if (!$success || !empty($errors)) {
                    DB::rollBack();
                    
                    // Suppression du nouveau fichier
                    Storage::disk('public')->delete($filePath);
                    
                    $errorMessage = !empty($errors) 
                        ? implode("<br>", $errors) 
                        : "Une erreur est survenue lors de l'importation des données.";
                    
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['import_errors' => $errorMessage]);
                }
                
                // Si aucun étudiant n'a été traité
                if ($processedCount === 0) {
                    DB::rollBack();
                    
                    // Suppression du nouveau fichier
                    Storage::disk('public')->delete($filePath);
                    
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['import_errors' => 'Aucun étudiant valide n\'a été trouvé dans le fichier.']);
                }
                
                // Si tout s'est bien passé, on supprime l'ancien fichier
                if (Storage::disk('public')->exists($oldFilePath)) {
                    Storage::disk('public')->delete($oldFilePath);
                }
            } else {
                // Mise à jour sans nouveau fichier
                $deliberation->update($updateData);
            }
            
            DB::commit();
            
            $successMessage = "Délibération mise à jour avec succès.";
            if ($processedCount > 0) {
                $successMessage .= " {$processedCount} étudiants ont été traités.";
            }
            
            Log::info('Processus de mise à jour de délibération terminé avec succès', [
                'deliberation_id' => $deliberation->id
            ]);
            
            return redirect()->route('deliberations.index')
                ->with('success', $successMessage);
                
        } catch (Throwable $e) {
            DB::rollBack();
            
            Log::error('Erreur lors de la mise à jour de la délibération', [
                'deliberation_id' => $deliberation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            // Si un nouveau fichier a été stocké mais que la transaction a échoué, on le supprime
            if (isset($filePath) && isset($oldFilePath) && $filePath !== $oldFilePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Publie la délibération (marque comme finale)
     */
    public function publish(Deliberation $deliberation)
    {
        $deliberation->update([
            'isfinal' => true,
            'updated_by' => Auth::id(),
        ]);
        
        return redirect()->route('deliberations.index')
            ->with('success', 'Délibération publiée avec succès.');
    }
    
    /**
     * Supprime une délibération et ses résultats associés
     */
    public function destroy(Deliberation $deliberation)
    {
        try {
            DB::beginTransaction();
            
            // Suppression du fichier
            if (Storage::disk('public')->exists($deliberation->document)) {
                Storage::disk('public')->delete($deliberation->document);
            }
            
            // Marquage de la suppression avec soft delete
            $deliberation->update(['deleted_by' => Auth::id()]);
            $deliberation->delete();
            
            DB::commit();
            
            return redirect()->route('deliberations.index')
                ->with('success', 'Délibération supprimée avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }
}