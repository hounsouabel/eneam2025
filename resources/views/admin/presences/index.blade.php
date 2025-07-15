@php
    $layout = (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? 'layouts.master'
        : 'layouts.master-other';
@endphp
@extends($layout)

@section('title', 'Gestion de suivi des présences')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title', $titlepage ?? 'Gestion de suivi des présences')
        @slot('li_1', $title ?? 'Présences')
        @slot('route', route('presences.index'))
        @slot('subtitle', $titlepage ?? 'Liste')
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">Liste des présences</div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('presences.index') }}">
    <div class="row gx-2 gy-3 align-items-end">

        <div class="col-md-2">
            <label for="date" class="form-label">Date</label>
            <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>

        <div class="col-md-2">
            <label for="classe_id" class="form-label">Classe</label>
            <select name="classe_id" id="classe_id" class="form-select">
                <option value="">-- Toutes --</option>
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

        <div class="col-md-2">
            <label for="ecue_id" class="form-label">Matière (ECUE)</label>
            <select name="ecue_id" id="ecue_id" class="form-select">
                <option value="">-- Toutes --</option>
                @foreach($ecues as $ecue)
                    <option value="{{ $ecue->id }}" {{ request('ecue_id') == $ecue->id ? 'selected' : '' }}>
                        {{ $ecue->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Statut comme labels --}}
        <div class="col-md-4">
            <label class="col-md-2">Statut</label>
            @php $status = request('status'); @endphp
            <div class="d-flex flex-wrap gap-2">

                <input type="radio" class="btn-check" name="status" id="statut_tous" value="" {{ $status === null || $status === '' ? 'checked' : '' }}>
                <label class="btn btn-sm btn-outline-primary" for="statut_tous">Tous</label>

                <input type="radio" class="btn-check" name="status" id="statut_present" value="present" {{ $status === 'present' ? 'checked' : '' }}>
                <label class="btn btn-sm btn-outline-success" for="statut_present">Présent</label>

                <input type="radio" class="btn-check" name="status" id="statut_retard" value="retard" {{ $status === 'retard' ? 'checked' : '' }}>
                <label class="btn btn-sm btn-outline-warning text-dark" for="statut_retard">Retard</label>

                <input type="radio" class="btn-check" name="status" id="statut_absent" value="absent" {{ $status === 'absent' ? 'checked' : '' }}>
                <label class="btn btn-sm btn-outline-danger" for="statut_absent">Absent</label>

                <input type="radio" class="btn-check" name="status" id="statut_attente" value="en attente" {{ $status === 'en attente' ? 'checked' : '' }}>
                <label class="btn btn-sm btn-outline-secondary" for="statut_attente">En attente</label>
            </div>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>

    </div>

    {{-- Actions secondaires --}}
    <div class="row mt-3">
        <div class="col-md-6">
            <a href="{{ route('qrCode.form') }}" class="btn btn-info me-2">
                <i class="ri-qr-code-line me-1"></i> Générer QR Code
            </a>
            <a href="{{ route('presences.exportCSV') }}?{{ http_build_query(request()->query()) }}" class="btn btn-success">
                <i class="ri-download-line me-1"></i> Télécharger CSV
            </a>
        </div>
    </div>
</form>


                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle mt-3" style="width:100%">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Étudiant</th>
                                <th>Cours</th>
                                <th>Classe</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presences as $presence)
                                <tr>
                                    <td>{{ $presence->etudiant->matricule ?? 'N/A' }}</td>
                                    <td>{{ ($presence->etudiant->nom ?? '') . ' ' . ($presence->etudiant->prenoms ?? '') }}</td>
                                    <td>{{ $presence->ecue->nom ?? 'N/A' }}</td>
                                    <td>{{ $presence->etudiant->classe->nom ?? 'N/A' }}</td>
                                    <td>{{ $presence->date_presence->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @switch($presence->status)
                                            @case('present')
                                                <span class="badge bg-success">Présent</span>
                                                @break

                                            @case('retard')
                                                <span class="badge bg-warning text-dark">Retard</span>
                                                @break

                                            @case('absent')
                                                <span class="badge bg-danger">Absent</span>
                                                @break

                                            @case('en attente')
                                            @default
                                                <span class="badge bg-secondary">En attente</span>
                                        @endswitch
                                    </td>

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
