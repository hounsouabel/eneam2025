@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation des cours
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
@component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Table de spécification' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Programmations' }}
    @endslot
    @slot('route')
    {{ route('programmation.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

<div class="row">
    <div class="col-xxl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex card-primary">
                <h4 class="card-title mb-0 flex-grow-1">{{ $classe->nom }}</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="live-preview">
                    <div class="">
                        @foreach ( getSemestre($classe->niveau) as $semestre)
                            <div class="border card rounded-0">
                                <div class="card-header" style="background-color: #e8effb !important;">
                                    <h2 class="card-title" style="color: #6691e7 !important;">Semestre {{ $semestre}}</h2>
                                </div>
                                <div class="card-body">
                                    <div class="live-preview">
                                        <div class="" id="accordionFlushExample">

                                            <div class="accordion custom-accordionwithicon accordion-border-box" id="accordionnesting">
                                                @foreach (getProgrammationByClasseBySemestre($classe->id, $semestre) as $ue_id => $programmations)
                                                    @php
                                                        $ue = $programmations->first()->ue;
                                                    @endphp
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header" id="accordionnestingExample{{ $ue_id }}">
                                                            <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#accor_nestingExamplecollapse{{ $ue_id }}" aria-expanded="false"
                                                                    aria-controls="accor_nestingExamplecollapse{{ $ue_id }}">
                                                                {{ $ue->nom ?? 'UE inconnue' }} (Crédit : {{ $programmations->first()->credit }})
                                                            </button>
                                                        </h2>
                                                        <div id="accor_nestingExamplecollapse{{ $ue_id }}" class="accordion-collapse collapse"
                                                            aria-labelledby="accordionnestingExample{{ $ue_id }}" data-bs-parent="#accordionnesting">
                                                            <div class="accordion-body">
                                                                <div class="table-responsive mb-3">
                                                                    <table class="table table-striped table-nowrap align-middle mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th scope="col">ECUE</th>
                                                                                <th scope="col">Enseignant</th>
                                                                                <th scope="col">Masse horaire</th>
                                                                                <th scope="col">Exécuté</th>
                                                                                <th scope="col">Date début</th>
                                                                                <th scope="col">Date fin</th>
                                                                                <th scope="col">Status</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($programmations as $cours)
                                                                                <tr>
                                                                                    <td>{{ $cours->ecueRelation->nom ?? 'ECUE inconnue' }}</td>
                                                                                    <td>{{ $cours->enseignantRelation?->nom }} {{ $cours->enseignantRelation?->prenom }}</td>
                                                                                    <td>{{ $cours->heure_theorique }}</td>
                                                                                    <td>{{ $cours->heure_execute ?? 0 }}</td>
                                                                                    <td>{{ $cours->date_debut ? date('d/m/Y', strtotime($cours->date_debut)) : '' }}</td>
                                                                                    <td>{{ $cours->date_fin ? date('d/m/Y', strtotime($cours->date_fin)) : '' }}</td>
                                                                                    <td>
                                                                                        <span class="badge bg-{{ getStatusColor($cours->etat, $cours->date_debut) }}">
                                                                                            {{ getStatus($cours->etat, $cours->date_debut) }}
                                                                                        </span>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <a href="{{ route('programmation.programmer', ['cours' => encryptid($programmations->first()->id)]) }}">
                                                                    <button type="button" class="btn btn-primary add-btn">
                                                                        <i class="ri-edit-line"></i> Programmer l'UE {{ $ue->nom ?? '' }}
                                                                    </button>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div>

                                        </div>
                                        <div class="mb-3 mt-3">
                                            <a href="{{ route('programmation.post-pdf-semestre', ['classe' => encryptid($classe->id), 'semestre' => $semestre]) }}">
                                                <button type="button" class="btn btn-info add-btn">
                                                    <i class="align-bottom ri-add-line me-1"></i> <b> Imprimer le semestre {{ $semestre }} </b>
                                                </button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('programmation.index') }}" type="button"
                            class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                                class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>

                    </div>
                </div>

            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!--end col-->
</div>


@endsection

@section('script')
    <!--jquery cdn-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--select2 cdn-->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/select2.init.js') }}"></script>

    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>
@endsection
