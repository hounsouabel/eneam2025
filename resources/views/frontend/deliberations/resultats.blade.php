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
        transition: max-height 0.4s ease;
    }
    
    .accordion-content.active {
        max-height: 500px; /* Assez grand pour contenir le contenu */
    }
    
    .accordion-toggle {
        font-size: 1.2em;
        transition: transform 0.3s;
    }
    
    .accordion-toggle.active {
        transform: rotate(180deg);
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
    }

    .result-label {
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <!-- Version simplifiée pour vérifier l'affichage -->
    @if(isset($etudiantInfo))
        <!-- Informations de l'étudiant -->
        <div class="student-info">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nom et prénom:</strong> {{ $etudiantInfo['nom'] }}</p>
                    <p><strong>Matricule:</strong> {{ $etudiantInfo['matricule'] }}</p>
                    <p><strong>Filière:</strong> {{ $etudiantInfo['filiere'] }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Niveau:</strong> {{ $etudiantInfo['niveau'] }}</p>
                    <p><strong>Année académique:</strong> {{ $etudiantInfo['annee_academique'] }}</p>
                    <p><strong>Moyenne générale:</strong> <strong>{{ $etudiantInfo['moyenne_generale'] }}</strong></p>
                </div>
            </div>
            <div class="text-center mt-3">
                <span class="decision passed">{{ $etudiantInfo['decision'] }}</span>
            </div>
        </div>

        <!-- Résultats par semestre -->
        <div class="row mb-4">
            <div class="col-12">
                <h3>Résultats détaillés par semestre</h3>
            </div>
        </div>

        @if(isset($semestres) && count($semestres) > 0)
            @foreach($semestres as $semestre)
                <div class="accordion mb-4">
                    <div class="accordion-header" onclick="toggleAccordion({{ $loop->index }})">
                        <div class="accordion-title">{{ $semestre['nom'] }}</div>
                        <div class="accordion-toggle">&#9662;</div>
                    </div>
                    <div class="accordion-content" id="accordion-{{ $loop->index }}">
                        <div class="p-3">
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
                                    @foreach($semestre['ues'] as $ue)
                                        @php 
                                            $rowCount = count($ue['ecues']);
                                            $isValidated = $ue['moyenne'] >= 10;
                                        @endphp
                                        
                                        @foreach($ue['ecues'] as $index => $ecue)
                                            <tr>
                                                @if($index === 0)
                                                    <td rowspan="{{ $rowCount }}">{{ $ue['nom'] }}</td>
                                                    <td rowspan="{{ $rowCount }}" class="text-center">{{ $ue['credits'] }}</td>
                                                @endif
                                                <td>{{ $ecue['nom'] }}</td>
                                                <td class="text-center">{{ $ecue['note'] }}</td>
                                                
                                                @if($index === 0)
                                                    <td rowspan="{{ $rowCount }}" class="text-center">
                                                        <strong>{{ $ue['moyenne'] }}</strong>
                                                    </td>
                                                    <td rowspan="{{ $rowCount }}" class="text-center {{ $isValidated ? 'validé' : 'échoué' }}">
                                                        {{ $isValidated ? 'VALIDÉ' : 'NON VALIDÉ' }}
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
            
            <!-- Résumé global -->
            <div class="global-results">
                <h3>Résultats Globaux</h3>
                <div class="result-item">
                    <div class="result-label">Crédits validés:</div>
                    <div>{{ $etudiantInfo['credits_valides'] }}</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Pourcentage de crédits validés:</div>
                    <div>{{ $etudiantInfo['pourcentage_credits'] }}%</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Moyenne générale:</div>
                    <div>{{ $etudiantInfo['moyenne_generale'] }}/20</div>
                </div>
                <div class="result-item">
                    <div class="result-label">Décision finale:</div>
                    <div class="validé">{{ $etudiantInfo['decision'] }}</div>
                </div>
            </div>
        @else
            <div class="alert alert-info">Aucun résultat de semestre trouvé pour cet étudiant.</div>
        @endif
    @else
        <div class="alert alert-warning">
            <h4 class="alert-heading">Données non disponibles</h4>
            <p>Aucune information d'étudiant n'a été trouvée. Veuillez vérifier votre matricule et réessayer.</p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function toggleAccordion(index) {
        const accordionContent = document.getElementById('accordion-' + index);
        const accordion = accordionContent.parentElement;
        const accordionToggle = accordion.querySelector('.accordion-toggle');
        
        if (accordionContent.classList.contains('active')) {
            accordionContent.classList.remove('active');
            accordionToggle.classList.remove('active');
        } else {
            accordionContent.classList.add('active');
            accordionToggle.classList.add('active');
        }
    }
    
    // Ouvrir le premier accordéon par défaut
    document.addEventListener('DOMContentLoaded', function() {
        if (document.querySelector('.accordion')) {
            toggleAccordion(0);
        }
    });
</script>
@endsection
