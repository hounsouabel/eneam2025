@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des Cahiers
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Gestion des Cahiers' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Cahiers' }}
    @endslot
    @slot('route')
    {{ route('cahiers.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Création' }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Créer un Cahier
                    </div>
                </div>
                <div class="card-body">

                    {{-- Formulaire de création --}}
                    <form id="cahier-form" action="{{ route('cahiers.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <!-- Informations de base -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="card-title">Informations de base</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="date" class="form-label">
                                            Date <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="date"
                                            class="form-control @error('date') is-invalid @enderror" id="date"
                                            placeholder="Sélectionnez la date">
                                        @error('date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="heure_debut" class="form-label">
                                            Heure de début <span class="text-danger">*</span>
                                        </label>
                                        <input type="time" name="heure_debut"
                                            class="form-control @error('heure_debut') is-invalid @enderror"
                                            id="heure_debut">
                                        @error('heure_debut')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="heure_fin" class="form-label">
                                            Heure de fin <span class="text-danger">*</span>
                                        </label>
                                        <input type="time" name="heure_fin"
                                            class="form-control @error('heure_fin') is-invalid @enderror" id="heure_fin">
                                        @error('heure_fin')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="duree" class="form-label">
                                            Durée (en heures) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="duree" step="0.1"
                                            class="form-control @error('duree') is-invalid @enderror" id="duree"
                                            placeholder="Entrez la durée">
                                        @error('duree')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="libelles" class="form-label">
                                            Libellés <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="libelles"
                                            class="form-control @error('libelles') is-invalid @enderror" id="libelles"
                                            rows="3" placeholder="Entrez les libellés"></textarea>
                                        @error('libelles')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="mt-4 text-end">
                            <button type="button" class="btn btn-light me-2"
                                onclick="window.location='{{ route('cahiers.index') }}'">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer le Cahier</button>
                        </div> --}}
                    </form>

                </div>

                {{-- Boutons hors du form --}}

                <div class="card-footer">

                    <div class="row">

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('cahiers.index') }}" type="button"
                                class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                style="height: 40px;">

                                <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler

                            </a>


                            <button type="submit" form="cahier-form"
                                class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                style="height: 40px;">

                                <i class="ri-save-line label-icon align-middle fs-2"></i>

                                <span class="text-btn">Enregistrer</span>

                            </button>

                        </div>

                    </div>

                </div>


            </div>


        </div>

    </div>

@endsection