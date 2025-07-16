@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Détails de la classe - {{ $classe->nom }}
@endsection
@section('css')

@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Détails d\'une classe ' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Classes' }}
    @endslot
    @slot('route')
    {{ route('cours_.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    <input type="hidden" name="classe" value="{{ $classe->id }}" />
    <div class="accordion lefticon-accordion custom-accordionwithicon accordion-border-box" id="accordionlefticon">
        @foreach (getSemestre($classe->niveau) as $semestre)
            <div class="accordion-item">
                <h2 class="accordion-header" id="accordionlefticonExample{{ $semestre }}">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#accor_lefticonExamplecollapse{{ $semestre }}" aria-expanded="true"
                        aria-controls="accor_lefticonExamplecollapse{{ $semestre }}">
                        Semestre {{ $semestre }}
                    </button>
                </h2>
                <div id="accor_lefticonExamplecollapse{{ $semestre }}" class="accordion-collapse collapse show"
                    aria-labelledby="accordionlefticonExample{{ $semestre }}" data-bs-parent="#accordionlefticon">
                    <div class="accordion-body">
                        <div id="accordionFlushExample">
                            <div class="accordion custom-accordionwithicon accordion-border-box" id="accordionnesting">
                                @foreach (getCoursByClasseBySemestre($classe->id, $semestre) as $cours)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="accordionnestingExample{{ $cours['id'] }}">
                                            <button class="accordion-button fw-semibold collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#accor_nestingExamplecollapse{{ $cours['id'] }}"
                                                aria-expanded="false"
                                                aria-controls="accor_nestingExamplecollapse{{ $cours['id'] }}">
                                                {{ $cours['code_ue'] }}
                                            
                                                {{ $cours['code_ue'] }} {{ $cours['ue'] }} (Crédit : {{ $cours['credit'] }})
                                            </button>
                                        </h2>
                                        <div id="accor_nestingExamplecollapse{{ $cours['id'] }}" class="accordion-collapse collapse"
                                            aria-labelledby="accordionnestingExample{{ $cours['id'] }}"
                                            data-bs-parent="#accordionnesting">
                                            <div class="accordion-body">
                                                <div class="list-group">
                                                    @foreach ($cours['ecues'] as $ecue)
                                                        <div class="list-group-item">
                                                            <div class="float-end">
                                                                Masse horaire : {{ $ecue['masse'] }}
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <h5 class="list-title fs-15">{{ $ecue['code_ecue'] }}
                                                                        {{ rechercherEcue($ecue['ecue'])?->nom }}</h5>
                                                                    <p class="list-text mb-0 fs-12">
                                                                        Enseignant :
                                                                        @php
                                                                            $ens = rechercherEnseignant($ecue['enseignant']);
                                                                        @endphp
                                                                        {{ $ens?->nom }} {{ $ens?->prenom }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
        <a href="{{ route('cours_.index') }}" type="button"
            class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
        <a href="{{ route('cours_.edit', ['departement_id'=>$departement_id, 'classe' => encryptid($classe->id)]) }}">
            <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                    class="align-middle ri-check-line label-icon fs-16 me-2"></i> Modifier</button>
        </a>

    </div>

@endsection

@section('script')

@endsection