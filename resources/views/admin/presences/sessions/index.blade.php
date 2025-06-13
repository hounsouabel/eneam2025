@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Sessions QR Code
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        Sessions de présence
    @endslot
    @slot('li_1')
        Présences
    @endslot
    @slot('route')
        {{ route('presences.index') }}
    @endslot
    @slot('subtitle')
        Sessions QR Code
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Liste des sessions QR Code
                </div>
                <div>
                    <a href="{{ route('qrCode.form') }}" class="btn btn-primary">
                        <i class="ri-qr-code-line me-1"></i> Nouvelle session QR Code
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Formulaire de filtrage -->
                <form method="GET" action="{{ route('sessions.index') }}">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="date_debut" class="form-label">Date de début</label>
                            <input type="date" id="date_debut" name="date_debut" value="{{ request('date_debut') }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_fin" class="form-label">Date de fin</label>
                            <input type="date" id="date_fin" name="date_fin" value="{{ request('date_fin') }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                        </div>
                    </div>
                </form>

                <!-- Tableau des sessions -->
                <div class="table-responsive mt-4">
                    <table id="sessions-table" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID Session</th>
                                <th>Titre</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Nombre de présences</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                            <tr>
                                <td>{{ $session->session_id }}</td>
                                <td>{{ $session->titre }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->date_debut)->format('d/m/Y H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->date_fin)->format('d/m/Y H:i') }}</td>
                                <td>{{ $session->presences_count }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('sessions.show', $session->session_id) }}" class="btn btn-sm btn-info">
                                            <i class="ri-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('sessions.export', $session->session_id) }}" class="btn btn-sm btn-success">
                                            <i class="ri-file-download-line"></i>
                                        </a>
                                        <form action="{{ route('sessions.destroy', $session->session_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette session et toutes ses présences?');">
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
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $sessions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#sessions-table').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            searching: true,
            pageLength: 15,
            paging: false,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json'
            }
        });
    });
</script>
@endsection