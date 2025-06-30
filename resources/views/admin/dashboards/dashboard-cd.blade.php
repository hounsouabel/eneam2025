@php
    (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) ? $layout = 'layouts.master' : $layout = 'layouts.master-other';
@endphp
@extends($layout)

@section('content')
@if (Auth::user()->hasRole('ROLE_CD'))
{{-- Title --}}
<h3 class="mb-3">
    Tableau de bord
</h3>
{{-- Subtitle --}}
<h4 class="fs-16 mb-1">{{ $departement->nom }}</h4>
{{-- Subsubtitle --}}
<p class="text-muted mb-0">Chef de département : {{ getCD($departement->id)->nom }} {{ getCD($departement->id)->prenom }}</p>

    <div class="row mt-3">
        <div class="col">
    
            <div class="h-100">
    
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <!-- card -->
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Nombre de filières</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count($departement->filieres) }} filières
                                        </h4>
                                        <a href="{{route('filieres.index')}}" class="">Voir les filières</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-success rounded fs-3">
                                            <i class="bx bx-book-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div><!-- end col -->
    
                    <div class="col-xl-4 col-md-6">
                        <!-- card -->
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Nombre de classes</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getClasseByDepartement($departement->id) )}} classes
                                        </h4>
                                        <a href="{{route('classes.index')}}" class="">Voir les classes</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-info rounded fs-3">
                                            <i class="bx bx-chalkboard"></i>
                                        </span>
                                    </div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div><!-- end col -->
    

                    <div class="col-xl-4 col-md-6">
                        <!-- card -->
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Nombre d'Enseignants</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-4">
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                            {{ count(getEnseignantsByUfr($ufr->id)) }} enseignants
                                        </h4>
                                        <a href="{{ route('enseignants.index') }}" class="">Voir les enseignants</a>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-success rounded fs-3">
                                            <i class="bx bx-user"></i>
                                        </span>
                                    </div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div>
    
                    
    
                <div class="row">
                    <div class="col-xl-12">
                        @foreach ($cycles as $cycle)
                            @if(count(getClasseByDepartementByCycle($departement->id,$cycle->id))>0)
                                <div class="card">
                                    <div class="card-header align-items-center d-flex">
                                        <h4 class="card-title mb-0 flex-grow-1">{{ $cycle->nom}} </h4>
                                    </div><!-- end card header -->
    
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="classesTable{{ $cycle->id }}" class="table align-middle table-bordered table-striped"
                                                style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Filière</th>
                                                        <th scope="col">Classe</th>
                                                        <th scope="col">Semestre impair</th>
                                                        <th scope="col">Semestre pair</th>
                                                        <th scope="col" style="width: 20px;">Action</th>
                                                    </tr>
                                                </thead>
    
                                                <tbody>
                                                    @foreach (getClasseByDepartementByCycle($departement->id,$cycle->id) as $classe)
                                                        @php 
                                                            $semestre1 = count(getEcueByClasseBySemestre($classe->id, getSemestre($classe->niveau)[0]));
                                                            $semestre2 = count(getEcueByClasseBySemestre($classe->id, getSemestre($classe->niveau)[1]));
                                                            $semestreFin1 = count(getEcueTermineByClasseBySemestre($classe->id, getSemestre($classe->niveau)[0]));
                                                            $semestreFin2 = count(getEcueTermineByClasseBySemestre($classe->id, getSemestre($classe->niveau)[1]));
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $classe->filiere->nom }}</td>
                                                            <td>{{ $classe->nom }}</td>
                                                            <td>{{ $semestre1==0 ? '0' : arrondir_nombre(100*$semestreFin1/$semestre1) }}%</td>
                                                            <td>{{ $semestre2==0 ? '0' : arrondir_nombre(100*$semestreFin2/$semestre2) }}%</td>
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
                            @endif
                        @endforeach
                    </div>
                </div>
    
            </div> <!-- end .h-100-->
    
        </div> <!-- end col -->
    </div>
@endif
@endsection
