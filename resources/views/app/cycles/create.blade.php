@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des cycles
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{$titlepage ?? "Gestion des cycles"}}
    @endslot
    @slot('li_1')
        {{ $title ?? "Cycles" }}
    @endslot
    @slot('route')
        {{ route('cycles.index') }}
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
                    Créer un cycle
                </div>
            </div>
            <div class="card-body">

                {{-- Formulaire de création --}}
                <form id="cycle-form" action="{{ route('cycles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('app.cycles.form')
                </form>

            </div>

            {{-- Boutons hors du form --}}
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('cycles.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="cycle-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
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
