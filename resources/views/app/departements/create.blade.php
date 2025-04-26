@extends('layouts.master')

@section('title')
    Gestion des départements
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{$titlepage ?? "Gestion des départements"}}
    @endslot
    @slot('li_1')
        {{ $title ?? "Départements" }}
    @endslot
    @slot('route')
        {{ route('departements.index') }}
    @endslot
    @slot('subtitle')
        {{$titlepage ?? "Création"}}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">
                <div class="card-title mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                    <hr class="flex-grow-1 m-0">
                    <span class="px-3">Ajouter un nouveau département</span>
                    <hr class="flex-grow-1 m-0">
                </div>

                {{-- Formulaire de création --}}
                <form id="departement-form" action="{{ route('departements.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('app.departements.form')
                </form>

            </div>

            {{-- Boutons hors du form --}}
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('departements.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="departement-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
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
