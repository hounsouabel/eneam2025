@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Délibération - Résultats
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url('{{ asset('images/img_bolore2.jpg') }}');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

@section('title')
  Résultats
@endsection

@section('links')
@endsection

@section('styles')
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-bottom: 10px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px 12px;
        text-align: left;
    }
    th {
        background-color: #2c3e50;
        color: white;
    }
    .validé {
        color: green;
        font-weight: bold;
    }
    .échoué {
        color: red;
        font-weight: bold;
    }
    
    /* Styles pour accordéons */
    .accordion {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        margin-bottom: 10px;
        overflow: hidden;
    }
    
    .accordion-header {
        padding: 15px;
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
        max-height: 2000px; /* Augmentation significative pour accommoder de grands tableaux */
        transition: max-height 0.8s ease-in;
    }
    
    /* Ajouter un conteneur avec défilement pour les grands tableaux */
    .table-container {
        max-height: 600px; /* Hauteur maximale du conteneur de tableau */
        overflow-y: auto;
        margin-bottom: 15px;
        position: relative; /* Pour le positionnement des éléments internes */
    }
    
    /* Rendre le tableau plus lisible */
    .table-container table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    
    /* Fixer l'en-tête du tableau pendant le défilement */
    .table-container thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #2c3e50;
    }
    
    /* Ajouter une ombre subtile à l'en-tête fixe pour améliorer la lisibilité */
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
    
    /* Améliorer l'indicateur de défilement */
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
    
    .student-info {
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .student-info p {
        margin-bottom: 10px;
    }
    
    .student-info .decision {
        font-size: 1.2em;
        font-weight: bold;
        margin-top: 10px;
        padding: 8px 15px;
        display: inline-block;
        border-radius: 5px;
    }
    
    .student-info .decision.passed {
        background-color: #d4edda;
        color: #155724;
    }
    
    .student-info .decision.failed {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .student-info .decision.pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .global-results {
        margin-top: 30px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }

    .global-results h3 {
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .result-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #dee2e6;
    }

    .result-item:last-child {
        border-bottom: none;
    }    .result-label {
        font-weight: bold;
    }

    /* Styles pour l'affichage direct (un seul semestre) */
    .single-semester-display {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .single-semester-display h4 {
        color: #495057;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    @if(isset($etudiant) && isset($notes) && $notes->count() > 0)
        <!-- Informations de l'étudiant -->
        <div class="student-info">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nom et prénom:</strong> {{ $etudiant->nom }} {{ $etudiant->prenoms }}</p>
                    <p><strong>Matricule:</strong> {{ $etudiant->matricule }}</p>
                    <p><strong>Filière:</strong> {{ $etudiant->classe->filiere->nom ?? 'Non spécifié' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Niveau:</strong> {{ $etudiant->classe->nom ?? 'Non spécifié' }}</p>
                    <p><strong>Année académique:</strong> {{ $deliberation->annee->nom ?? 'Non spécifié' }}</p>
                    @php
                        // Extraire les données du premier enregistrement de notes
                        $notesData = $notes->first() ? json_decode($notes->first()->notes, true) : null;
                        
                        // Extraire les données globales
                        $globalData = $notesData['global'] ?? [];
                        $moyenne = $globalData['moyenne_annuelle'] ?? 'N/A';
                        $decision = $globalData['decision'] ?? 'En attente';
                        $creditsValides = $globalData['nbre_credits_valide'] ?? 0;
                        $pourcentageCredits = $globalData['pourcentage_credit_valide'] ?? 0;
                    @endphp
                    <p><strong>Moyenne générale:</strong> <strong>{{ $moyenne }}/20</strong></p>
                </div>
            </div>
            <div class="text-center mt-3">
                <span class="decision {{ $decision === 'ADMIS' ? 'passed' : ($decision === 'NON VALIDÉ' ? 'failed' : 'pending') }}">
                    {{ $decision }}
                </span>
            </div>
        </div>        <!-- Résultats par semestre -->
        <div class="row mb-4">
            <div class="col-12">
                @php
                    $semestresCount = isset($notesData['semestres']) ? count($notesData['semestres']) : 0;
                @endphp
                @if($semestresCount === 1)
                    <h3>Résultats détaillés - {{ array_values($notesData['semestres'])[0]['nom'] ?? 'Semestre' }}</h3>
                @else
                    <h3>Résultats détaillés par semestre</h3>
                @endif
            </div>
        </div>        @if($notesData && isset($notesData['semestres']) && count($notesData['semestres']) > 0)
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
                    <div class="accordion mb-4 annee-accordion">
                        <div class="accordion-header" onclick="toggleYearAccordion({{ $anneeIndex }})">
                            <div class="accordion-title">Année académique : {{ $anneeNom }}</div>
                            <div class="accordion-toggle{{ $isCurrentYear ? ' active' : '' }}">&#9662;</div>
                        </div>
                        <div class="accordion-content year-content{{ $isCurrentYear ? ' active' : '' }}" id="year-accordion-{{ $anneeIndex }}">
                            @foreach($semestres as $sIndex => $semestre)
                                @php $isCurrentSemestre = $isCurrentYear; @endphp
                                <div class="accordion mb-3 semestre-accordion">
                                    <div class="accordion-header" onclick="toggleSemesterAccordion({{ $anneeIndex }}, {{ $sIndex }})">
                                        <div class="accordion-title">{{ $semestre['nom'] }}</div>
                                        <div class="accordion-toggle{{ $isCurrentSemestre ? ' active' : '' }}">&#9656;</div>
                                    </div>
                                    <div class="accordion-content semester-content{{ $isCurrentSemestre ? ' active' : '' }}" id="semester-accordion-{{ $anneeIndex }}-{{ $sIndex }}">
                                        <div class="p-3">
                                            <div class="table-container">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Unité d'Enseignement</th>
                                                            <th>Crédits</th>
                                                            <th>Matière (ECUE)</th>
                                                            <th>Note</th>
                                                            <th>Moyenne UE</th>
                                                            <th>Validation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($semestre['ues'] as $ueNom => $ue)
                                                            @php 
                                                                $credits = preg_match('/\((\d+)cr\)/', $ueNom, $matches) ? $matches[1] : '';
                                                                $rowCount = count($ue['ecues'] ?? []);
                                                                $moyenneUe = $ue['moy'] ?? 0;
                                                                $isValidated = $moyenneUe >= 10;
                                                            @endphp
                                                            @if($rowCount > 0)
                                                                @foreach($ue['ecues'] as $ecueNom => $ecueNote)
                                                                    <tr>
                                                                        @if($loop->first)
                                                                            <td rowspan="{{ $rowCount }}">{{ $ueNom }}</td>
                                                                            <td rowspan="{{ $rowCount }}" class="text-center">{{ $credits }}</td>
                                                                        @endif
                                                                        <td>{{ $ecueNom }}</td>
                                                                        <td class="text-center">{{ $ecueNote }}</td>
                                                                        @if($loop->first)
                                                                            <td rowspan="{{ $rowCount }}" class="text-center">
                                                                                <strong>{{ $moyenneUe }}</strong>
                                                                            </td>
                                                                            <td rowspan="{{ $rowCount }}" class="text-center {{ $isValidated ? 'validé' : 'échoué' }}">
                                                                                {{ $isValidated ? 'VALIDÉ' : 'NON VALIDÉ' }}
                                                                            </td>
                                                                        @endif
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @php $anneeIndex++; @endphp
                @endforeach
            @endif
            
            <!-- Résumé global -->
            <div class="global-results">
                <h3>Résultats Globaux</h3>
                <div class="result-item">
                    <div class="result-label">Crédits validés:</div>
                    <div>{{ $creditsValides }}</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Pourcentage de crédits validés:</div>
                    <div>{{ $pourcentageCredits }}%</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Moyenne générale:</div>
                    <div>{{ $moyenne }}/20</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Décision finale:</div>
                    <div class="{{ $decision === 'ADMIS' ? 'validé' : 'échoué' }}">{{ $decision }}</div>
                </div>
            </div>        @else
            <div class="alert alert-info">
                <h4 class="alert-heading">Résultats en cours de traitement</h4>
                <p>Les résultats pour cette délibération sont en cours de traitement ou ne sont pas encore publiés. Veuillez repasser ultérieurement.</p>
                <hr>
                <p class="mb-0">Si vous pensez qu'il s'agit d'une erreur, veuillez contacter l'administration.</p>
            </div>
        @endif
    @else
        <div class="alert alert-warning">
            <h4 class="alert-heading">Données non disponibles</h4>
            <p>Aucune information d'étudiant n'a été trouvée ou les résultats ne sont pas encore publiés. Veuillez vérifier votre matricule et réessayer.</p>
        </div>
    @endif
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
    
    document.addEventListener('DOMContentLoaded', function() {
        // Fonction de normalisation JS (comme côté PHP)
        function normalizeAcademicYear(str) {
            return str.replace(/[‐‑‒–—−]/g, '-')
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
