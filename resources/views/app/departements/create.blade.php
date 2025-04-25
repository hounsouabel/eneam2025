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
            <form action="{{ route('departements.store') }}" method="POST" enctype="multipart/form-data">
                <div class="card-body">

                    @include('app.departements.form')

                </div>
                <div class="card-footer">

                    <div class="row">
                        <div class="">
                            <div class="">
                                <a href="{{ route('departements.index')  }}" type="button" class="btn  btn-info">
                                    <i class="ri-arrow-left-line label-icon"></i> Annuler
                                </a>

                                <button type="submit" class="btn float-end btn-success">
                                    <i class="ri-save-line label-icon align-middle"></i>
                                    <span class="text-btn"> Enregistrer </span>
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