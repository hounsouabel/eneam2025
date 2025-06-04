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
        {{ $titlepage ?? "Détails" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Détails du Binôme
                </div>
            </div>
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user me-2"></i>Étudiant 1 : {{ $binome->etudiant1->name ?? 'N/A' }}</h5>
                <p class="card-text"><strong><i class="fas fa-user me-2"></i>Étudiant 2 :</strong> {{ $binome->etudiant2 ? $binome->etudiant2->name : 'Aucun' }}</p>
                <p class="card-text"><strong><i class="fas fa-tag me-2"></i>Statut :</strong> {{ $binome->statut_attribution }}</p>
                <p class="card-text"><strong><i class="fas fa-chalkboard-teacher me-2"></i>Maître de Mémoire :</strong> {{ $binome->maitreMemoireAttribue ? $binome->maitreMemoireAttribue->name : 'Non attribué' }}</p>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('maitre_memoires.index') }}" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Retour
                        </a>
                        <a href="{{ route('maitre_memoires.edit', $binome->id) }}" class="btn btn-warning d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-edit-line label-icon fs-2"></i> Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection