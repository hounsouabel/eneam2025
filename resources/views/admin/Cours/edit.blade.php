@extends('layouts.master')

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
                <form action="{{ route('cours.update', $filiere->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Méthode PUT pour l'édition -->

                    <div class="card-body">

                        <div class="form-group col-lg-6 mb-3">
                            <label for="classe_id">Classe</label>
                            <select name="classe_id" class="form-control" required>
                                <option value=""> Choisir une classe </option>
                                @foreach ($classes as $classe)
                                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                        {{ $classe->nom ?? 'Classe ' . $classe->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classe_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="semestre">Semestre</label>
                            <input type="number" name="semestre" class="form-control" required>
                            @error('semestre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="ue_id">Unité d'Enseignement (UE)</label>
                            <select name="ue_id" class="form-control" required>
                                <option value=""> Choisir une UE </option>
                                @foreach ($ues as $ue)
                                    <option value="{{ $ue->id }}">{{ $ue->code ?? 'UE ' . $ue->id }}</option>
                                @endforeach
                            </select>
                            @error('ue_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="credit">Crédit</label>
                            <input type="number" name="credit" class="form-control" required>
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="ecue1">ECUE 1</label>
                            <select name="ecue1" class="form-control">
                                <option value=""> Choisir un ECUE </option>
                                @foreach ($ecues as $ecue)
                                    <option value="{{ $ecue->id }}">{{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}</option>
                                @endforeach
                            </select>
                            @error('ecue_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="code_ecue1">Code ECUE 1</label>
                            <input type="text" name="code_ecue1" class="form-control">
                            @error('code_ecue1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-12 mb-3">
                            <label for="heure_theorique1">Heures théoriques 1</label>
                            <input type="number" name="heure_theorique1"
                                value="{{ old('heure_theorique1', $filiere->heure_theorique1) }}"
                                class="form-control @error('heure_theorique1') is-invalid @enderror">
                            @error('heure_theorique1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="ecue2">ECUE 2</label>
                            <select name="ecue2" class="form-control">
                                <option value="">Choisir un ECUE </option>
                                @foreach ($ecues as $ecue)
                                    <option value="{{ $ecue->id }}">{{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}</option>
                                @endforeach
                            </select>
                            @error('ecue2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-6 mb-3">
                            <label for="code_ecue2">Code ECUE 2</label>
                            <input type="text" name="code_ecue2" value="{{ old('code_ecue2', $filiere->code_ecue2) }}"
                                class="form-control @error('code_ecue2') is-invalid @enderror">
                            @error('code_ecue2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-lg-12 mb-3">
                            <label for="heure_theorique2">Heures théoriques 2</label>
                            <input type="number" name="heure_theorique2"
                                value="{{ old('heure_theorique2', $filiere->heure_theorique2) }}"
                                class="form-control @error('heure_theorique2') is-invalid @enderror">
                            @error('heure_theorique2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Champ pour le nom de la filière -->
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de la filière <span class="text-danger">*</span></label>
                            <input type="text" name="nom" value="{{ old('nom', $filiere->nom) }}"
                                class="form-control @error('nom') is-invalid @enderror" id="nom"
                                placeholder="Entrez le nom de la filière" required>
                            @error('nom')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Champ pour le code de la filière -->
                        <div class="mb-3">
                            <label for="code" class="form-label">Code de la filière</label>
                            <input type="text" name="code" value="{{ old('code', $filiere->code) }}"
                                class="form-control @error('code') is-invalid @enderror" id="code"
                                placeholder="Entrez le code de la filière">
                            @error('code')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Champ pour le département -->
                        <div class="mb-3">
                            <label for="departement_id" class="form-label">Département <span
                                    class="text-danger">*</span></label>
                            <select name="departement_id" id="departement_id"
                                class="form-control @error('departement_id') is-invalid @enderror" required>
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
                                <a href="{{ route('cours.index') }}" type="button"
                                    class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>

                                <button type="submit"
                                    class="btn btn-warning d-flex justify-content-center align-items-center gap-2"
                                    style="height: 40px;">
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