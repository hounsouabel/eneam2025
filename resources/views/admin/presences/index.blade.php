@extends('layouts.master')

@section('title')
    Gestion des présences
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des présences" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Présences" }}
    @endslot
    @slot('route')
        {{ route('presences.index') }}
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
                    Liste des présences
                </div>
            </div>
            <div class="card-body">
                <!-- Formulaire de filtrage -->
                <form method="GET" action="{{ route('presences.index') }}">
                    <div class="row">
                        <a href="{{ route('presences.exportCSV', ['date' => request('date'), 'classe_id' => request('classe_id')]) }}" class="btn btn-success mb-3">
                            Télécharger CSV
                        </a>
                        <!-- Ajouter le bouton de génération du QR code -->
                        <a href="{{ route('qrCode.form') }}" class="btn btn-info mb-3 ms-2">
                            Générer QR Code
                        </a>                          
                        <div class="col-md-4 mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="classe_id" class="form-label">Filière</label>
                            <select name="classe_id" id="classe_id" class="form-select">
                                <option value="">-- Choisir la filière --</option>
                                @foreach($filieres as $filiere)
                                    <option value="{{ $filiere->id }}" {{ request('classe_id') == $filiere->id ? 'selected' : '' }}>
                                        {{ $filiere->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                        </div>
                    </div>
                    
                </form>

                <!-- Tableau des présences -->
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle mt-3" style="width:100%">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Cours</th>
                            <th>Classe</th>
                            <th>Date</th>
                            <th>Présent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presences as $presence)
                        <tr>
                            <td>{{ $presence->user->name ?? 'N/A' }}</td>
                            <td>{{ $presence->cour->ue->libelle ?? 'N/A' }}</td>
                            <td>{{ $presence->user->classe->libelle ?? 'Aucune classe' }}</td>
                            <td>{{ $presence->date_presence->format('d/m/Y') }}</td>
                            <td>{{ $presence->est_validee ? '✔️' : '❌' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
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
