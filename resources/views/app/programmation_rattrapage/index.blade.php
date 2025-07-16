
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation Session Rattrapage {{ $departement ? '- ' . $departement->nom : '' }}
@endsection
@section('css')
    <!--datatable css-->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!--datatable responsive css-->
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ 'Programmation des cours' }}
        @endslot
        @slot('li_1')
            {{ 'Programmations' }}
        @endslot
        @slot('route')
            {{ route('programmation_rattrapage.index') }}
        @endslot
        @slot('subtitle')
            {{ 'Session de rattrapage' }}
        @endslot
    @endcomponent

    <!-- Sélecteur de département -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <span class="avatar-title bg-primary rounded-circle fs-18">
                                <i  class="ri-calendar-line"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Programmation des cours par département</h5>
                            <p class="text-muted mb-0">Sélectionnez un département pour voir la programmation de ses classes</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="ri-building-line me-1"></i>
                                Sélectionner un département
                            </label>
                            @if(Auth::user()->hasRole('ROLE_CD'))
                                <!-- Si c'est un chef de département, afficher seulement son département -->
                                <div class="form-control-plaintext bg-light p-2 border rounded">
                                    <i class="ri-shield-check-line me-2 text-success"></i>
                                    <strong>{{ $departement->nom }}</strong>
                                    <small class="text-muted ms-2">(Votre département)</small>
                                </div>
                            @else
                                <select class="select2-departement form-control" 
                                        name="departement" 
                                        onchange="selectDepartementProg(this)"
                                        style="height: 40px;">
                                    <option value="">-- Choisir un département --</option>
                                    @foreach ($departements as $d)
                                        <option value="{{ encryptid($d->id) }}" 
                                                {{ ($departement && $departement->id == $d->id) ? 'selected' : '' }}
                                                data-ufr="{{ $d->ufr->nom }}">
                                            {{ $d->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            
                            @if($departement)
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="ri-university-line me-1"></i>
                                        <strong>UFR:</strong> {{ $departement->ufr->nom }}
                                    </small>
                                </div>
                            @endif
                        </div>
                        
                        @if($departement)
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="alert alert-success border-0 mb-0 w-100">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-check-line fs-18 me-2"></i>
                                        <div>
                                            <strong>{{ $departement->nom }}</strong> sélectionné
                                            <br><small>{{ $classes->count() }} classes disponibles</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($departement && $classes->isNotEmpty())
        <!-- Tableau des programmations -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <i class="ri-calendar-schedule-line me-2"></i>
                            Programmations du département {{ $departement->nom }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="banquesTable" class="table align-middle table-bordered table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Département</th>
                                        <th>Filière</th>
                                        <th>Classe</th>
                                        <th>Semestre impair</th>
                                        <th>Semestre pair</th>
                                        <th class="text-center" data-sort="action" style="width: 120px;">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($classes as $classe)
                                        @php
                                            // Récupérer les semestres associés à la classe
                                            $semestres = getSemestre($classe->niveau);

                                            // Initialiser les variables pour les semestres
                                            $semestreImpair = $semestres[0];
                                            $semestrePair = $semestres[1];

                                            // Récupérer les programmations pour chaque semestre
                                            $programmationsImpair = getProgrammationByClasseBySemestreV($classe->id, $semestreImpair);
                                            $programmationsPair = getProgrammationByClasseBySemestreV($classe->id, $semestrePair);

                                            // Calculer le nombre de cours programmés pour chaque semestre
                                            $nombreCoursImpair = $programmationsImpair->count();
                                            $nombreCoursPair = $programmationsPair->count();
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ $classe->filiere->departement->nom }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ $classe->filiere->nom }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <strong>{{ $classe->nom }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $totalCoursImpair = getProgrammationByClasseBySemestreVT($classe->id, $semestreImpair)->count();
                                                    $programmesImpair = $nombreCoursImpair;
                                                    
                                                    // Déterminer la couleur selon l'état
                                                    if ($programmesImpair == 0) {
                                                        $badgeClassImpair = 'bg-danger-subtle text-danger'; // Rouge si aucun cours programmé
                                                    } elseif ($programmesImpair < $totalCoursImpair) {
                                                        $badgeClassImpair = 'bg-warning-subtle text-warning'; // Orange si partiellement programmé
                                                    } else {
                                                        $badgeClassImpair = 'bg-success-subtle text-success'; // Vert si tout est programmé
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeClassImpair }}">
                                                    {{ $programmesImpair }} / {{ $totalCoursImpair }} cours programmés
                                                </span>
                                            </td>
                                            
                                            <td>
                                                @php
                                                    $totalCoursPair = getProgrammationByClasseBySemestreVT($classe->id, $semestrePair)->count();
                                                    $programmesPair = $nombreCoursPair;
                                                    
                                                    // Déterminer la couleur selon l'état
                                                    if ($programmesPair == 0) {
                                                        $badgeClassPair = 'bg-danger-subtle text-danger'; // Rouge si aucun cours programmé
                                                    } elseif ($programmesPair < $totalCoursPair) {
                                                        $badgeClassPair = 'bg-warning-subtle text-warning'; // Orange si partiellement programmé
                                                    } else {
                                                        $badgeClassPair = 'bg-success-subtle text-success'; // Vert si tout est programmé
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeClassPair }}">
                                                    {{ $programmesPair }} / {{ $totalCoursPair }} cours programmés
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    <a href="{{ route('programmation_rattrapage.show', ['classe' => encryptid($classe->id)]) }}"
                                                        type="button" 
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top"
                                                        title="Voir la programmation"
                                                        class="btn btn-sm btn-info btn-icon waves-effect waves-light">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a href="{{ route('programmation_rattrapage.edit', ['classe' => encryptid($classe->id)]) }}"
                                                        type="button" 
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top"
                                                        title="Programmer"
                                                        class="btn btn-sm btn-warning btn-icon waves-effect waves-light">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- end card -->
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    @elseif($departement && $classes->isEmpty())
        <!-- Message quand le département n'a pas de classes -->
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning alert-dismissible alert-additional fade show" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-alert-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Aucune classe trouvée</h5>
                                <p class="mb-0">Le département <strong>{{ $departement->nom }}</strong> n'a aucune classe enregistrée.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Message d'invitation à sélectionner un département -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="avatar-xl mx-auto mb-4">
                        <span class="avatar-title bg-primary-subtle text-white rounded-circle fs-2">
                            <i class="ri-calendar-line"></i>
                        </span>
                    </div>
                    <h4 class="text-muted mb-3">Sélectionnez un département</h4>
                    <p class="text-muted mb-4">Choisissez un département dans le menu déroulant ci-dessus pour voir la programmation de ses classes.</p>
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="alert alert-info border-0">
                                <div class="d-flex align-items-center">
                                    <i class="ri-information-line fs-18 me-2"></i>
                                    <div>
                                        <strong>{{ $departements->count() }} départements disponibles</strong>
                                        <br>Selon vos permissions d'accès
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <script src="{{ URL::asset('build/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/pages/customs/banque.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>

    <script>
        // Initialiser Select2
        $('.select2-departement').select2({
            placeholder: "-- Choisir un département --",
            allowClear: true,
            templateResult: function(option) {
                if (!option.id) return option.text;
                
                var ufr = $(option.element).data('ufr');
                
                return $('<div>' + option.text + 
                        '<br><small class="text-muted">UFR: ' + ufr + '</small></div>');
            }
        });

        function selectDepartementProg(selectObject) {
            var departementId = selectObject.value;
            console.log('Département sélectionné pour programmation:', departementId);
            
            if (departementId) {
                var url = "{{ route('programmation_rattrapage.departement', ':departement') }}";
                url = url.replace(':departement', departementId);
                console.log('URL générée:', url);
                window.location.href = url;
            } else {
                window.location.href = "{{ route('programmation.index') }}";
            }
        }

        // Initialiser DataTable seulement si le tableau existe
        $(document).ready(function() {
            if ($('#banquesTable').length) {
                $('#banquesTable').DataTable({
                    responsive: true,
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
                    },
                    order: [[2, 'asc']], // Trier par classe par défaut
                    columnDefs: [
                        { orderable: false, targets: 5 } // Désactiver le tri sur la colonne Actions
                    ]
                });
            }
        });

        // Initialiser les tooltips
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection