@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des Cours
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? "Gestion des Cours" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Cours" }}
    @endslot
    @slot('route')
    {{ route('cours.index') }}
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
                        Modifier un cours
                    </div>
                </div>
        
                <form action="{{ route('cours.update', $cour->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-6 mb-3">
                                <label for="classe_id">Classe</label>
                                <select name="classe_id" class="form-control" required>
                                    <option value=""> Choisir une classe </option>
                                    @foreach ($classes as $classe)
                                        <option value="{{ $classe->id }}" {{ old('classe_id', $cour->classe_id) == $classe->id ? 'selected' : '' }}>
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
                                <input type="number" name="semestre" class="form-control"
                                    value="{{ old('semestre', $cour->semestre) }}" required>
                                @error('semestre')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 mb-3">
                                <label for="ue_id">Unité d'Enseignement (UE)</label>
                                <select name="ue_id" class="form-control" required>
                                    <option value=""> Choisir une UE </option>
                                    @foreach ($ues as $ue)
                                        <option value="{{ $ue->id }}" {{ old('ue_id', $cour->ue_id) == $ue->id ? 'selected' : '' }}> {{ $ue->code ?? 'UE ' . $ue->id }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ue_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-lg-6 mb-3">
                                <label for="credit">Crédit</label>
                                <input type="number" name="credit" value="{{ old('credit', $cour->credit) }}"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 mb-3">
                                <label for="ecue1">ECUE 1</label>
                                <select name="ecue1" class="form-control">
                                    <option value=""> Choisir un ECUE </option>
                                    @foreach ($ecues as $ecue)
                                        <option value="{{ $ecue->id }}" {{ old('ecue1', $cour->ecue1) == $ecue->id ? 'selected' : '' }}> {{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ecue_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-lg-6 mb-3">
                                <label for="code_ecue1">Code ECUE 1</label>
                                <input type="text" name="code_ecue1" value="{{ old('code_ecue1', $cour->code_ecue1) }}"
                                    class="form-control @error('code_ecue1') is-invalid @enderror">
                                @error('code_ecue1')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-lg-12 mb-3">
                            <label for="heure_theorique1">Heures théoriques 1</label>
                            <input type="number" name="heure_theorique1"
                                value="{{ old('heure_theorique1', $cour->heure_theorique1) }}"
                                class="form-control @error('heure_theorique1') is-invalid @enderror">
                            @error('heure_theorique1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 mb-3">
                                <label for="ecue2">ECUE 2</label>
                                <select name="ecue2" class="form-control">
                                    <option value="">Choisir un ECUE </option>
                                    @foreach ($ecues as $ecue)
                                        <option value="{{ $ecue->id }}" {{ old('ecue2', $cour->ecue2) == $ecue->id ? 'selected' : '' }}>{{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}</option>
                                    @endforeach
                                </select>
                                @error('ecue2')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-lg-6 mb-3">
                                <label for="code_ecue2">Code ECUE 2</label>
                                <input type="text" name="code_ecue2" value="{{ old('code_ecue2', $cour->code_ecue2) }}"
                                    class="form-control @error('code_ecue2') is-invalid @enderror">
                                @error('code_ecue2')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-lg-12 mb-3">
                            <label for="heure_theorique2">Heures théoriques 2</label>
                            <input type="number" name="heure_theorique2"
                                value="{{ old('heure_theorique2', $cour->heure_theorique2) }}"
                                class="form-control @error('heure_theorique2') is-invalid @enderror">
                            @error('heure_theorique2')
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