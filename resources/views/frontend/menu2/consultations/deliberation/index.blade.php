@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   PV - Reprises - Réclamations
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
</style>
@endsection

@section('content')
@php
    // Simuler un étudiant si non défini
    if (empty($etudiant)) {
        $etudiant = [
            'nom' => 'CHANHOUN Marcella',
            'matricule' => '21A456FG',
            'filiere' => 'Informatique de Gestion',
            'niveau' => 'L3',
            'semestre' => 'S6',
            'annee_academique' => '2024-2025',
            'decision' => 'Admis',
            'moyenne_generale' => 14.25
        ];
    }
    // Simuler des UEs si non définis
    if (empty($ues)) {
        $ues = [
            [
                'nom' => 'Programmation Avancée',
                'credits' => 6,
                'moyenne' => 15.5,
                'ecues' => [
                    ['nom' => 'POO', 'note' => 16],
                    ['nom' => 'Structures de données', 'note' => 15]
                ]
            ],
            [
                'nom' => 'Bases de Données',
                'credits' => 4,
                'moyenne' => 13,
                'ecues' => [
                    ['nom' => 'SQL', 'note' => 13],
                    ['nom' => 'NoSQL', 'note' => 13]
                ]
            ]
        ];
    }
@endphp

<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">DELIBERATIONS</h3>
            <div class="w-20 h-2 md:h-4 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"></div>
        </div>

        <div class="student-info">
            <p><strong>Nom :</strong> {{ $etudiant['nom'] }}</p>
            <p><strong>Matricule :</strong> {{ $etudiant['matricule'] }}</p>
            <p><strong>Filière :</strong> {{ $etudiant['filiere'] }} | <strong>Niveau :</strong> {{ $etudiant['niveau'] }} | <strong>Semestre :</strong> {{ $etudiant['semestre'] }}</p>
            <p><strong>Année Académique :</strong> {{ $etudiant['annee_academique'] }}</p>
            
            @php
                $moyenneAffichage = '-';
                if ($etudiant['moyenne_generale'] != '-' && is_numeric($etudiant['moyenne_generale'])) {
                    $moyenneAffichage = number_format(floatval($etudiant['moyenne_generale']), 2) . '/20';
                }
            @endphp
            <p><strong>Moyenne Générale :</strong> {{ $moyenneAffichage }}</p>
            
            @php
                $decisionClass = 'pending';
                if (stripos($etudiant['decision'] ?? '', 'admis') !== false) {
                    $decisionClass = 'passed';
                } elseif (stripos($etudiant['decision'] ?? '', 'autorisé') !== false) {
                    $decisionClass = 'passed';
                } elseif (stripos($etudiant['decision'] ?? '', 'ajourné') !== false) {
                    $decisionClass = 'failed';
                } elseif (stripos($etudiant['decision'] ?? '', 'échec') !== false) {
                    $decisionClass = 'failed';
                }
            @endphp
            
            <div class="decision {{ $decisionClass }}">
                <strong>Décision :</strong> {{ $etudiant['decision'] ?? 'En cours de traitement' }}
            </div>
        </div>

        <div class="mt-6">
            @foreach ($ues as $index => $ue)
                <div class="accordion" data-index="{{ $index }}">
                    <div class="accordion-header" onclick="toggleAccordion({{ $index }})">
                        <div class="accordion-title">
                            <span>{{ $ue['nom'] }}</span>
                            @if ($ue['credits'] > 0)
                                <span class="text-gray-500">({{ $ue['credits'] }} crédits)</span>
                            @endif
                            <span class="ml-4">Moyenne : 
                                @php
                                    $moyenneUE = is_numeric($ue['moyenne']) ? number_format(floatval($ue['moyenne']), 2) : '-';
                                @endphp
                                <strong>{{ $moyenneUE }}/20</strong>
                            </span>
                        </div>
                        
                        <div class="accordion-status {{ is_numeric($ue['moyenne']) && $ue['moyenne'] >= 10 ? 'passed' : 'failed' }}">
                            {{ is_numeric($ue['moyenne']) && $ue['moyenne'] >= 10 ? 'Validée' : 'Non validée' }}
                        </div>
                        
                        <span class="accordion-toggle">&#9660;</span>
                    </div>
                    
                    <div class="accordion-content" id="accordion-{{ $index }}">
                        <table>
                            <thead>
                                <tr>
                                    <th>ECUE</th>
                                    <th width="120">Note</th>
                                    <th width="120">État</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ue['ecues'] as $ecue)
                                    <tr>
                                        <td>{{ $ecue['nom'] }}</td>
                                        <td>
                                            @php
                                                $noteEcue = is_numeric($ecue['note']) ? number_format(floatval($ecue['note']), 2) : 'N/A';
                                            @endphp
                                            {{ $noteEcue }}
                                        </td>
                                        <td>
                                            @if (is_numeric($ecue['note']) && $ecue['note'] >= 10)
                                                <span class="validé">Validé</span>
                                            @elseif (is_numeric($ecue['note']))
                                                <span class="échoué">Non validé</span>
                                            @else
                                                <span class="text-gray-500">Non disponible</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex font-Poppins my-5">
            <a href="{{ route('welcome') }}"
                class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                Retour
            </a>
        </div>
    </div>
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
