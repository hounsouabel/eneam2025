@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation des évaluations Session Rattrapage
@endsection
@section('css')
    <!--datatable css-->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!--datatable responsive css-->
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css') }}">
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Programmation des évaluations' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Evaluations' }}
    @endslot
    @slot('route')
    {{ route('programmation_rattrapage.index') }}
    @endslot
    @slot('subtitle')
    {{ 'Session rattrapage' }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <form action="{{ route('programmation_rattrapage.post-evaluations') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="" class="form-label">Evaluation du</label>
                                <input style="height: 40px; font-size: small;" type="text"
                                    value="{{ isset($request) ? $request->input('programmation') : \Carbon\Carbon::now()->format('d/m/Y') }}"
                                    name="programmation" id="datepicker" class="form-control" data-provider="flatpickr"
                                    data-date-format="d/m/Y" required>
                            </div>
                            <div class="col-md-2">
                                <label for="cycleSelect" class="form-label">Cycle</label>
                                <select style="height: 40px; font-size: small;" class="form-select" id="cycleSelect"
                                    name="cycle">
                                    @foreach([0 => 'Licence', 3 => 'Master', 5 => 'Doctorat'] as $value => $label)
                                        <option value="{{ $value }}" {{ isset($request) && $request->input('cycle') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">

                                <label for="anneeSelect" class="form-label" id="labelAnnee">Année</label>
                                <select style="height: 40px; font-size: small;" class="form-select" value=""
                                    id="anneeSelect" name="annee_licence">

                                </select>
                            </div>
                            <div class="col-md-2 " style="margin-top: 28px">
                                <button type="submit" style="height: 40px; font-size: small;"
                                    class="btn btn-success rounded-0 btn-label waves-effect waves-light">
                                    <i class="align-middle ri-check-line label-icon fs-16 me-2"></i>
                                    Afficher
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <a href="{{ route('programmation_rattrapage.post-pdf') }}">
                            <button type="button" class="btn btn-info add-btn">
                                <i class="align-bottom ri-add-line me-1"></i> Imprimer la programmation
                            </button>
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table id="programmationsTable" class="table align-middle table-bordered table-striped"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Département</th>
                                    <th>Filiere</th>
                                    <th>Classe</th>
                                    <th>Matière</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Salle(s)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($programmations as $programmation)
                                    <tr>
                                        <td>{{ $programmation->classe->filiere->departement->nom }}</td>
                                        <td>{{ $programmation->classe->filiere->nom }}</td>
                                        <td>{{ $programmation->classe->nom }}</td>
                                        <td>{{ $programmation->_ecue->nom }}</td>
                                        <td>{{ \Carbon\Carbon::parse($programmation->date_composition)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($programmation->date_composition)->format('H:i') }}</td>
                                        <td>{{ $programmation->classe->salle }}</td>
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
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>


    <script src="{{ URL::asset('assets/js/pages/customs/programmation.js') }}"></script>

    <script src="{{ URL::asset('build/js/pages/flatpickr.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr_fr.js') }}"></script>

    <script>
        flatpickr("#datepicker", {
            enableTime: false, // Enable time selection
            dateFormat: "d/m/Y", // Customize the date and time format as needed
            locale: "fr",
        });
    </script>

    <script>
        $(document).ready(function () {
            // Récupérer la valeur de l'année sélectionnée dans la requête
            var selectedYear = '{{ isset($request) ? $request->input("annee_licence") : "" }}';

            $('#cycleSelect').on('change', function () {
                var cycle = $(this).val();
                $('#anneeSelect').empty();

                if (cycle == "0") {
                    for (let i = 1; i <= 3; i++) {
                        // Ajouter une option avec la valeur et le texte
                        var option = $('<option>', {
                            value: i,
                            text: i
                        });
                        // Sélectionner automatiquement l'option si elle correspond à la valeur de la requête
                        if (selectedYear == i) {
                            option.prop('selected', true);
                        }
                        $('#anneeSelect').append(option);
                    }
                } else if (cycle == "3") {
                    for (let i = 1; i <= 2; i++) {
                        // Ajouter une option avec la valeur et le texte
                        var option = $('<option>', {
                            value: i,
                            text: i
                        });
                        // Sélectionner automatiquement l'option si elle correspond à la valeur de la requête
                        if (selectedYear == i) {
                            option.prop('selected', true);
                        }
                        $('#anneeSelect').append(option);
                    }
                } else if (cycle == "5") {
                    for (let i = 1; i <= 3; i++) {
                        // Ajouter une option avec la valeur et le texte
                        var option = $('<option>', {
                            value: i,
                            text: i
                        });
                        // Sélectionner automatiquement l'option si elle correspond à la valeur de la requête
                        if (selectedYear == i) {
                            option.prop('selected', true);
                        }
                        $('#anneeSelect').append(option);
                    }
                }
            }).trigger('change'); // Ceci va déclencher l'événement change au chargement pour initialiser
        });

    </script>

@endsection