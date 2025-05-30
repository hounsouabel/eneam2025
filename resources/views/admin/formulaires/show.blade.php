{{-- Formulaire de détails --}}
@extends('layouts.master')

@section('title')
    Détails du formulaire
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        Détails du formulaire
    @endslot
    @slot('li_1')
        Formulaires
    @endslot
    @slot('route')
        {{ route('reclamations.formulaires.index') }}
    @endslot
    @slot('subtitle')
        Détails
    @endslot
@endcomponent

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm mb-4">
            <div class="card-header text-dark" style="background-color: #e9ecef;">
                <h4 class="mb-0">Informations Générales</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>Nom :</strong> {{ $formulaire->nom }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Prénom :</strong> {{ $formulaire->prenom }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 mb-2">
                        <strong>Matricule :</strong> {{ $formulaire->matricule }}
                    </div>
                    <div class="col-md-4 mb-2">
                        <strong>Classe :</strong> {{ $formulaire->classe }}
                    </div>
                    <div class="col-md-4 mb-2">
                        <strong>Semestre :</strong> {{ $formulaire->semestre_concerne }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>Date de délibération :</strong> {{ $formulaire->date_delibaration }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Date de la demande :</strong> {{ $formulaire->date_demande }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header text-dark" style="background-color: #e9ecef;">
                <h5 class="mb-0">Réclamation</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Type de réclamation :</strong><br>
                    @php
                        $reclamationTypes = [
                            '1' => "L'effort fourni ne reflète pas la note obtenue",
                            '2' => "Ma note de TP n'a pas été prise en compte",
                            '3' => "Ma note de contrôle continu n'a pas été prise en compte",
                            '4' => "Certaines évaluations n'ont pas été prises en compte",
                            '5' => "La matière n'a pas été prise en compte",
                            '6' => "J'avais déjà validé cette matière",
                            '7' => "Mon nom est sur la liste mais mes résultats sont voilés",
                            '8' => "Mon nom n'est pas sur la liste",
                            '9' => "Autres",
                        ];
                        $types = array_map('trim', explode(',', $formulaire->type_reclamation));
                        $hasAutresText = false;
                        foreach($types as $type) {
                            if(str_starts_with($type, 'Autres:')) $hasAutresText = true;
                        }
                    @endphp
                    @foreach($types as $type)
                        @php $type = trim($type); @endphp
                        @if(str_starts_with($type, 'Autres:'))
                            <span class="badge bg-secondary mb-1">9 - Autres : {{ trim(substr($type, strlen('Autres:'))) }}</span><br>
                        @elseif($type === '9' && $hasAutresText)
                            @continue
                        @elseif(isset($reclamationTypes[$type]))
                            <span class="badge bg-primary mb-1">{{ $type }} - {{ $reclamationTypes[$type] }}</span><br>
                        @else
                            <span class="badge bg-light text-dark mb-1">{{ $type }}</span><br>
                        @endif
                    @endforeach
                </div>
                <div class="mb-3">
                    <strong>Matière :</strong> {{ $formulaire->matiere }}
                </div>
                <div class="mb-3">
                    <strong>Problème :</strong> {{ $formulaire->probleme }}
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header text-dark" style="background-color: #e9ecef;">
                <h5 class="mb-0">Quittance</h5>
            </div>
            <div class="card-body">
                @if($formulaire->quittance)
                    @php
                        $extension = strtolower(pathinfo($formulaire->quittance, PATHINFO_EXTENSION));
                        $pdfUrl = asset('storage/' . $formulaire->quittance);
                    @endphp
                    @if($extension === 'pdf')
                        <label class="block text-gray-700 mb-1">Aperçu de la quittance :</label>
                        <iframe src="{{ $pdfUrl }}" width="100%" height="400px" class="border rounded"></iframe>
                        <div>
                            <small>
                                <a href="{{ $pdfUrl }}" target="_blank">Ouvrir la quittance dans un nouvel onglet</a>
                            </small>
                        </div>
                    @else
                        <span>Seuls les fichiers PDF sont acceptés</span>
                    @endif
                @else
                    <span>Aucune quittance fournie</span>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('reclamations.formulaires.index') }}" class="btn btn-secondary">Retour</a>
            <a href="{{ route('reclamations.formulaires.download', $formulaire->id) }}" class="btn btn-success">Télécharger en PDF</a>
        </div>
    </div>
</div>
@endsection