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
                        <div class="col-md-3 mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="classe_id" class="form-label">Classe</label>
                            <select name="classe_id" id="classe_id" class="form-select">
                                <option value="">-- Toutes les classes --</option>
                                @foreach($filieres as $filiere)
                                    <optgroup label="{{ $filiere->libelle }}">
                                        @foreach($filiere->classes ?? [] as $classe)
                                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="cours_id" class="form-label">Cours</label>
                            <select name="cours_id" id="cours_id" class="form-select">
                                <option value="">-- Tous les cours --</option>
                                @foreach($cours as $cour)
                                    <option value="{{ $cour->id }}" {{ request('cours_id') == $cour->id ? 'selected' : '' }}>
                                        {{ $cour->ue->libelle ?? 'N/A' }} - {{ $cour->enseignant->name ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                        </div>
                    </div>
                    
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <a href="{{ route('presences.exportCSV', ['date' => request('date'), 'classe_id' => request('classe_id'), 'cours_id' => request('cours_id')]) }}" class="btn btn-success">
                                <i class="ri-file-download-line me-1"></i> Télécharger CSV
                            </a>
                            <a href="{{ route('qrCode.form') }}" class="btn btn-info ms-2">
                                <i class="ri-qr-code-line me-1"></i> Générer QR Code
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Tableau des présences -->
                <div class="table-responsive mt-4">
                    <table id="presences-table" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Étudiant</th>
                                <th>Cours</th>
                                <th>Classe</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presences as $presence)
                            <tr>
                                <td>{{ $presence->id }}</td>
                                <td>{{ $presence->user->name ?? 'N/A' }}</td>
                                <td>{{ $presence->cour->ue->libelle ?? 'N/A' }}</td>
                                <td>{{ $presence->user->classe->nom ?? 'Aucune classe' }}</td>
                                <td>{{ $presence->date_presence->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($presence->status == 'present')
                                        <span class="badge bg-success">Présent</span>
                                    @elseif($presence->status == 'absent')
                                        <span class="badge bg-danger">Absent</span>
                                    @elseif($presence->status == 'retard')
                                        <span class="badge bg-warning">Retard</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $presence->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('presences.show', $presence->id) }}" class="btn btn-sm btn-info">
                                            <i class="ri-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('presences.edit', $presence->id) }}" class="btn btn-sm btn-primary">
                                            <i class="ri-pencil-fill"></i>
                                        </a>
                                        <a href="{{ route('presences.qrCode', $presence->id) }}" class="btn btn-sm btn-dark" title="Générer QR Code">
                                            <i class="ri-qr-code-line"></i>
                                        </a>
                                        <form action="{{ route('presences.destroy', $presence->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette présence?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="ri-delete-bin-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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

<script>
    $(document).ready(function() {
        $('#presences-table').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            searching: true,
            pageLength: 10,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json'
            }
        });
    });
</script>
@endsection