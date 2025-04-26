@extends('layouts.master')

@section('title')
    Gestion des départements
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des départements" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Départements" }}
    @endslot
    @slot('route')
        {{ route('departements.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Édition" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <!-- Formulaire d'édition -->
            <form action="{{ route('departements.update', $departement->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Méthode PUT pour l'édition -->

                <div class="card-body">
                    <div class="card-title mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                        <hr class="flex-grow-1 m-0">
                        <span class="px-3">Mettre à jour un département</span>
                        <hr class="flex-grow-1 m-0">
                    </div>

                    <!-- Formulaire pré-rempli avec le composant -->
                    @include('app.departements.form', ['departement' => $departement])
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('departements.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>                                

                                <button type="submit" class="btn btn-warning d-flex justify-content-center align-items-center gap-2" style="height: 40px;">
                                    <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn"> Mettre à jour </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
