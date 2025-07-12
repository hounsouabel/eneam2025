@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des mémoires
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{$titlepage ?? "Gestion des mémoires"}}
    @endslot
    @slot('li_1')
    {{ $title ?? "Mémoires" }}
    @endslot
    @slot('route')
    {{ route('memoires.index') }}
    @endslot
    @slot('subtitle')
    {{$titlepage ?? "Création"}}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Ajouter un mémoire
                    </div>
                </div>
                <div class="card-body">

                    {{-- Formulaire de création --}}
                    <form id="memoire-form" action="{{ route('memoires.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @include('app.memoires.form')
                    </form>

                </div>

                {{-- Boutons hors du form --}}
                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">

                            <a href="{{ route('memoires.index') }}" type="button"
                                class="btn btn-secondary d-flex align-items-center justify-content-center gap-2"
                                style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-3"></i> Annuler
                            </a>

                            <button type="submit" form="memoire-form"
                                class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                style="height: 40px;">
                                <i class="ri-save-line label-icon align-middle fs-3"></i>
                                <span class="text-btn">Enregistrer</span>
                            </button>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection