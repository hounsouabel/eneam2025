@extends('layouts.master')

@section('title')
    Programmation des cours
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? "Programmation des cours" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Cours" }}
    @endslot
    @slot('route')
    {{ route('cours.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? "programmes" }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des cours
                    </div>
                </div>
                <div class="card-body">
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <a href="{{ route('cours.create') }}" class="btn btn-primary w-100">Créer un nouveau cours</a>
                    </div>
                    <!-- Tableau  -->
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle mt-3"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Classe</th>
                                <th>UE</th>
                                <th>Semestre</th>
                                <th>Crédit</th>
                                <th>ECUE 1</th>
                                <th>ECUE 2</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cours as $cour)
                                    <tr>
                                        <td>{{ $cour->id }}</td>
                                        <td>{{ $cour->class->nom ?? 'N/A' }}</td>
                                        <td>{{ $cour->ue->nom ?? 'N/A' }}</td>
                                        <td>{{ $cour->semestre }}</td>
                                        <td>{{ $cour->credit }}</td>
                                        <td>{{ $cour->ecue1 }}</td>
                                        <td>{{ $cour->ecue2 }}</td>
                                        <td><a href="{{ route('cours.show', $cour) }}" class="btn btn-info btn-sm">Voir</a>
                                            <a href="{{ route('cours.edit', $cour) }}" class="btn btn-warning btn-sm">Modifier</a>
                                            <form action="{{ route('cours.destroy', $cour) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Confirmer la suppression ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>
@endsection