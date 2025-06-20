{{-- Formulaire de détails --}}
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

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
        {{ route('formulaires.index') }}
    @endslot
    @slot('subtitle')
        Détails
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Détails du formulaire</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Nom</th>
                        <td>{{ $formulaire->nom }}</td>
                    </tr>
                    <tr>
                        <th>Prénom</th>
                        <td>{{ $formulaire->prenom }}</td>
                    </tr>
                    <tr>
                        <th>Matricule</th>
                        <td>{{ $formulaire->matricule }}</td>
                    </tr>
                    <tr>
                        <th>Classe</th>
                        <td>{{ $formulaire->classe }}</td>
                    </tr>
                    <tr>
                        <th>Année académique</th>
                        <td>{{ $formulaire->annee }}</td>
                    </tr>
                    <tr>
                        <th>Date de délibération</th>
                        <td>{{ $formulaire->date_delibaration }}</td>
                    </tr>
                    <tr>
                        <th>Date de la demande</th>
                        <td>{{ $formulaire->date_demande }}</td>
                    </tr>
                    <tr>
                        <th>Type de réclamation</th>
                        <td>{{ $formulaire->type_reclamation }}</td>
                    </tr>
                    <tr>
                        <th>Matière</th>
                        <td>{{ $formulaire->matiere }}</td>
                    </tr>
                    <tr>
                        <th>Problème</th>
                        <td>{{ $formulaire->probleme }}</td>
                    </tr>
                    <tr>
                        <th>Décision du jury</th>
                        <td>{{ $formulaire->decision_jury }}</td>
                    </tr>
                    <tr>
                        <th>Semestre concerné</th>
                        <td>{{ $formulaire->semestre_concerne }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('formulaires.index') }}" class="btn btn-secondary">Retour</a>
                <a href="{{ route('formulaires.download', $formulaire->id) }}" class="btn btn-success">Télécharger en PDF</a>
            </div>
        </div>
    </div>
</div>
@endsection