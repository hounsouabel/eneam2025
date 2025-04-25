@extends('layouts.master')

@section('title')
    Gestion des départements
@endsection

@section('css')

    <link   href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link   href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />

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
            {{$titlepage ?? "Liste"}}
        @endslot
    @endcomponent


    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des departements
                    </div>
                    <div class="">
                        <a href="{{ route('departements.create') }}" type="button" class="btn btn-secondary">
                            Créer un département
                        </a>
                    </div>
                </div>
                <div class="card-body">
                </div>
            </div>
        </div>
        <!-- end col -->
    </div>

@endsection

@section('script')

    <script  src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script  src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script  src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.js"></script>

@endsection