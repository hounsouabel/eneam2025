<?php
namespace App\Http\Controllers\GestionDeliberation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deliberation;
use App\Models\Annee;
use App\Models\Classe;
use App\Models\User; // Ajouté pour la recherche d'étudiants par matricule
// Remplacer NotesImport par le futur DeliberationImport
// use App\Imports\NotesImport; 
use App\Imports\DeliberationImport; // Supposons que ce sera notre nouvelle classe d'importation
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;
use PhpOffice\PhpSpreadsheet\IOFactory; // Ajouté pour lire des cellules spécifiques
use PhpOffice\PhpSpreadsheet\Cell\Coordinate; // Ajouté pour la manipulation des coordonnées de cellules
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeliberationController extends Controller
{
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
            'type' => 'required|string|in:Délibération Partielle,Délibération Finale,Rattrapage',
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'document' => 'required|file|mimes:xlsx,xls',
            'isfinal' => 'nullable|boolean',
        ]);

        $file = $request->file('document');
        $originalFileName = $file->getClientOriginalName();
        // Stocke le fichier dans storage/app/deliberations_excel et $filePath contient 'deliberations_excel/filename.xlsx'
        $filePath = $file->storeAs('deliberations_excel', uniqid() . '_' . $originalFileName, 'local');

        DB::beginTransaction();

        try {
            // 1. Charger le fichier Excel pour lire les métadonnées initiales
            // Obtenir le chemin absolu du fichier stocké
            $absoluteFilePath = Storage::disk('local')->path($filePath);

            if (!file_exists($absoluteFilePath)) {
                DB::rollBack();
                Log::error("Fichier non trouvé après stockage : " . $absoluteFilePath);
                return redirect()->back()->with('error', "Erreur interne du serveur : le fichier uploadé n'a pas pu être trouvé.")->withInput();
            }

            $spreadsheet = IOFactory::load($absoluteFilePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Extraire les informations académiques (Lignes 1-5)
            // Exemple (à adapter précisément à votre fichier Excel) :
            $departement = $sheet->getCell('A1')->getValue(); 
            $option = $sheet->getCell('A2')->getValue();      
            $niveau = $sheet->getCell('A3')->getValue();      

            // Extraire les informations de semestre (Ligne 9)
            $semesterColumnMappings = $this->extractSemesterColumnMappings($sheet);
            if (empty($semesterColumnMappings)) {
                DB::rollBack();
                Log::error("Impossible d\'extraire les informations de semestre et leurs colonnes à partir de la ligne 9 du fichier Excel.");
                // Pas besoin de supprimer le fichier ici si la transaction rollback et qu'on veut investiguer
                return redirect()->back()->with('error', "Impossible d\'extraire les informations de semestre (ligne 9). Vérifiez le format du fichier.")->withInput();
            }

            // 2. Créer l\'enregistrement de la délibération
            $classe = Classe::findOrFail($request->input('classe_id'));
            $annee = Annee::latest()->firstOrFail(); // Modifié pour prendre la dernière année créée

            $deliberation = Deliberation::create([
                'nom' => $request->input('type') . ' - ' . $classe->nom . ' - ' . $annee->nom,
                'type' => $request->input('type'),
                'document' => $filePath, // Stocker le chemin relatif pour la BDD
                'date' => $request->input('date'),
                'isfinal' => $request->input('isfinal', false),
                'classe_id' => $classe->id,
                'annee_id' => $annee->id,
                'departement' => $departement, 
                'option' => $option,          
                'niveau' => $niveau,          
            ]);

            // 3. Importer les données détaillées (UEs, ECUEs, Résultats)
            // L'instance DeliberationImport attend un chemin absolu pour son constructeur si elle doit lire le fichier elle-même.
            // Cependant, Maatwebsite/Excel::import peut gérer le chemin relatif si le disque est spécifié.
            // Assurons-nous que DeliberationImport utilise le chemin qui lui est passé de manière cohérente.
            // Si DeliberationImport n'utilise pas le $filePath dans son constructeur pour lire le fichier (car Maatwebsite le fait),
            // alors le passer n'est que pour information.
            // La méthode collection() de DeliberationImport reçoit les données lues par Maatwebsite.

            $import = new DeliberationImport($deliberation->id, $absoluteFilePath, $semesterColumnMappings);
            // Excel::import prend le fichier à importer (peut être un objet UploadedFile, ou un chemin)
            // et le chemin de stockage (si le premier arg est un UploadedFile et qu'on veut le stocker d'abord)
            // ou le disque de stockage si le chemin est relatif.
            // Ici, le fichier est déjà stocké, donc on passe le chemin relatif ($filePath) et le disque ('local').
            Excel::import($import, $filePath, 'local'); 
            $import->processImport(); 

            DB::commit();
            return redirect()->route('deliberations.index')->with('success', 'Délibération importée et créée avec succès.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Erreur lors de l'importation de la délibération: " . $e->getMessage() . " Stack: " . $e->getTraceAsString());
            if (isset($filePath) && Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'importation : ' . $e->getMessage())->withInput();
        }
    }

    // ... Les autres méthodes du contrôleur (index, show, edit, update, destroy, download, publish)
    // que vous avez peut-être déjà ou que vous ajouterez.
    // Assurez-vous que la méthode index existe si redirect()->route('deliberations.index') est utilisé.
    public function index()
    {
        // Logique pour afficher la liste des délibérations
        $deliberations = Deliberation::with(['class', 'annee'])->orderBy('date', 'desc')->paginate(15); // Exemple
        return view('admin.deliberations.index', compact('deliberations'));
    }

    /**
     * Extrait les informations de semestre et leurs plages de colonnes à partir de la ligne 9.
     *
     * @param Worksheet $sheet
     * @return array Format: ['SEMESTRE X' => ['start_col_index' => Y, 'end_col_index' => Z]]
     */
    private function extractSemesterColumnMappings(Worksheet $sheet): array
    {
        $semesterMappings = [];
        $semesterRow = 9;
        $highestColumn = $sheet->getHighestDataColumn($semesterRow);
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $currentSemesterName = null;
        $currentSemesterStartCol = -1;

        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $cellCoordinate = Coordinate::stringFromColumnIndex($col) . $semesterRow;
            $cellValue = $sheet->getCell($cellCoordinate)->getValue();
            $isMerged = false;
            $mergedRange = null;

            foreach ($sheet->getMergeCells() as $mergedCells) {
                if ($sheet->getCell($cellCoordinate)->isInRange($mergedCells)) {
                    $isMerged = true;
                    $mergedRange = $mergedCells; // e.g., 'F9:AB9'
                    // La valeur du semestre est dans la cellule supérieure gauche de la plage fusionnée
                    list($startCell,) = explode(':', $mergedCells);
                    $cellValue = $sheet->getCell($startCell)->getValue(); 
                    break;
                }
            }

            if (!empty(trim((string)$cellValue))) {
                if ($currentSemesterName === null || trim((string)$cellValue) !== $currentSemesterName) {
                    // Si un semestre précédent était en cours de suivi, le sauvegarder
                    if ($currentSemesterName !== null && $currentSemesterStartCol !== -1) {
                        $semesterMappings[$currentSemesterName] = [
                            'start_col_index' => $currentSemesterStartCol -1, // Convertir en index 0-based
                            'end_col_index' => ($col - 2) // Colonne précédente, index 0-based
                        ];
                    }
                    // Commencer le suivi du nouveau semestre
                    $currentSemesterName = trim((string)$cellValue);
                    if ($isMerged && $mergedRange) {
                        list($startCellCoord,) = explode(':', $mergedRange);
                        $currentSemesterStartCol = Coordinate::columnIndexFromString(preg_replace('/[0-9]+/','', $startCellCoord));
                    } else {
                        $currentSemesterStartCol = $col;
                    }
                }
            }
            
            // Si c'est une cellule fusionnée, avancer $col à la fin de la plage fusionnée
            if ($isMerged && $mergedRange) {
                list(,$endCellCoord) = explode(':', $mergedRange);
                $col = Coordinate::columnIndexFromString(preg_replace('/[0-9]+/','', $endCellCoord));
            }
        }

        // Sauvegarder le dernier semestre détecté
        if ($currentSemesterName !== null && $currentSemesterStartCol !== -1) {
            $semesterMappings[$currentSemesterName] = [
                'start_col_index' => $currentSemesterStartCol -1, // Convertir en index 0-based
                'end_col_index' => $highestColumnIndex -1 // Jusqu'à la dernière colonne de données, index 0-based
            ];
        }
        
        Log::info("Semester Mappings Extracted: " . json_encode($semesterMappings));
        return $semesterMappings;
    }

    /**
     * Publie une délibération.
     *
     * @param  \App\Models\Deliberation  $deliberation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Deliberation $deliberation)
    {
        if ($deliberation->isfinal) {
            return redirect()->route('deliberations.index')->with('warning', 'Cette délibération est déjà publiée.');
        }

        $deliberation->update(['isfinal' => true, 'date_publication' => Carbon::now()]);

        // Logique supplémentaire si nécessaire, par exemple, notifier les étudiants.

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
        if (empty($deliberation->document) || !Storage::disk('local')->exists($deliberation->document)) {
            return redirect()->route('deliberations.index')->with('error', 'Le fichier de la délibération est introuvable.');
        }

        $filePath = storage_path('app/' . $deliberation->document);
        $originalFileName = basename($deliberation->document); // Ou stocker le nom original lors de l'upload

        // Tenter de récupérer un nom plus convivial si l'actuel est un UUID
        // Par exemple, si vous avez stocké le nom original dans un autre champ ou si vous pouvez le reconstruire
        // Pour l'instant, on utilise le nom stocké.

        return Storage::disk('local')->download($deliberation->document, $originalFileName);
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
     */
    public function update(Request $request, Deliberation $deliberation)
    {
        $request->validate([
            'type' => 'required|string|in:Délibération Partielle,Délibération Finale,Rattrapage',
            'classe_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'isfinal' => 'nullable|boolean',
            // Ne pas permettre la modification du document ici, ou gérer séparément
        ]);

        $classe = Classe::findOrFail($request->input('classe_id'));
        $annee = $deliberation->annee; // Conserver l'année originale ou la rendre modifiable

        $deliberation->update([
            'nom' => $request->input('type') . ' - ' . $classe->nom . ' - ' . $annee->nom,
            'type' => $request->input('type'),
            'date' => $request->input('date'),
            'isfinal' => $request->input('isfinal', $deliberation->isfinal), // Conserver l'état si non fourni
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
            if (!empty($deliberation->document) && Storage::disk('local')->exists($deliberation->document)) {
                Storage::disk('local')->delete($deliberation->document);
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