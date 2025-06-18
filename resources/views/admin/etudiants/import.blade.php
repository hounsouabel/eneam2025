@extends('layouts.master')
@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)


@section('title')
    Gestion des étudiants
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{$titlepage ?? "Gestion des étudiants"}}
    @endslot
    @slot('li_1')
        {{ $title ?? "Etudiants" }}
    @endslot
    @slot('route')
        {{ route('admin.etudiants.index') }}
    @endslot
    @slot('subtitle')
        {{$titlepage ?? "Importation"}}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Importer les étudiants
                </div>
            </div>
            <div class="card-body">

                {{-- Formulaire de création --}}
                <form id="departement-form" action="{{ route('admin.etudiants.import.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-lg-12">
                            <label for="nom" class="form-label">Classe <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="classe_id" required>
                                <option value="">Sélectionnez une classe</option>
                                @foreach ($classes as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 col-lg-12">
                            <label for="nom" class="form-label">Fichier <span class="text-danger">*</span> </label>
                            <input type='file' name="fichier" class="form-control" id="fichier" placeholder="" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du matricule <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="matricule" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'A'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du nom <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="nom" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'B'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du prénom <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="prenom" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'C'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne de l'email <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="email" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'D'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne de la date de naissance <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="date_naissance" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'E'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du lieu de naissance <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="lieu_naissance" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'F'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du sexe <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="sexe" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'G'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne du téléphone <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="telephone" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'H'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne de la nationalité <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="nationalite" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'I'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne de l'année d'étude <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="annee_etude" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'L'])
                            </select>
                        </div>

                        <div class="mb-3 col-lg-3">
                            <label for="code" class="form-label">Colonne de la date de validation <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="date_validation" required>
                                <option value="">Sélectionnez le numéro d'une colonne</option>
                                @include('app.etudiants.lettre', ['default' => 'R'])
                            </select>
                        </div>

                        

                        
                    </div>
                </form>

            </div>

            {{-- Boutons hors du form --}}
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('admin.etudiants.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="departement-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
                            <i class="ri-save-line label-icon align-middle fs-2"></i>
                            <span class="text-btn">Importer</span>
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
