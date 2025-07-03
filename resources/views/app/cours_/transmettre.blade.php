
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Transmission des TS {{ $departement ? '- ' . $departement->nom : '' }}
@endsection
@section('css')
    <!--datatable css-->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!--datatable responsive css-->
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Transmision des TS' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Cours' }}
    @endslot
    @slot('route')
    {{ route('cours_.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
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
                                <i class="ri-shield-check-line "></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Transmission des tables de spécification</h5>
                            <p class="text-muted mb-0">Sélectionnez un département pour transmettre ses TS au service de programmation</p>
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
                                        onchange="selectDepartementTransmission(this)"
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

    @if($departement)
        @if(isTransmis($departement->id))
            <div class=" mb-3 alert alert-danger alert-dismissible alert-additional fade show mb-xl-0" role="alert">
                <div class="alert-body">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                            <i class="ri-alert-line fs-16 align-middle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading">Transmission des TS !</h5>
                            <p class="mb-0">Vous avez déjà transmis vos TS au service de programmation des cours.</p>
                        </div>
                    </div>
                </div>
                <div class="alert-content">
                    <p class="mb-0">Si vous transmettez à nouveau, toutes les anciennes données de toutes vos classes seront
                        perdues.</p>
                </div>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            {{-- <a href="{{ route('cours_.post_transmettre') }}">
                                <button type="button" class="btn btn-success add-btn">
                                    <i class="align-middle ri-check-line label-icon fs-16 me-2"></i> Transmettre les TS au
                                    service de programmation
                                </button>
                            </a> --}}
                            @if(Auth::user()->hasRole('ROLE_CD'))
        <a href="{{ route('cours_.post_transmettre') }}">
            <button type="button" class="btn btn-success add-btn">
                <i class="align-middle ri-check-line label-icon fs-16 me-2"></i> 
                Transmettre les TS au service de programmation
            </button>
        </a>
    @else
        <a href="{{ route('cours_.post_transmettre.departement', ['departement_id' => encryptid($departement->id)]) }}">
            <button type="button" class="btn btn-success add-btn">
                <i class="align-middle ri-check-line label-icon fs-16 me-2"></i> 
                Transmettre les TS du département {{ $departement->nom }}
            </button>
        </a>
    @endif
                        </div>

                        <div class="table-responsive">
                            <table id="banquesTable" class="table align-middle table-bordered table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Filière</th>
                                        <th>Classe</th>
                                        <th>Semestre impaire</th>
                                        <th>Semestre paire</th>
                                        <th class="" data-sort="action" style="width: 15px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($classes as $classe)
                                    @php
                                            // Calculer les statistiques par semestre
                                            $semestres = getSemestre($classe->niveau);
                                            $stats_s1 = count(getEcueByClasseBySemestreV($classe->id, $semestres[0] ?? 1));
                                            $stats_s2 = count(getEcueByClasseBySemestreV($classe->id, $semestres[1] ?? 2));
                                        @endphp
                                        <tr>
                                            <td>{{ $classe->filiere->nom }}</td>
                                            <td><strong>{{ $classe->nom }}</strong></td>
                                            <td>
                                                <span style="font-size: 12px;" class="badge bg-success-subtle text-success">
                                                    {{ $stats_s1 }} cours
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-size: 12px;" class="badge bg-warning-subtle text-warning">
                                                    {{ $stats_s2 }} cours
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="{{ route('cours_.show', ['departement_id'=>$departement->id ,'classe' => encryptid($classe->id)]) }}" type="button"
                                                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Voir le TS"
                                                        class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light"><i
                                                            class="ri-eye-line"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    @else
        <!-- Message d'invitation à sélectionner un département -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="avatar-xl mx-auto mb-4">
                        <span class="avatar-title bg-primary-subtle text-white rounded-circle fs-2">
                            <i class="ri-alert-line"></i>
                        </span>
                    </div>
                    <h4 class="text-muted mb-3">Sélectionnez un département</h4>
                    <p class="text-muted mb-4">Choisissez un département dans le menu déroulant ci-dessus pour voir ses classes et procéder à la transmission.</p>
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

        function selectDepartementTransmission(selectObject) {
            var departementId = selectObject.value;
            console.log('Département sélectionné pour transmission:', departementId);
            
            if (departementId) {
                var url = "{{ route('cours_.transmettre.departement', ':departement') }}";
                url = url.replace(':departement', departementId);
                console.log('URL générée:', url);
                window.location.href = url;
            } else {
                window.location.href = "{{ route('cours_.transmettre') }}";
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
                    order: [[1, 'asc']], // Trier par classe par défaut
                    columnDefs: [
                        { orderable: false, targets: 4 } // Désactiver le tri sur la colonne Actions
                    ]
                });
            }
        });
    </script>
@endsection