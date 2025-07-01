@extends('layouts.master-other')
@section('title')
    @lang('translation.dashboards')
@endsection
@section('css')
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!--datatable responsive css-->
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
@endsection
@section('content')

    <div class="row">
        <div class="col">

            <div class="h-100">

                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <!-- card -->
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Enseignants</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getEnseignantsByUfr($ufr->id)) }} enseignants
                                        </h4>
                                        <a href="{{ route('enseignants.index') }}" class="">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-success rounded fs-3">
                                            <i class="bx bx-dollar-circle"></i>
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
                                            Départements</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ count($ufr->departements) }}
                                            départements</h4>
                                        <a href="{{ route('departements.index') }}" class="">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-info rounded fs-3">
                                            <i class="bx bx-shopping-bag"></i>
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
                                            Filières</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getFilieresByUfr($ufr->id)) }} <br>filières
                                        </h4>
                                        <a href="{{ route('filieres.index') }}" class="">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-warning rounded fs-3">
                                            <i class="bx bx-user-circle"></i>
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
                                            Classes</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getClassesByUfr($ufr->id)) }} <br>classes
                                        </h4>
                                        <a href="{{ route('classes.index') }}" class="">Voir plus</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-danger rounded fs-3">
                                            <i class="bx bx-wallet"></i>
                                        </span>
                                    </div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div><!-- end col -->
                </div> <!-- end row-->

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Situation des cours</h4>
                            </div><!-- end card header -->

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="classesTable" class="table align-middle table-bordered table-striped"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th scope="col">Classes</th>
                                                <th scope="col">Cycle</th>
                                                <th scope="col">Nombre de cours</th>
                                                <th scope="col">Nombre de cours Programmés</th>
                                                <th scope="col">Nombre de cours restant</th>
                                                <th scope="col">Taux d'exécution</th>
                                                <th scope="col" style="width: 20px;">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach (getClassesByUfr($ufr->id) as $classe)
                                                @php
                                                    // Récupérer les semestres associés à la classe
                                                    $semestres = getSemestre($classe->niveau);

                                                    // Initialiser les variables
                                                    $nombreCours = 0;
                                                    $nombreCoursProgrammes = 0;

                                                    // Calculer les statistiques pour chaque semestre
                                                    foreach ($semestres as $semestre) {
                                                        $totalCours = getCoursByClasseBySemestre($classe->id, $semestre); // Tous les cours
                                                        $coursProgrammes = getProgrammationByClasseBySemestreV($classe->id, $semestre); // Cours programmés

                                                        $nombreCours += count($totalCours);
                                                        $nombreCoursProgrammes += count($coursProgrammes);
                                                    }

                                                    $nombreCoursRestant = $nombreCours - $nombreCoursProgrammes;

                                                    // Calcul du taux d'exécution
                                                    $tauxExecution = $nombreCours > 0 ? round(($nombreCoursProgrammes / $nombreCours) * 100, 2) : 0;
                                                @endphp
                                                <tr>
                                                    <td>{{ $classe->nom }}</td>
                                                    <td>{{ $classe->cycle->nom }}</td>
                                                    <td>{{ $nombreCours }}</td>
                                                    <td>{{ $nombreCoursProgrammes }}</td>
                                                    <td>{{ $nombreCoursRestant }}</td>
                                                    <td>{{ $tauxExecution }}%</td>
                                                    <td><a href="{{-- {{ route('classes.show', ['class' => $classe->slug]) }} --}}"
                                                            type="button" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                            title="Voir"
                                                            class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light"><i
                                                                class="ri-eye-line"></i></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end .h-100-->

        </div> <!-- end col -->
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/customs/classe.js') }}"></script>
@endsection