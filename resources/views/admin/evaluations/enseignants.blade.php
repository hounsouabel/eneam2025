@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations d\'enseignements')

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    @include('components.breadcrumb', [
        'title' => $titlepage ?? "Gestion evaluations d'enseignements",
        'li_1' => $title ?? 'formulaires',
        'route' => route('evaluations.index'),
        'subtitle' => $titlepage ?? 'Liste',
    ])

    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="fw-medium text-muted mb-0">Total Enseignants</p>
                            <h2 class="mt-4 ff-secondary fw-semibold">{{ $globalStats['total_teachers'] }}</h2>
                        </div>
                        <div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-info rounded-circle fs-2">
                                    <i class="fas fa-chalkboard-user text-info"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            @php
                                $pluriel = $globalStats['teachers_with_evaluations'] > 1 ? 's' : '';
                            @endphp
                            <p class="fw-medium text-muted mb-0">Enseignant{{ $pluriel }} évalué{{ $pluriel }}</p>
                            <h2 class="mt-4 ff-secondary fw-semibold">{{ $globalStats['teachers_with_evaluations'] }}</h2>
                        </div>
                        <div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-success rounded-circle fs-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            @php
                                $pluriel = $globalStats['total_submissions'] > 1 ? 's' : '';
                            @endphp
                            <p class="fw-medium text-muted mb-0">
                                Formulaire{{ $pluriel }} remplie{{ $pluriel }}
                            </p>
                            <h2 class="mt-4 ff-secondary fw-semibold">{{ $globalStats['total_submissions'] }}</h2>
                        </div>
                        <div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-warning rounded-circle fs-2">
                                    <i class="fas fa-file-alt text-warning"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="fw-medium text-muted mb-0">Taux Participation</p>
                            <h2 class="mt-4 ff-secondary fw-semibold">
                                {{ number_format($globalStats['average_participation_rate'], 1) }}%</h2>
                        </div>
                        <div>
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-primary rounded-circle fs-2">
                                    <i class="fas fa-chart-line text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Performances des Enseignants</h5>
                    <a href="{{ route('evaluations.enseignants.download') }}" class="btn btn-secondary"> <i
                            class="mdi mdi-download"></i> Exporter PDF</a>
                </div>
                <div class="card-body">
                    <table id="example-2" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>Enseignant</th>
                                <th>Cours</th>
                                <th>Participation</th>
                                <th>Note Globale</th>
                                <th>Détails</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enseignants as $enseignant)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">{{ $enseignant->prenom }} {{ $enseignant->nom }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-sort="{{ $enseignant->cours_evaluated }}">
                                        {{ $enseignant->total_cours }} cours
                                        {{-- <div class="d-flex align-items-center gap-2"> --}}
                                        {{--     <span class="badge bg-primary rounded-pill"> --}}
                                        {{--         {{ $enseignant->cours_evaluated }}/{{ $enseignant->total_cours }} --}}
                                        {{--     </span> --}}
                                        {{--     <div class="text-muted">Cours --}}
                                        {{--         évalué{{ $enseignant->total_submissions > 1 ? 's' : '' }}</div> --}}
                                        {{-- </div> --}}
                                    </td>
                                    <td data-sort="{{ $enseignant->overall_participation_rate }}">
                                        <div class="d-flex align-items-center">
                                            <div class="progress bg-soft-primary progress-sm flex-grow-1"
                                                style="height: 6px;">
                                                <div class="progress-bar bg-{{ $enseignant->overall_participation_rate >= 66 ? 'success' : ($enseignant->overall_participation_rate >= 33 ? 'warning' : 'danger') }}"
                                                    role="progressbar"
                                                    style="width: {{ $enseignant->overall_participation_rate }}%">
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                {{ number_format($enseignant->overall_participation_rate, 2, ',', '') }}%
                                            </div>
                                        </div>
                                        <div class="text-muted text-center mt-1">
                                            {{ $enseignant->total_submissions }} / {{ $enseignant->total_students }}
                                            soumission{{ $enseignant->total_submissions > 1 ? 's' : '' }}
                                        </div>
                                    </td>
                                    <td data-sort="{{ $enseignant->teacher_rating ?? -1 }}">
                                        @if ($enseignant->teacher_rating != null)
                                            <div class="d-flex align-items-center">
                                                <div class="progress bg-soft-primary progress-sm flex-grow-1"
                                                    style="height: 6px;">
                                                    <div class="progress-bar bg-{{ $enseignant->teacher_rating >= 7 ? 'success' : ($enseignant->teacher_rating >= 5 ? 'warning' : 'danger') }}"
                                                        role="progressbar"
                                                        style="width: {{ $enseignant->teacher_rating * 10 }}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-muted text-center">
                                                {{ number_format($enseignant->teacher_rating, 2, ',', '') }} / 10
                                            </div>
                                        @else
                                            <div class="text-muted text-center mt-1">
                                                Pas encore noté
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('evaluations.enseignant.detail', ['enseignant_id' => encryptid($enseignant->id)]) }}"
                                            class="btn rounded-0 btn-sm btn-success" title="Voir">
                                            <i class="mdi mdi-eye"></i>
                                        </a>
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

    <script>
        $(document).ready(function() {
            $('#example-2').DataTable({
                responsive: true,
                // dom: 'Blfrtip',
                dom: '<"row"<"col-sm-12 col-md-6"Bl><"col-sm-12 col-md-6"f>>rtip',
                lengthMenu: [10, 25, 50, 100], // Show these options
                buttons: [],
                order: [
                    [3, 'desc']
                ], // Default sort by Note Globale descending
                columnDefs: [{
                        targets: [1, 2, 3], // Columns: Cours, Participation, Note Globale
                        type: 'num',
                        render: function(data, type, row) {
                            // For display, return original HTML content
                            if (type === 'display') {
                                return data;
                            }
                            // For sorting, use data-sort attribute
                            return $(data).closest('td').data('sort') || data;
                        }
                    },
                    {
                        targets: [4], // Actions column
                        orderable: false,
                        searchable: false,
                        exportable: false
                    }
                ],
                language: {
                    // url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json',
                    search: "",
                    searchPlaceholder: "Rechercher un enseignant...",
                    paginate: {
                        first: "Premier",
                        previous: "Précédent",
                        next: "Suivant",
                        last: "Dernier"
                    },
                    lengthMenu: "Afficher _MENU_ enseignants",
                    info: "Affichage des enseignants _START_ à _END_ sur _TOTAL_",
                    infoEmpty: "Aucun enseignant à afficher",
                    infoFiltered: "(filtrés sur _MAX_ enseignants au total)"
                }
            });
        });
    </script>

@endsection
