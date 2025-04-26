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
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom du département</th>
                            <th width="20px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>IG</td>
                            <td>Informatique de Gestion</td>
                            <td>
                                <div class="btn-group rounded-0" role="group">
                                    <div style="margin-right: 5px;">
                                        <a
                                        href=" "
                                        data-toggle="tooltip" data-placement="top" title="Modifier"
                                        class="btn rounded-0 btn-sm btn-warning remove-item-btn">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                    </div>
                                    <button
                                        data-action="Suppression" data-action-type="question" data-action-text="Voulez-vous vraiment supprimer cette tâche ?" hx-trigger="confirmed" hx-on:click="confirmTaskDone(event, 'Voulez-vous vraiment supprimer cet produit ?')" hx-delete=""
                                       data-toggle="tooltip" data-placement="top" title="Supprimer"
                                       class="btn rounded-0 btn-sm btn-danger remove-item-btn">
                                        <i class="ri-delete-bin-2-line "></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end col -->
    </div>

@endsection

@section('script')

<script    src="https://code.jquery.com/jquery-3.6.0.min.js"
integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script    src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script    src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script    src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script    src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script    src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script    src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script    src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script    src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script    src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script    src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>

@endsection