@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des classes
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Gestion des classes' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Classes' }}
        @endslot
        @slot('route')
            {{ route('classes.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? 'Édition' }}
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Modifier une classe
                    </div>
                </div>
                <!-- Formulaire d'édition -->
                <form action="{{ route('classes.update', $classe->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Méthode PUT pour l'édition -->

                    <div class="card-body">

                        <!-- Formulaire pré-rempli avec le composant -->
                        @include('app.classes.form', [
                            'classe' => $classe,
                            'cycles' => $cycles,
                            'filieres' => $filieres,
                        ])
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('classes.index') }}" type="button"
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
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
