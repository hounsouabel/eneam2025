@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des filières
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des filières" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Filières" }}
    @endslot
    @slot('route')
        {{ route('filieres.index') }}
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
                    Modifier une filière
                </div>
            </div>
            <!-- Formulaire d'édition -->
            <form action="{{ route('filieres.update', $filiere->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Méthode PUT pour l'édition -->

                <div class="card-body">

                    <!-- Champ pour le nom de la filière -->
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la filière <span class="text-danger">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom', $filiere->nom) }}" class="form-control @error('nom') is-invalid @enderror" id="nom" placeholder="Entrez le nom de la filière" required>
                        @error('nom')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Champ pour le code de la filière -->
                    <div class="mb-3">
                        <label for="code" class="form-label">Code de la filière</label>
                        <input type="text" name="code" value="{{ old('code', $filiere->code) }}" class="form-control @error('code') is-invalid @enderror" id="code" placeholder="Entrez le code de la filière">
                        @error('code')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Champ pour le département -->
                    <div class="mb-3">
                        <label for="departement_id" class="form-label">Département <span class="text-danger">*</span></label>
                        <select name="departement_id" id="departement_id" class="form-control @error('departement_id') is-invalid @enderror" required>
                            <option value="" disabled>Sélectionnez un département</option>
                            @foreach ($departements as $departement)
                                <option value="{{ $departement->id }}" {{ old('departement_id', $filiere->departement_id) == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('filieres.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                            </a>

                            <button type="submit" class="btn btn-warning d-flex justify-content-center align-items-center gap-2" style="height: 40px;">
                                <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                <span class="text-btn"> Mettre à jour </span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection