<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Binome;
use App\Models\GestionMemoires\Jury;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Affiche la liste des binômes avec les jurys dans une seule DataTable.
     */
    public function indexBinomeWithJury()
    {
        $binomes = Binome::with(['etudiant1', 'etudiant2', 'maitre_memoire_attribue'])
            ->orderBy('created_at', 'desc')
            ->get();

        $binomeId = Jury::with(['president', 'vice_president'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($binomes->isEmpty() && $binomeId->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune donnée de binôme ou de jury trouvée.');
        }

        return view('app.documents.index', compact('binomes'));
    }
    /**
     * Génère le PDF de la grille d'évaluation des binômes.
     * Si un ID est fourni, génère pour un binôme spécifique ; sinon, pour tous.
     */
    public function printPDFEvaluationGrid($binomeId = null)
    {
        if ($binomeId) {
            // Un seul binôme
            $binome = Binome::with([
                'etudiant1.classe.cycle',
                'etudiant1.classe.filiere',
                'etudiant2',
                'memoire',
                'soutenance.salle',
                'soutenance.president',
                'soutenance.vice_president',
                'soutenance.examinateur',
                'soutenance.rapporteur',
            ])->findOrFail($binomeId);

            $viewData = [
                'binome' => $binome,
                'dateGeneration' => now()->format('d/m/Y H:i')
            ];

            $filename = 'print-evaluation_' . $binomeId . '.pdf';
        } else {
            // Tous les binômes
            $binomes = Binome::with([
                'etudiant1.classe.cycle',
                'etudiant1.classe.filiere',
                'etudiant2',
                'memoire',
                'soutenance.president',
                'soutenance.vice_president',
                'soutenance.examinateur',
                'soutenance.rapporteur',
            ])->get();

            // if ($binomes->isEmpty()) {
            //     return redirect()->back()->with('error', 'Aucune donnée de binôme trouvée.');
            // }

            $viewData = [
                'binomes' => $binomes,
                'dateGeneration' => now()->format('d/m/Y H:i')
            ];

            $filename = 'print-evaluation_all.pdf';
        }

        return Pdf::loadView('app.documents.print-evaluation', $viewData)
            ->download($filename);
    }

    /**
     * Génère le PDF de la fiche de présence des jurys.
     * Si un ID est fourni, génère pour un binôme spécifique ; sinon, pour tous.
     */
    public function printPDFJuryList($binomeId = null)
    {
        if ($binomeId) {
            // Un seul binôme
            $binome = Binome::with([
                'etudiant1.classe.cycle',
                'etudiant1.classe.filiere',
                'etudiant2',
                'soutenance.president',
                'soutenance.vice_president',
                'soutenance.salle'
            ])->findOrFail($binomeId);

            $viewData = [
                'binome' => $binome,
                'dateGeneration' => now()->format('d/m/Y H:i')
            ];

            $filename = 'print-presence_' . $binomeId . '.pdf';
        } else {
            // Tous les binômes
            $binomes = Binome::with([
                'etudiant1.classe.cycle',
                'etudiant1.classe.filiere',
                'etudiant2',
                'soutenance.president',
                'soutenance.vice_president',
                'soutenance.salle'
            ])->get();

            if ($binomes->isEmpty()) {
                return redirect()->back()->with('error', 'Aucune donnée de binôme trouvée.');
            }

            $viewData = [
                'binomes' => $binomes,
                'dateGeneration' => now()->format('d/m/Y H:i')
            ];

            $filename = 'print-presence_all.pdf';
        }

        return Pdf::loadView('app.documents.print-presence', $viewData)
            ->download($filename);
    }
}