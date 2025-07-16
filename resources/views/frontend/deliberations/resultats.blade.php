@extends('frontend.front-layout')


@section('styles')
<style>

        .haut {
            margin-block-start: 6rem;
        }

    /* Amélioration du conteneur principal */
    .main-container {
        margin: 0;
        padding: 0 10px; /* Padding minimal sur tous les écrans */
        max-width: 100%;
        width: 100%;
        box-sizing: border-box;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-bottom: 10px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 12px 15px; /* Augmentation du padding */
        text-align: left;
    }
    th {
        background-color: #2c3e50;
        color: white;
    }
    .validé {
        color: #155724;
        font-weight: bold;
    }
    .échoué {
        color: #721c24;
        font-weight: bold;
    }

    /* Styles pour accordéons avec marges améliorées */
    .accordion {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        margin: 0 0 20px 0;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }

    .accordion-header {
        padding: 18px 25px; /* Augmentation du padding */
        background-color: #f1f3f5;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background-color 0.3s;
    }

    .accordion-header:hover {
        background-color: #e9ecef;
    }

    .accordion-title {
        font-weight: bold;
        flex-grow: 1;
    }

    .accordion-status {
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.8em;
        font-weight: bold;
    }

    .accordion-status.passed {
        background-color: #d4edda;
        color: #155724;
    }

    .accordion-status.failed {
        background-color: #f8d7da;
        color: #721c24;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.6s ease;
    }

    .accordion-content.active {
        max-height: 2000px;
        transition: max-height 0.8s ease-in;
    }

    /* Amélioration du conteneur de tableau */
    .table-container {
        max-height: 600px;
        overflow-y: auto;
        margin: 20px 25px; /* Marges horizontales pour éviter le collage */
        position: relative;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }

    .table-container table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .table-container thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #2c3e50;
    }

    .table-container thead::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        height: 5px;
        background: linear-gradient(rgba(0,0,0,0.15), rgba(0,0,0,0));
        pointer-events: none;
    }

    .table-container::-webkit-scrollbar {
        width: 8px;
    }

    .table-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .table-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Amélioration des informations étudiant */
    .student-info {
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin: 20px 0 30px 0; /* Ajout d'un margin-top de 60px */
    }

    .result-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.9rem;
    }
    .result-item:last-child {
        border-bottom: none;
    }

    .result-label {
        color: #6c757d;
    }

    .result-value {
        font-weight: 600;
        color: #343a40;
    }
    .result-value strong {
        color: #2c3e50;
    }

    /* Styles pour l'affichage direct (un seul semestre) */
    .single-semester-display {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin: 0; /* Suppression des marges horizontales */
    }

    /* Amélioration des titres de section */
    .section-title {
        margin: 0 0 20px 0; /* Suppression des marges horizontales */
    }

    /* Padding pour les conteneurs d'accordéons semestres */
    .year-content .py-3 {
        padding: 1rem 1.25rem; /* 20px horizontal, 16px vertical */
    }

    /* Responsive pour le padding des semestres */
    @media (max-width: 767px) {
        .year-content .py-3 {
            padding: 0.75rem 0.75rem; /* Réduction du padding sur mobile */
        }
    }

    @media (max-width: 480px) {
        .year-content .py-3 {
            padding: 0.5rem 0.5rem; /* Padding minimal sur très petits écrans */
        }
    }

    /* Responsive pour grands écrans */
    @media (min-width: 1200px) {
        .main-container {
            padding: 0 80px; /* Marges plus importantes sur très grands écrans */
        }
    }

    @media (min-width: 992px) and (max-width: 1199px) {
        .main-container {
            padding: 0 60px; /* Marges moyennes sur écrans desktop */
        }
    }

    @media (min-width: 768px) and (max-width: 991px) {
        .main-container {
            padding: 0 40px; /* Marges réduites sur tablettes */
        }
    }

    /* Responsive pour petits écrans - garde la pleine largeur */
    @media (max-width: 767px) {
        .main-container {
            padding: 0 10px; /* Padding minimal sur mobile */
        }

        .student-info {
            padding: 20px 15px; /* Réduction du padding interne */
        }

        .accordion-header {
            padding: 15px 20px;
        }

        .ue-details {
            padding: 15px;
        }

        .ue-header {
            padding: 10px 15px; /* Réduction du padding sur mobile */
        }

        .ue-moyenne-preview {
            margin-right: 10px; /* Réduction de la marge */
            font-size: 0.8em; /* Taille de police réduite */
        }

        .ecue-item {
            padding: 6px 0; /* Réduction de l'espacement */
            font-size: 0.85em;
        }

        .ecue-note {
            min-width: 50px; /* Largeur réduite */
            padding: 3px 6px;
            font-size: 0.8em;
        }

        .result-item {
            padding: 8px 0; /* Réduction de l'espacement */
            font-size: 0.85rem;
        }

        .accordion-title {
            font-size: 0.9em; /* Réduction de la taille du titre */
            line-height: 1.3;
        }
    }

    @media (max-width: 480px) {
        .main-container {
            padding: 0 5px; /* Padding minimal sur très petits écrans */
        }

        .student-info {
            padding: 15px 10px;
        }

        .accordion-header {
            padding: 12px 15px;
        }

        .ue-details {
            padding: 10px 15px;
        }

        .ue-header {
            padding: 8px 12px;
        }

        .ue-moyenne-preview {
            margin-right: 8px;
            font-size: 0.75em;
            padding: 3px 8px;
        }

        .ecue-item {
            flex-direction: column; /* Empilement vertical sur très petits écrans */
            align-items: flex-start;
            padding: 8px 0;
        }

        .ecue-note {
            margin-left: 0;
            margin-top: 4px;
            align-self: flex-end;
        }

        .result-item {
            flex-direction: column;
            align-items: flex-start;
            padding: 6px 0;
        }

        .result-value {
            margin-top: 2px;
            font-size: 0.9em;
        }

        .accordion-title {
            font-size: 0.85em;
            line-height: 1.2;
        }
    }

    /* Styles for UE accordions */
    .ue-accordion {
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .ue-header {
        padding: 12px 20px;
        background-color: #f8f9fa;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background-color 0.3s;
    }

    .ue-header:hover {
        background-color: #e9ecef;
    }

    .ue-header .accordion-title {
        font-weight: 600;
    }

    .ue-moyenne-preview {
        font-size: 0.9em;
        color: #495057;
        margin-left: auto;
        margin-right: 20px;
        padding: 5px 10px;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    /* Styles pour la couleur de fond des moyennes d'UE */
    .ue-moyenne-preview.ue-passed {
        background-color: #d4edda; /* Vert */
        color: #155724;
    }

    .ue-moyenne-preview.ue-failed {
        background-color: #f8d7da; /* Rouge */
        color: #721c24;
    }

    .ue-details {
        background-color: #fff;
        border-top: 1px solid #dee2e6;
        padding: 15px 20px;
    }

    .ecue-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ecue-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.9em;
    }

    .ecue-item:last-child {
        border-bottom: none;
    }

    .ecue-name {
        flex: 1;
        color: #495057;
        font-weight: 500;
    }

    .ecue-note {
        font-weight: 600;
        color: #2c3e50;
        min-width: 60px;
        text-align: right;
        padding: 4px 8px;
        background-color: #f8f9fa;
        border-radius: 4px;
        margin-left: 15px;
    }

    .ecue-note.note-absent {
        background-color: #6c757d;
        color: #ffffff;
    }

    .ue-moyenne-display {
        text-align: right;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 2px solid #e9ecef;
    }

    .ue-moyenne-display .status-label {
        font-size: 0.9em;
        font-weight: bold;
        padding: 5px 15px;
        border-radius: 20px;
        display: inline-block;
    }

    .ue-moyenne-display .status-label.validé {
        background-color: transparent;
        color: #155724;
    }

    .ue-moyenne-display .status-label.échoué {
        background-color: transparent;
        color: #721c24;
    }

    /* Amélioration des marges pour les accordéons d'année */
    .annee-accordion {
        margin-bottom: 1.5rem;
    }

    /* Amélioration des styles de boutons */
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        border-radius: 5px;
        padding: 10px 20px;
        font-size: 1rem;
        transition: background-color 0.3s, transform 0.3s;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
    }

    .btn-primary:active {
        background-color: #004085;
        transform: translateY(0);
    }

    /* Amélioration des alertes */
    .alert {
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .alert h4 {
        margin: 0 0 10px 0;
        font-size: 1.2rem;
    }

    .alert p {
        margin: 0;
        font-size: 1rem;
    }

    /* Responsive pour les alertes */
    @media (max-width: 576px) {
        .alert {
            font-size: 0.9rem;
        }

        .alert h4 {
            font-size: 1.1rem;
        }
    }

    /* Styles pour les tableaux de résultats */
    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .results-table th, .results-table td {
        border: 1px solid #dee2e6;
        padding: 12px;
        text-align: left;
    }

    .results-table th {
        background-color: #007bff;
        color: white;
        font-weight: bold;
    }

    .results-table td {
        background-color: #f8f9fa;
    }

    .results-table tr:hover {
        background-color: #e9ecef;
    }

    /* Amélioration des graphiques */
    .chart-container {
        margin: 20px 0;
        padding: 15px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .chart-title {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: #343a40;
    }

    /* Styles pour les badges de statut */
    .badge-status {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: bold;
        display: inline-block;
    }

    .badge-status.validé {
        background-color: #d4edda;
        color: #155724;
    }

    .badge-status.échoué {
        background-color: #f8d7da;
        color: #721c24;
    }

    /* Amélioration des boutons d'action */
    .action-btn {
        padding: 10px 15px;
        border-radius: 5px;
        font-size: 0.9rem;
        font-weight: bold;
        text-align: center;
        display: inline-block;
        margin-right: 10px;
        transition: background-color 0.3s, transform 0.3s;
    }

    .action-btn.primary {
        background-color: #007bff;
        color: white;
    }

    .action-btn.primary:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
    }

    .action-btn.primary:active {
        background-color: #004085;
        transform: translateY(0);
    }

    .action-btn.secondary {
        background-color: #6c757d;
        color: white;
    }

    .action-btn.secondary:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
    }

    .action-btn.secondary:active {
        background-color: #495057;
        transform: translateY(0);
    }

    /* Amélioration des liens */
    a {
        color: #007bff;
        text-decoration: none;
        transition: color 0.3s;
    }

    a:hover {
        color: #0056b3;
    }

    /* Amélioration des icônes */
    .icon {
        display: inline-block;
        width: 1.2em;
        height: 1.2em;
        margin-right: 0.5em;
        vertical-align: middle;
        fill: currentColor;
    }

    /* Amélioration des listes */
    ul, ol {
        margin: 0 0 1rem 1.5rem;
    }

    li {
        margin-bottom: 0.5rem;
    }

    /* Amélioration des citations */
    blockquote {
        margin: 0 0 1rem 1.5rem;
        padding-left: 1rem;
        border-left: 4px solid #007bff;
        color: #495057;
    }

    /* Amélioration des tableaux responsives */
    @media (max-width: 768px) {
        .results-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .results-table th, .results-table td {
            white-space: nowrap;
        }
    }

    /* Force la couleur pour les décisions spécifiques */
    .result-value.échoué {
        color: #721c24 !important;
        font-weight: bold;
    }

    .result-value.validé {
        color: #155724 !important;
        font-weight: bold;
    }

    /* Forcer l'utilisation de toute la largeur */
    body {
        margin: 0;
        padding: 0;
    }

    .min-h-screen {
        width: 100vw;
        max-width: 100vw;
        overflow-x: auto;
    }

    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    /* Styles pour les icônes de statut ECUE */
    .ecue-status-icon {
        display: inline-block;
        width: 16px;
        height: 16px;
        margin-right: 8px;
        font-size: 12px;
        text-align: center;
        line-height: 16px;
        border-radius: 50%;
        font-weight: bold;
    }

    .ecue-status-icon.valide {
        background-color: #28a745;
        color: white;
    }

    .ecue-status-icon.non-valide {
        background-color: #dc3545;
        color: white;
    }

    .ecue-status-icon.valide:before {
        content: "✓";
    }

    .ecue-status-icon.non-valide:before {
        content: "✗";
    }

    /* Alternative avec Unicode symbols */
    .ecue-icon-check {
        color: #28a745;
        font-weight: bold;
        margin-right: 6px;
    }

    .ecue-icon-cross {
        color: #dc3545;
        font-weight: bold;
        margin-right: 6px;
    }
</style>
@endsection


@section('content')
    <div class="min-h-screen bg-gray-50">
        @include('frontend.menu1.eneam.evaluation.components.log-info', [
            'titre' => 'Résultats de la délibération',
            'etudiant' => $etudiant,
        ])

        <div class="container-fluid py-5">
            <div class="main-container">
                @if(isset($etudiant) && isset($notes) && $notes->count() > 0)
                    <!-- Informations de l'étudiant -->
                    <div class="student-info">
                        @php
                            // Extraire les données du premier enregistrement de notes
                            $notesData = $notes->first() ? json_decode($notes->first()->notes, true) : null;

                            // Extraire les données globales
                            $globalData = $notesData['global'] ?? [];
                            $moyenne = $globalData['moyenne_annuelle'] ?? 'N/A';
                            $decision = $globalData['decision'] ?? 'En attente';
                            $creditsValides = $globalData['nbre_credits_valide'] ?? '0/0';
                            $pourcentageCredits = $globalData['pourcentage_credit_valide'] ?? '0%';
                            $ueValide = $globalData['nbre_ue_valide'] ?? '0/0';
                            $ueCumule = $globalData['nbre_ue_cumule'] ?? '0/0';
                            $creditsCumules = $globalData['nbre_credits_cumules'] ?? '0/0';
                            $ueAReprendre = $globalData['nbre_ue_a_reprendre'] ?? 0;
                            $gradeEcts = $globalData['grade_ects'] ?? 'N/A';

                            $decisionClass = '';
                            $decision_upper = strtoupper($decision);
                            if (in_array($decision_upper, ['REDOUBLE', 'RÉORIENTÉ', 'REORIENTE', 'ÉCHOUÉ', 'REFUSÉ', 'NON VALIDÉ', 'ECHOUE'])) {
                                $decisionClass = 'échoué';
                            } else {
                                $decisionClass = 'validé';
                            }
                        @endphp

                        <div class="row">
                            <div class="col-lg-12 mt-2">
                                <h4 class="mb-3 mt-2" style="color: #2c3e50; font-weight: 600;">Synthèse des résultats</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="result-item">
                                            <span class="result-label">UE validées </span>
                                            <span class="result-value">{{ $ueValide }}</span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">Crédits validés </span>
                                            <span class="result-value">{{ $creditsValides }} ({{ is_numeric($pourcentageCredits) ? $pourcentageCredits.'%' : $pourcentageCredits }})</span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">UE cumulées</span>
                                            <span class="result-value">{{ $ueCumule }}</span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">Crédits cumulés</span>
                                            <span class="result-value">{{ $creditsCumules }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="result-item">
                                            <span class="result-label">UE(s) à reprendre</span>
                                            <span class="result-value">{{ $ueAReprendre }}</span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">Moyenne annuelle</span>
                                            <span class="result-value"><strong>{{ is_numeric($moyenne) ? number_format($moyenne, 2) : $moyenne }}/20</strong></span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">Grade ECTS</span>
                                            <span class="result-value">{{ $gradeEcts }}</span>
                                        </div>
                                        <div class="result-item">
                                            <span class="result-label">Décision</span>
                                            <span class="result-value {{ $decisionClass }}">{{ strtoupper($decision) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Résultats par semestre -->
                    <div class="row mb-4">
                        <div class="col-12 section-title">
                            @php
                                $semestresCount = isset($notesData['semestres']) ? count($notesData['semestres']) : 0;
                            @endphp
                            @if($semestresCount === 1)
                                <h3>Résultats détaillés - {{ array_values($notesData['semestres'])[0]['nom'] ?? 'Semestre' }}</h3>
                            @else
                                <h3>Résultats détaillés par semestre</h3>
                            @endif
                        </div>
                    </div>

                    @if($notesData && isset($notesData['semestres']) && count($notesData['semestres']) > 0)
                        @php
                            // Regrouper les semestres par année académique
                            $annees = [];
                            if ($notesData && isset($notesData['semestres'])) {
                                foreach ($notesData['semestres'] as $semestre) {
                                    $anneeNom = $semestre['annee'] ?? ($deliberation->annee->nom ?? 'Année inconnue');
                                    $annees[$anneeNom][] = $semestre;
                                }
                            }
                            $anneeEnCours = $deliberation->annee->nom ?? null;
                            $currentYear = (int)date('Y');
                            $previousYear = $currentYear - 1;
                            $expectedAcademicYear = $previousYear . '-' . $currentYear;
                            $normalize = function($str) {
                                $str = preg_replace('/[‐‑‒–—−]/u', '-', $str);
                                $str = preg_replace('/\s*-\s*/', '-', $str);
                                return strtolower(trim($str));
                            };
                            foreach (array_keys($annees) as $an) {
                                if ($normalize($an) === strtolower($expectedAcademicYear)) {
                                    $anneeEnCours = $an;
                                    break;
                                }
                            }
                            $anneeIndex = 0;
                        @endphp

                        @if(count($annees) > 0)
                            @foreach($annees as $anneeNom => $semestres)
                                @php
                                    $isCurrentYear = ($normalize($anneeNom) === $normalize($anneeEnCours));
                                @endphp
                                <div class="accordion mb-4 annee-accordion"> <!-- Suppression de mx-md-3 -->
                                    <div class="accordion-header" onclick="toggleYearAccordion({{ $anneeIndex }})">
                                        <div class="accordion-title">Année académique : {{ $anneeNom }}</div>
                                        <div class="accordion-toggle{{ $isCurrentYear ? ' active' : '' }}">&#9662;</div>
                                    </div>
                                    <div class="accordion-content year-content{{ $isCurrentYear ? ' active' : '' }}" id="year-accordion-{{ $anneeIndex }}">
                                        <div class="py-3 px-3"> <!-- Ajout de px-3 pour le padding horizontal -->
                                            @foreach($semestres as $sIndex => $semestre)
                                                @php $isCurrentSemestre = $isCurrentYear; @endphp
                                                <div class="accordion mb-3 semestre-accordion">
                                                    <div class="accordion-header " onclick="toggleSemesterAccordion({{ $anneeIndex }}, {{ $sIndex }})">
                                                        <div class="accordion-title">{{ $semestre['nom'] }}</div>
                                                        <div class="accordion-toggle{{ $isCurrentSemestre ? ' active' : '' }}">&#9656;</div>
                                                    </div>
                                                    <div class="accordion-content semester-content{{ $isCurrentSemestre ? ' active' : '' }}" id="semester-accordion-{{ $anneeIndex }}-{{ $sIndex }}">
                                                        <div class="p-4">
                                                            @foreach($semestre['ues'] as $ueNom => $ue)
                                                                @php
                                                                    $ueIdSuffix = $anneeIndex . '-' . $sIndex . '-' . $loop->index;
                                                                    $moyenneUe = (float)($ue['moy'] ?? 0);
                                                                    // CORRECTION: Le seuil de validation d'une UE est 12, pas 10.
                                                                    $isValidated = $moyenneUe >= 12;

                                                                    // La logique pour la couleur de fond est déjà correcte.
                                                                    $ueClass = $moyenneUe < 12 ? 'ue-failed' : 'ue-passed';
                                                                @endphp
                                                                <div class="accordion ue-accordion mb-2">
                                                                    <div class="accordion-header ue-header" onclick="toggleUeAccordion('{{ $ueIdSuffix }}')">
                                                                        <div class="accordion-title">{{ $ueNom }}</div>
                                                                        <div class="ue-moyenne-preview {{ $ueClass }}">
                                                                            <strong>Moyenne : {{ is_numeric($moyenneUe) ? number_format($moyenneUe, 2) : $moyenneUe }}</strong>
                                                                        </div>
                                                                        <div class="accordion-toggle">&#9656;</div>
                                                                    </div>
                                                                    <div class="accordion-content ue-content" id="ue-accordion-{{ $ueIdSuffix }}">
                                                                        <div class="ue-details">
                                                                            @if(!empty($ue['ecues']))
                                                                                <ul class="ecue-list">
                                                                                    @foreach($ue['ecues'] as $ecueNom => $ecueNote)
                                                                                        @php
                                                                                            $noteClass = ($ecueNote === '-' || $ecueNote === '' || is_null($ecueNote)) ? 'note-absent' : '';
                                                                                            $displayNote = ($ecueNote === '-' || $ecueNote === '' || is_null($ecueNote)) ? '-' : (is_numeric($ecueNote) ? number_format($ecueNote, 2) : $ecueNote);

                                                                                            // Nouvelle logique: montrer les icônes si moyenne UE < 12 ET si ce n'est pas une délibération finale.
                                                                                            $isFinale = str_contains(mb_strtolower($deliberation->nom), 'finale');
                                                                                            $showStatusIcon = $moyenneUe < 12 && is_numeric($ecueNote) && !$isFinale;
                                                                                            $ecueValide = $showStatusIcon && (float)$ecueNote >= 12;
                                                                                        @endphp
                                                                                        <li class="ecue-item">
                                                                                            <span class="ecue-name">
                                                                                                @if($showStatusIcon)
                                                                                                    <span class="ecue-status-icon {{ $ecueValide ? 'valide' : 'non-valide' }}"></span>
                                                                                                @endif
                                                                                                {{ $ecueNom }}
                                                                                            </span>
                                                                                            <span class="ecue-note {{ $noteClass }}">{{ $displayNote }}</span>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @else
                                                                                <p class="text-muted">Aucun détail d'ECUE disponible.</p>
                                                                            @endif

                                                                            <div class="ue-moyenne-display">
                                                                                <span class="status-label {{ $isValidated ? 'validé' : 'échoué' }}">
                                                                                    {{ $isValidated ? 'VALIDÉ' : 'NON VALIDÉ' }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @php $anneeIndex++; @endphp
                            @endforeach

                        @else
                            <div class="alert alert-info"> <!-- Suppression de mx-md-3 -->
                            <h4 class="alert-heading">Résultats en cours de traitement</h4>
                            <p>Les résultats pour cette délibération sont en cours de traitement ou ne sont pas encore publiés. Veuillez repasser ultérieurement.</p>
                            <hr>
                            <p class="mb-0">Si vous pensez qu'il s'agit d'une erreur, veuillez contacter l'administration.</p>
                        </div>
                        @endif


                    @else
                        <div class="alert alert-info"> <!-- Suppression de mx-md-3 -->
                            <h4 class="alert-heading">Résultats en cours de traitement</h4>
                            <p>Les résultats pour cette délibération sont en cours de traitement ou ne sont pas encore publiés. Veuillez repasser ultérieurement.</p>
                            <hr>
                            <p class="mb-0">Si vous pensez qu'il s'agit d'une erreur, veuillez contacter l'administration.</p>
                        </div>
                    @endif
                @else
                    <div class="alert alert-warning"> <!-- Suppression de mx-md-3 -->
                        <h4 class="alert-heading">Données non disponibles</h4>
                        <p>Aucune information d'étudiant n'a été trouvée ou les résultats ne sont pas encore publiés. Veuillez vérifier votre matricule et réessayer.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function toggleAccordion(index) {
        const accordionContent = document.getElementById('accordion-' + index);

        // Vérifier si l'élément existe (seulement pour l'affichage multi-semestre)
        if (!accordionContent) return;

        const accordion = accordionContent.parentElement;
        const accordionToggle = accordion.querySelector('.accordion-toggle');

        // Fermer tous les autres accordéons si vous le souhaitez
        // const allAccordions = document.querySelectorAll('.accordion-content');
        // allAccordions.forEach(acc => {
        //     if (acc.id !== 'accordion-' + index && acc.classList.contains('active')) {
        //         acc.classList.remove('active');
        //         acc.parentElement.querySelector('.accordion-toggle').classList.remove('active');
        //     }
        // });

        // Basculer l'état de l'accordéon cliqué
        if (accordionContent.classList.contains('active')) {
            accordionContent.classList.remove('active');
            accordionToggle.classList.remove('active');
        } else {
            accordionContent.classList.add('active');
            accordionToggle.classList.add('active');

            // Défilement doux vers l'accordéon après l'ouverture
            setTimeout(() => {
                accordion.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 300);
        }
    }

    function toggleYearAccordion(index) {
        const content = document.getElementById('year-accordion-' + index);
        const header = content.previousElementSibling;
        if (content.classList.contains('active')) {
            content.classList.remove('active');
            header.querySelector('.accordion-toggle').classList.remove('active');
        } else {
            // Fermer tous les autres accordéons d'année
            document.querySelectorAll('.year-content').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.annee-accordion .accordion-toggle').forEach(t => t.classList.remove('active'));
            content.classList.add('active');
            header.querySelector('.accordion-toggle').classList.add('active');
        }
    }

    function toggleSemesterAccordion(anneeIdx, semIdx) {
        const content = document.getElementById('semester-accordion-' + anneeIdx + '-' + semIdx);
        const header = content.previousElementSibling;
        if (content.classList.contains('active')) {
            content.classList.remove('active');
            header.querySelector('.accordion-toggle').classList.remove('active');
        } else {
            // Fermer les autres semestres de la même année
            document.querySelectorAll('#year-accordion-' + anneeIdx + ' .semester-content').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('#year-accordion-' + anneeIdx + ' .semestre-accordion .accordion-toggle').forEach(t => t.classList.remove('active'));
            content.classList.add('active');
            header.querySelector('.accordion-toggle').classList.add('active');
        }
    }

    function toggleUeAccordion(suffix) {
        const content = document.getElementById('ue-accordion-' + suffix);
        if (!content) return;

        const header = content.previousElementSibling;
        const toggleIcon = header.querySelector('.accordion-toggle');

        if (content.classList.contains('active')) {
            content.classList.remove('active');
            if (toggleIcon) toggleIcon.classList.remove('active');
        } else {
            // MODIFICATION: Ne plus fermer automatiquement les autres accordéons UE
            // Cette section a été commentée pour permettre l'ouverture multiple
            /*
            const parentSemester = content.closest('.semester-content');
            if (parentSemester) {
                parentSemester.querySelectorAll('.ue-content.active').forEach(activeContent => {
                    const activeHeader = activeContent.previousElementSibling;
                    const activeIcon = activeHeader.querySelector('.accordion-toggle');
                    activeContent.classList.remove('active');
                    if (activeIcon) activeIcon.classList.remove('active');
                });
            }
            */

            content.classList.add('active');
            if (toggleIcon) toggleIcon.classList.add('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Fonction de normalisation JS (comme côté PHP)
        function normalizeAcademicYear(str) {
            return str.replace(/[‐‑‒–��−]/g, '-')
                      .replace(/\s*-\s*/g, '-')
                      .trim().toLowerCase();
        }
        // Ouvrir par défaut l'année en cours et ses deux semestres
        @if($anneeEnCours)
            const anneeEnCoursNorm = normalizeAcademicYear(@json($anneeEnCours));
            document.querySelectorAll('.annee-accordion').forEach((acc, idx) => {
                const titre = acc.querySelector('.accordion-title').textContent.replace('Année académique :', '').trim();
                if (normalizeAcademicYear(titre) === anneeEnCoursNorm) {
                    // N'ouvrir que si ce n'est pas déjà ouvert
                    const yearContent = acc.querySelector('.year-content');
                    if (!yearContent.classList.contains('active')) {
                        toggleYearAccordion(idx);
                    }
                    // Ouvrir tous les semestres de l'année en cours si pas déjà ouverts
                    const semestres = acc.querySelectorAll('.semestre-accordion');
                    semestres.forEach((sem, sidx) => {
                        const semContent = sem.querySelector('.semester-content');
                        if (!semContent.classList.contains('active')) {
                            toggleSemesterAccordion(idx, sidx);
                        }
                    });
                }
            });
        @endif
        // Fonction pour améliorer l'affichage des notes vides ou nulles
        const tableCells = document.querySelectorAll('td');
        tableCells.forEach(cell => {
            if (cell.textContent.trim() === '' || cell.textContent.trim() === 'null') {
                cell.textContent = '-';
                cell.style.color = '#6c757d';
                cell.style.fontStyle = 'italic';
            }
        });
    });
</script>
@endsection


