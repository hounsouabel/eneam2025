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
                                        <i class="bx bx-user"></i>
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
                                        Contrats</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ count(getContratByUfr($ufr->id)) }} <br>contrats
                                    </h4>
                                    <a href="{{ route('contrats.index') }}" class="">Voir plus</a>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-danger rounded fs-3">
                                        <i class="bx bx-file"></i>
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
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ count($ufr->departements) }} départements</h4>
                                    <a href="{{ route('departements.index') }}" class="">Voir plus</a>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info rounded fs-3">
                                        <i class="bx bx-building"></i>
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
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ count(getFilieresByUfr($ufr->id)) }} <br> filières
                                    </h4>
                                    <a href="{{ route('filieres.index') }}" class="">Voir plus</a>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-warning rounded fs-3">
                                        <i class="bx bx-category"></i>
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
                                <h4 class="card-title mb-0 flex-grow-1">Situation des contrats</h4>
                            </div><!-- end card header -->

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="classesTable" class="table align-middle table-bordered table-striped"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nom et prénoms</th>
                                                <th scope="col">Nombre de contrat</th>
                                                <th scope="col">Nombre de cours</th>
                                                <th scope="col">Nombre de cours sans contrat</th>
                                                <th scope="col">Total des heures</th>
                                                @foreach ($cycles as $cycle)
                                                    <th scope="col">{{ $cycle->nom }}</th>
                                                @endforeach
                                                <th scope="col" style="width: 20px;">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach (getEnseignantsByUfr($ufr->id) as $enseignant)
                                                @if(count(getCoursByEnseignantByUfr($enseignant->id, $ufr->id)))
                                                    <tr>
                                                        <td>{{ $enseignant->nom }} {{ $enseignant->prenoms }}</td>
                                                        <td>{{ count(getContratByUfrByEnseignant($ufr->id, $enseignant->id)) }}</td>
                                                        <td>{{ count(getCoursByEnseignantByUfr($enseignant->id, $ufr->id)) }}</td>
                                                        <td>{{ nombreCoursSansContraByUfr($enseignant->id, $ufr->id) }}</td>
                                                        <td>{{ getTotalHeureByEnseignantByUfr($enseignant->id, $ufr->id) }}</td>
                                                        @foreach ($cycles as $cycle)
                                                            <td>{{ getTotalHeureByEnseignantByCycleByUfr($enseignant->id, $cycle->id, $ufr->id)}}</td>
                                                        @endforeach
                                                        <td><a href="{{ route('contrats.show', ['enseignant_id' => encryptid($enseignant->id)]) }}"
                                                            type="button" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                            title="Voir"
                                                            class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light"><i
                                                                class="ri-eye-line"></i></a></td>
                                                    </tr>
                                                @endif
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
