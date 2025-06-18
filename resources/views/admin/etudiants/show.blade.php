@extends('layouts.master')
@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)


@section('title')
    Détails de l'étudiant
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Détails de l'étudiant
        @endslot
        @slot('li_1')
            Administration
        @endslot
        @slot('route')
            {{ route('admin.etudiants.index') }}
        @endslot
        @slot('subtitle')
            Détails
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Informations sur l'étudiant</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">Nom</th>
                                        <td>{{ $etudiant->nom }}</td>
                                    </tr>
                                    <tr>
                                        <th>Prénoms</th>
                                        <td>{{ $etudiant->prenoms }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $etudiant->email ?: 'Non spécifié' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Téléphone</th>
                                        <td>{{ $etudiant->telephone ?: 'Non spécifié' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Date de naissance</th>
                                        <td>{{ $etudiant->date_naissance ? date('d/m/Y', strtotime($etudiant->date_naissance)) : 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Lieu de naissance</th>
                                        <td>{{ $etudiant->lieu_naissance ?: 'Non spécifié' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">Sexe</th>
                                        <td>{{ $etudiant->sexe ?: 'Non spécifié' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nationalité</th>
                                        <td>{{ $etudiant->nationalite ?: 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Année d'étude</th>
                                        <td>{{ $etudiant->annee_etude ?: 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Classe</th>
                                        <td>{{ $etudiant->classe ? $etudiant->classe->nom : 'Non assignée' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Date de validation</th>
                                        <td>{{ $etudiant->date_validation ? date('d/m/Y', strtotime($etudiant->date_validation)) : 'Non spécifiée' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('admin.etudiants.index') }}" class="btn btn-light">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> Retour à la liste
                        </a>
                        <div>
                            <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" class="btn btn-primary">
                                <i class="ri-pencil-line align-bottom me-1"></i> Modifier
                            </a>
                            <form action="{{ route('admin.etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                    <i class="ri-delete-bin-line align-bottom me-1"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
