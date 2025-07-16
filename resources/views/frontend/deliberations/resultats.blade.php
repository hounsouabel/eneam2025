@extends('frontend.front-layout')


@section('styles')
<style>

        .haut {
            margin-block-start: 6rem;
        }

    /* Amélioration du conteneur principal */
    .main-container {

        margin: 0 auto;
        padding: 0 20px;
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
        border-radius: 8px; /* Augmentation du border-radius */
        margin: 0 15px 20px 15px; /* Marges horizontales ajoutées */
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08); /* Ombre subtile */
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
        margin: 0 15px 30px 15px;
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
        margin: 0 15px; /* Marges horizontales ajoutées */
    }

    .single-semester-display h4 {
        color: #495057;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    /* Amélioration des titres de section */
    .section-title {
        margin: 0 15px 20px 15px; /* Marges horizontales pour les titres */
    }

    /* Responsive pour petits écrans */
    @media (max-width: 768px) {
        .main-container {
            padding: 0 10px;
        }

        .accordion, .student-info, .global-results, .single-semester-display {
            margin-left: 5px;
            margin-right: 5px;
        }

        .table-container {
            margin: 15px 10px;
        }

        .section-title {
            margin-left: 5px;
            margin-right: 5px;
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
    }

    .ue-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out;
    }

    .ue-content.active {
        max-height: 500px; /* Adjust as needed */
        transition: max-height 0.4s ease-in;
    }

    .ue-header .accordion-toggle {
        transition: transform 0.3s ease;
    }

    .ue-header .accordion-toggle.active {
        transform: rotate(90deg);
    }
</style>
@endsection


@section('content')
    <div class="min-h-screen bg-gray-50">

        @include('frontend.menu1.eneam.evaluation.components.log-info', [
            'titre' => 'Résultats de la délibération',
            'etudiant' => $etudiant,
        ])

        <div class="container py-5">
    <div class="main-container">
        @if(isset($etudiant) && isset($notes) && $notes->count() > 0)
            <!-- Informations de l'étudiant -->
            <div class="student-info mx-md-3">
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
                    if (in_array(strtoupper($decision), ['ADMIS', 'VALIDÉ', 'PASSE', 'ADMISE'])) {
                        $decisionClass = 'validé';
                    } elseif (in_array(strtoupper($decision), ['REDOUBLE', 'ÉCHOUÉ', 'REFUSÉ', 'NON VALIDÉ', 'ECHOUE'])) {
                        $decisionClass = 'échoué';
                    }
                @endphp

                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="mb-3" style="color: #2c3e50; font-weight: 600;">Synthèse des résultats</h4>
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
                                    <span class="result-label">UE à reprendre</span>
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
                        <div class="accordion mb-4 annee-accordion mx-md-3">
                            <div class="accordion-header" onclick="toggleYearAccordion({{ $anneeIndex }})">
                                <div class="accordion-title">Année académique : {{ $anneeNom }}</div>
                                <div class="accordion-toggle{{ $isCurrentYear ? ' active' : '' }}">&#9662;</div>
                            </div>
                            <div class="accordion-content year-content{{ $isCurrentYear ? ' active' : '' }}" id="year-accordion-{{ $anneeIndex }}">
                                <div class="py-3">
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
                                                            $isValidated = $moyenneUe >= 10;

                                                            // Nouvelle logique pour la couleur de fond
                                                            $ueClass = $moyenneUe < 12 ? 'ue-failed' : 'ue-passed';
                                                        @endphp
                                                        <div class="accordion ue-accordion mb-2">
                                                            <div class="accordion-header ue-header" onclick="toggleUeAccordion('{{ $ueIdSuffix }}')">
                                                                <div class="accordion-title">{{ $ueNom }}</div>
                                                                <div class="ue-moyenne-preview {{ $ueClass }}">
                                                                    <strong>Moyenne : {{ number_format($moyenneUe, 2) }}</strong>
                                                                </div>
                                                                <div class="accordion-toggle">&#9656;</div>
                                                            </div>
                                                            <div class="accordion-content ue-content" id="ue-accordion-{{ $ueIdSuffix }}">
                                                                <div class="ue-details p-3">
                                                                    <ul class="list-unstyled">
                                                                        @if(!empty($ue['ecues']))
                                                                            @foreach($ue['ecues'] as $ecueNom => $ecueNote)
                                                                                <li class="d-flex justify-content-between py-1 border-bottom">
                                                                                    <span>{{ $ecueNom }}:</span>
                                                                                    <span class="fw-bold">{{ $ecueNote }}</span>
                                                                                </li>
                                                                            @endforeach
                                                                        @else
                                                                            <li>Aucun détail d'ECUE disponible.</li>
                                                                        @endif
                                                                    </ul>
                                                                    <div class="text-end mt-2">
                                                                        <strong class="{{ $isValidated ? 'validé' : 'échoué' }}">
                                                                            {{ $isValidated ? 'VALIDÉ' : 'NON VALIDÉ' }}
                                                                        </strong>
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
                @endif


            @else
                <div class="alert alert-info mx-md-3">
                    <h4 class="alert-heading">Résultats en cours de traitement</h4>
                    <p>Les résultats pour cette délibération sont en cours de traitement ou ne sont pas encore publiés. Veuillez repasser ultérieurement.</p>
                    <hr>
                    <p class="mb-0">Si vous pensez qu'il s'agit d'une erreur, veuillez contacter l'administration.</p>
                </div>
            @endif
        @else
            <div class="alert alert-warning mx-md-3">
                <h4 class="alert-heading">Données non disponibles</h4>
                <p>Aucune information d'étudiant n'a été trouvée ou les résultats ne sont pas encore publiés. Veuillez vérifier votre matricule et réessayer.</p>
            </div>
        @endif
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
            // This part is optional: close other UE accordions in the same semester
            const parentSemester = content.closest('.semester-content');
            if (parentSemester) {
                parentSemester.querySelectorAll('.ue-content.active').forEach(activeContent => {
                    const activeHeader = activeContent.previousElementSibling;
                    const activeIcon = activeHeader.querySelector('.accordion-toggle');
                    activeContent.classList.remove('active');
                    if (activeIcon) activeIcon.classList.remove('active');
                });
            }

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

