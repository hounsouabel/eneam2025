@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Création un cours
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{$titlepage ?? "Création un cours"}}
    @endslot
    @slot('li_1')
    {{ $title ?? "Cours" }}
    @endslot
    @slot('route')
    {{ route('cours.index') }}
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
                        Créer un nouveau cours
                    </div>
                </div>
                <form id="cours-form" action="{{ route('cours.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @include('admin.cours.form')
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="d-flex justify-content-between">

                                <a href="{{ route('cours.index') }}" type="button"
                                    class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>

                                <button type="submit" form="cours-form"
                                    class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-save-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn">Créer</span>
                                </button>

                            </div>
                        </div>
                    </div>
                </form>

            </div>

        </div>
    </div>
@endsection