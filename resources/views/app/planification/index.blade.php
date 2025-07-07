    @extends('layouts.master')

    @section('title')
        Planification des soutenances
    @endsection

    @section('css')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
        {{--
        <link
            href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
            rel="stylesheet">
        <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        --}}
    @endsection

    @section('content')

        @component('components.breadcrumb')
        @slot('title')
        {{ $titlepage ?? "Soutenances" }}
        @endslot
        @slot('li_1')
        {{ $title ?? "Planification" }}
        @endslot
        @slot('route')
        {{ route('planning-soutenance') }}
        @endslot
        @slot('subtitle')
        {{ $titlepage ?? "Liste" }}
        @endslot
        @endcomponent

        <div class="col">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-9">
                        {{-- Paramètres --}}
                    <div class="card ">
                        <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                            <div class="card-title mb-0">
                                Générer le Planning
                            </div>
                            <div class="">
                                <a href="{{ route('departements.create') }}" class="btn btn-secondary" style="width: 130px">
                                    Générer
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="start_date" class="form-label">Du</label>
                                        <input type="date" id="start_date" class="form-control" value="2025-06-01" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="end_date" class="form-label">Au</label>
                                        <input type="date" id="end_date" class="form-control" value="2025-06-30" required>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="duree" class="form-label">Durée de soutenance <span class="fw-lighter text-body-tertiary">(en minutes)</span></label>
                                        <input type="number" class="form-control" id="duree" value="45" min="30" max="120" step="5">
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-header py-auto d-sm-flex align-items-center justify-content-between">
                                <div class="card-title ">
                                    Liens utiles
                                </div>
                            </div>
                            <div class="card-body">
                                <ul>
                                    <li><a href="{{route('jurys.index')}}">Jurys</a></li>
                                    <li><a href="">Salles</a></li>
                                    <li><a href="">Rapports</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Planning --}}
                <div class="card">
                    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            Planning des soutenances
                        </div>
                        <div class="">
                            <a href="{{ route('departements.create') }}" class="btn btn-secondary" style="width: 130px">
                                Vue Calendrier
                            </a>
                        </div>
                    </div>
                    <div class="card-body">

                    </div>
                </div>
                {{-- Ajustements --}}
                <div class="card">
                    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            Ajustements
                        </div>
                        <div class="">
                            <a href="{{ route('departements.create') }}" class="btn btn-secondary" style="width: 130px">
                                Valider Planning
                            </a>
                        </div>
                    </div>
                    <div class="card-body">

                    </div>
                </div>
            </div>
        </div>

    @endsection

    @section('script')

    @endsection