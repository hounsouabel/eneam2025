@extends('layouts.master')

@section('title')
    Gestion des évaluations
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Gestion des évaluations' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Évaluations' }}
        @endslot
        @slot('route')
            {{ route('evaluations.index') }}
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
                        Créer une évaluation
                    </div>
                </div>
                <div class="card-body">

                    {{-- Formulaire de création --}}
                    <form id="salle-form" action="{{ route('salles.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Basic Information Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="card-title">Informations de base</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="titre" class="form-label">
                                            Titre de l'évaluation <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="titre"
                                            value="hey yall"
                                            class="form-control @error('titre') is-invalid @enderror" id="titre"
                                            placeholder="Entrez le titre de l'évaluation">
                                        @error('titre')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="description" class="form-label">
                                            Description <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                            rows="3" placeholder="Décrivez cette évaluation"></textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="cour" class="form-label">
                                            Cours concerné <span class="text-danger">*</span>
                                        </label>
                                        <select name="cour_id" id="cour"
                                            class="form-control @error('cour_id') is-invalid @enderror" data-choices
                                            data-choices-search-true>
                                            <option value="" selected disabled>Sélectionner un cours</option>
                                            @foreach ($cours as $cour)
                                                {{-- TODO: Afficher nom de cours + nom de prof --}}
                                                <option value="{{ $cour->id }}">{{ $cour->id }}</option>
                                            @endforeach
                                        </select>
                                        @error('cour_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Questions Section -->
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Questions d'évaluation</h4>
                            </div>
                            <div class="card-body">
                                @if (count($defauts) > 0)
                                    @foreach ($defauts as $index => $defaut)
                                        <div class="question-card mb-4 border rounded p-3">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="mb-0">{{ $defaut->question->intitule }}</h5>
                                                @if ($defaut->question->obligatoire)
                                                    <span class="badge bg-danger">Obligatoire</span>
                                                @endif
                                            </div>

                                            <input type="hidden" name="questions[{{ $index }}][id]"
                                                value="{{ $defaut->question->id }}">

                                            <div class="question-content">
                                                <p class="text-muted small mb-2">
                                                    Type de question: {{ $defaut->question->type->nom }}
                                                </p>

                                                @if ($defaut->question->type_id === 2 && !empty($defaut->question->choices))
                                                    <div class="p-0 border-0 card-header bg-soft-light">
                                                        <div class="row g-0 text-center">
                                                            @foreach ($defaut->question->choices as $choice)
                                                                <div class="col-6 col-sm-4">
                                                                    <div
                                                                        class="p-3 border border-dashed border-start-0 {{ $loop->last ? 'border-end-0' : '' }}">
                                                                        <h5 class="mb-1">{{ $choice->valeur }}</h5>
                                                                        <p class="mb-0 text-muted">Choix
                                                                            {{ $loop->iteration }}</p>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="alert alert-info">
                                        Aucune question n'a été définie pour cette évaluation.
                                    </div>
                                @endif
                            </div>
                        </div>

                    {{--
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-light me-2">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer l'évaluation</button>
                        </div>
                    --}}
                    </form>


                </div>

                {{-- Boutons hors du form --}}
                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">

                            <a href="{{ route('evaluations.index') }}" type="button"
                                class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                            </a>

                            <button type="submit" form="salle-form"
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
