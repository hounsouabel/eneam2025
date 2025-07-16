@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des sessions de soutenance
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? "Gestion sessions de soutenance" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Sessions de soutenance" }}
    @endslot
    @slot('route')
    {{ route('sessions_soutenance.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? "Liste" }}
    @endslot
    @endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Créer une session de soutenance
                </div>
            </div>
            <div class="card-body">

                {{-- Formulaire de création --}}
                <form id="session-form" action="{{ route('sessions_soutenance.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('app.sessions_soutenance.form')
                </form>

            </div>

            {{-- Boutons hors du form --}}
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('salles.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="session-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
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
