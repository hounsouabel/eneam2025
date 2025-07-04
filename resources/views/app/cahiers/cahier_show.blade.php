
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    {{ $class ? 'Statistiques - ' . $class->nom : 'Statistiques par classe' }}
@endsection
@section('subtitle')
    {{ $class ? 'Département : ' . $class->filiere->departement->nom : 'Sélectionnez une classe pour voir les statistiques' }}
@endsection
@section('subsubtitle')
    {{ $class ? 'Filière : ' . $class->filiere->nom : '' }}
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    <!-- Sélecteur de classe -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <span class="avatar-title bg-primary rounded-circle fs-18">
                                <i class="ri-bar-chart-line"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Statistiques des cours par classe</h5>
                            <p class="text-muted mb-0">Sélectionnez une classe pour voir ses statistiques détaillées</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="ri-team-line me-1"></i>
                                Sélectionner une classe
                            </label>
                            <select class="select2-classe form-control" 
                                    name="classe" 
                                    onchange="selectClasseStats(this)"
                                    style="height: 40px;">
                                <option value="">-- Choisir une classe --</option>
                                @foreach ($classes as $c)
                                    <option value="{{ encryptid($c->id) }}" 
                                            {{ ($class && $class->id == $c->id) ? 'selected' : '' }}
                                            data-filiere="{{ $c->filiere->nom }}"
                                            data-departement="{{ $c->filiere->departement->nom }}">
                                        {{ $c->nom }} - {{ $c->filiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @if($class)
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="ri-building-line me-1"></i>
                                        <strong>Département:</strong> {{ $class->filiere->departement->nom }} |
                                        <strong>Filière:</strong> {{ $class->filiere->nom }}
                                    </small>
                                </div>
                            @endif
                        </div>
                        
                        @if($class)
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="alert alert-success border-0 mb-0 w-100">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-check-line fs-18 me-2"></i>
                                        <div>
                                            <strong>{{ $class->nom }}</strong> sélectionnée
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

    @if($class)
        @php
            $semestre1 = count(getEcueByClasseBySemestre($class->id, getSemestre($class->niveau)[0]));
            $semestre2 = count(getEcueByClasseBySemestre($class->id, getSemestre($class->niveau)[1]));
            $total = $semestre1 + $semestre2;

            $semestreFin1 = count(getEcueTermineByClasseBySemestre($class->id, getSemestre($class->niveau)[0]));
            $semestreFin2 = count(getEcueTermineByClasseBySemestre($class->id, getSemestre($class->niveau)[1]));
            $totalFin = $semestreFin1 + $semestreFin2;
        @endphp

        <div class="row">
            <div class="col">
                <div class="h-100">
                    <!-- Cartes de statistiques -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Nombre de cours dans l'année</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $total }} cours</h4>
                                            <a href="#" class="text-decoration-none">Nombre de cours terminé : {{ $totalFin }}</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-success rounded fs-3">
                                                <i class="bx bx-book-content"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Semestre {{ getSemestre($class->niveau)[0] }}</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-success fs-14 mb-0">
                                                {{ $semestre1 == 0 ? '0' : arrondir_nombre(100 * $semestreFin1 / $semestre1) }}%
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $semestre1 }} cours</h4>
                                            <a href="#" class="text-decoration-none">Nombre de cours terminé : {{ $semestreFin1 }}</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-info rounded fs-3">
                                                <i class="bx bx-calendar-star"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Semestre {{ getSemestre($class->niveau)[1] }}</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-success fs-14 mb-0">
                                                {{ $semestre2 == 0 ? '0' : arrondir_nombre(100 * $semestreFin2 / $semestre2) }}%
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $semestre2 }} cours</h4>
                                            <a href="#" class="text-decoration-none">Nombre de cours terminé : {{ $semestreFin2 }}</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-warning rounded fs-3">
                                                <i class="bx bx-calendar-check"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Taux d'exécution global</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                                {{ $total == 0 ? '0' : arrondir_nombre(100 * $totalFin / $total)}}%
                                            </h4>
                                            <a href="#" class="text-decoration-none">Nombre de cours restant : {{ $total - $totalFin }}</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-danger rounded fs-3">
                                                <i class="bx bx-bar-chart-alt-2"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div> <!-- end row-->

                    <!-- Tableaux par semestre -->
                    <div class="row">
                        <div class="col-xl-12">
                            @foreach (getSemestre($class->niveau) as $semestre)
                                <div class="card">
                                    <div class="card-header align-items-center d-flex">
                                        <h4 class="card-title mb-0 flex-grow-1">
                                            <i class="ri-calendar-line me-2"></i>
                                            Semestre {{ $semestre }}
                                        </h4>
                                        <div class="flex-shrink-0">
                                            @php
                                                $cours_semestre = getEcueByClasseBySemestre($class->id, $semestre);
                                                $total_semestre = count($cours_semestre);
                                                $termine_semestre = count(getEcueTermineByClasseBySemestre($class->id, $semestre));
                                                $pourcentage = $total_semestre == 0 ? 0 : arrondir_nombre(100 * $termine_semestre / $total_semestre);
                                            @endphp
                                            <span class="badge bg-{{ $pourcentage >= 80 ? 'success' : ($pourcentage >= 50 ? 'warning' : 'danger') }} fs-11">
                                                {{ $pourcentage }}% terminé
                                            </span>
                                        </div>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr class="text-muted">
                                                        <th scope="col"><i class="ri-book-line me-1"></i>UE</th>
                                                        <th scope="col"><i class="ri-file-text-line me-1"></i>Matière</th>
                                                        <th scope="col"><i class="ri-time-line me-1"></i>Masse</th>
                                                        <th scope="col"><i class="ri-check-line me-1"></i>Exécuté</th>
                                                        <th scope="col"><i class="ri-calendar-event-line me-1"></i>Date début</th>
                                                        <th scope="col"><i class="ri-calendar-check-line me-1"></i>Date fin</th>
                                                        <th scope="col" style="width: 10px;"><i class="ri-settings-line me-1"></i>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse (getEcueByClasseBySemestre($class->id, $semestre) as $ue_id => $coursGroupe)
                                                        @foreach ($coursGroupe as $cours)
                                                            @php
                                                                $heures_executees = heureExecute($cours->id, $cours->ecue_id);
                                                                $pourcentage_cours = $cours->heure_theorique == 0 ? 0 : arrondir_nombre(100 * $heures_executees / $cours->heure_theorique);
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        {{ rechercherUe($cours->ue_id)->nom }}
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="ri-file-text-line text-muted me-2"></i>
                                                                        {{ rechercherEcue($cours->ecue_id)->nom }}
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-info-subtle text-info">
                                                                        {{ $cours->heure_theorique }}H
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="badge bg-{{ $pourcentage_cours >= 100 ? 'success' : ($pourcentage_cours >= 80 ? 'warning' : 'danger') }}-subtle text-{{ $pourcentage_cours >= 100 ? 'success' : ($pourcentage_cours >= 80 ? 'warning' : 'danger') }}">
                                                                            {{ $heures_executees }}H
                                                                        </span>
                                                                        <small class="text-muted ms-2">({{ $pourcentage_cours }}%)</small>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    @if($cours->date_debut)
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="ri-calendar-event-line text-success me-2"></i>
                                                                            {{ date('d/m/Y', strtotime($cours->date_debut)) }}
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">Non définie</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($cours->date_fin)
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="ri-calendar-check-line text-danger me-2"></i>
                                                                            {{ date('d/m/Y', strtotime($cours->date_fin)) }}
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">Non définie</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('cahier.cours', ['classe' => $class->id, 'ecue' => rechercherEcue($cours->ecue_id)->id, 'programmation_id' => encryptid($cours->id)]) }}"
                                                                        class="btn btn-sm btn-info btn-icon waves-effect waves-light"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Voir le cahier">
                                                                        <i class="ri-eye-line"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center py-4">
                                                                <div class="text-muted">
                                                                    <i class="ri-file-list-line fs-24 mb-2 d-block"></i>
                                                                    Aucun cours programmé pour ce semestre
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody><!-- end tbody -->
                                            </table><!-- end table -->
                                        </div><!-- end table responsive -->
                                    </div><!-- end card body -->
                                </div>
                            @endforeach
                        </div>
                    </div> <!-- end row-->
                </div> <!-- end .h-100-->
            </div> <!-- end col -->
        </div>

    @else
        <!-- Message d'invitation à sélectionner une classe -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="avatar-xl mx-auto mb-4">
                        <span class="avatar-title bg-primary-subtle text-white rounded-circle fs-2">
                            <i class="ri-bar-chart-line"></i>
                        </span>
                    </div>
                    <h4 class="text-muted mb-3">Sélectionnez une classe</h4>
                    <p class="text-muted mb-4">Choisissez une classe dans le menu déroulant ci-dessus pour voir ses statistiques détaillées.</p>
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="alert alert-info border-0">
                                <div class="d-flex align-items-center">
                                    <i class="ri-information-line fs-18 me-2"></i>
                                    <div>
                                        <strong>{{ $classes->count() }} classes disponibles</strong>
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
    <script src="{{ URL::asset('build/libs/select2/js/select2.min.js') }}"></script>
    
    <script>
        // Initialiser Select2


        function selectClasseStats(selectObject) {
            var classeId = selectObject.value;
            console.log('Classe sélectionnée pour stats:', classeId);
            
            if (classeId) {
                var url = "{{ route('cahier.show.classe', ':classe') }}";
                url = url.replace(':classe', classeId);
                console.log('URL générée:', url);
                window.location.href = url;
            } else {
                window.location.href = "{{ route('cahier.show') }}";
            }
        }

        // Initialiser les tooltips
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection