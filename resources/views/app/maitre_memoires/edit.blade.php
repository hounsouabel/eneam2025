@extends('layouts.master')

@section('title')
    Gestion des Binômes
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des Binômes" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Binômes" }}
    @endslot
    @slot('route')
        {{ route('maitre_memoires.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Modification" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Modifier un Binôme
                </div>
            </div>
            <div class="card-body">
                <!-- Messages d'erreur -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="binome-form" action="{{ route('maitre_memoires.update', $binome->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="etudiant1_id" class="form-label"><i class="fas fa-user me-2"></i>Étudiant 1</label>
                        <select name="etudiant1_id" id="etudiant1_id" class="form-control" required>
                            <option value="">Sélectionner un étudiant</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('etudiant1_id', $binome->etudiant1_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="etudiant2_id" class="form-label"><i class="fas fa-user me-2"></i>Étudiant 2 (optionnel)</label>
                        <select name="etudiant2_id" id="etudiant2_id" class="form-control">
                            <option value="">Aucun</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('etudiant2_id', $binome->etudiant2_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="maitre_memoire_attribue_id" class="form-label"><i class="fas fa-chalkboard-teacher me-2"></i>Maître de Mémoire (optionnel)</label>
                        <select name="maitre_memoire_attribue_id" id="maitre_memoire_attribue_id" class="form-control">
                            <option value="">Non attribué</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('maitre_memoire_attribue_id', $binome->maitre_memoire_attribue_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="statut_attribution" class="form-label"><i class="fas fa-tag me-2"></i>Statut</label>
                        <select name="statut_attribution" id="statut_attribution" class="form-control" required>
                            <option value="en attente" {{ old('statut_attribution', $binome->statut_attribution) == 'en attente' ? 'selected' : '' }}>En attente</option>
                            <option value="attribué" {{ old('statut_attribution', $binome->statut_attribution) == 'attribué' ? 'selected' : '' }}>Attribué</option>
                            <option value="réassigné" {{ old('statut_attribution', $binome->statut_attribution) == 'réassigné' ? 'selected' : '' }}>Réassigné</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('maitre_memoires.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>
                        <button type="submit" form="binome-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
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