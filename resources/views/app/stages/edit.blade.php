@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des stages
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des stages" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Stages" }}
    @endslot
    @slot('route')
        {{ route('stages.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Édition" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Détails de stage
                </div>
            </div>
            <!-- Tableau de données -->
            <div class="card-body"><div class="table-responsive">
                <table class="table table-bordered text-uppercase">
                    <tbody>
                        <tr>
                            <th class="fw-bold text-muted" style="width: 20%;">Etudiant</th>
                            <td>{{ $stage->etudiant->nom }} {{ $stage->etudiant->prenom }}</td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Classe</th>
                            <td>{{ $stage->etudiant->classe->nom }}</td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Entreprise</th>
                            <td>{{ $stage->entreprise->nom }} <span class="text-lowercase text-black-50 fst-italic ">({{$stage->entreprise->adresse}})</span></td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Service de stage</th>
                            <td>{{ $stage->service }}</td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Maitre de stage</th>
                            <td>{{ $stage->maitre_stage }} <span class="fst-italic text-black-50">( {{ $stage->contact_maitre_stage }} )</span></td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Date de début</th>
                            <td>{{ $stage->date_debut->locale('fr')->isoFormat('D MMMM YYYY') }}</td>
                        </tr>
                        <tr>
                            <th class="fw-bold text-muted">Date de fin</th>
                            <td>{{ $stage->date_fin->locale('fr')->isoFormat('D MMMM YYYY') }}</td>
                        </tr>
                        <!-- Ajoutez d'autres détails ici -->
                    </tbody>
                </table>
            </div></div>
            <!-- Formulaire d'édition -->
            {{-- <form action="{{ route('stages.update', $stage->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Méthode PUT pour l'édition -->

                <div class="card-body">

                    <!-- Formulaire pré-rempli avec le composant -->
                    @include('app.stages.form', ['stage' => $stage])
                </div>

                
            </form> --}}
            <div class="card-footer">
                <div class="row">
                    <div class="">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('stages.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-2"></i> Retour
                            </a>                                

                            <!--button type="submit" class="btn btn-warning d-flex justify-content-center align-items-center gap-2" style="height: 40px;">
                                <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                <span class="text-btn"> Mettre à jour </span>
                            </button -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
