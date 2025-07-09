@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations d\'enseignements')

@section('css')
    <link href="{{ asset('assets/libs/choices.js/choices.js.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        .progress-bar {
            transition: width 1s ease-in-out;
        }
    </style>
@endsection

@section('content')

    @include('components.breadcrumb', [
        'title' => $titlepage ?? "Gestion evaluations d'enseignements",
        'li_1' => $title ?? 'formulaires',
        'route' => route('evaluations.index'),
        'subtitle' => $titlepage ?? 'Liste',
    ])

    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0"> Liste des evaluations d'enseignements
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('evaluations.afficher') }}" method="get">
                        <div class="row">

                            {{-- Select de classe --}}
                            <div class="col-md-6 mb-3">
                                <label for="classe_id" class="form-label">Classe</label>
                                <select name="classe_id" id="classe_id" class="form-select" autocomplete="off" data-choices
                                    data-choices-search-true>
                                    <option value="" selected>Sélectionner une classe</option>
                                    @foreach ($classes as $classe)
                                        <option value="{{ $classe->id }}"
                                            {{ request('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Select de cours --}}
                            <div class="col-md-6 mb-3">
                                <label for="cour_id" class="form-label">Cours</label>
                                <select name="cour_id" id="cour_id" class="form-select" disabled>
                                    <option value="">Sélectionner d'abord une classe</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">Afficher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (request()->has('cour_id'))
        {{-- Cards avec les statistiques --}}
        <div class="row">

            {{-- Nombre d'étudiants dans la classe --}}
            <div class="col-xl-4 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-primary-subtle rounded-2 fs-2">
                                    <i class="bx bx-user text-primary"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Total Étudiants</p>
                                <h4 class="fs-4 mb-3">{{ $totalStudents }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Nombre de formulaires remplies --}}
            <div class="col-xl-4 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-success-subtle rounded-2 fs-2">
                                    <i class="bx bx-check-circle text-success"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Soumissions</p>
                                <h4 class="fs-4 mb-3">{{ $submissionCount }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Taux de participation --}}
            <div class="col-xl-4 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-info-subtle rounded-2 fs-2">
                                    <i class="bx bx-bar-chart-alt-2 text-info"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Taux de Participation</p>
                                <h4 class="fs-4 mb-3">{{ $participationRate }}%</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Questions --}}
        @if ($submissionCount > 0)
            @foreach ($questionStats as $question)
                @if ($question['type'] === 'checkbox' && count($question['stats']) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">{{ $question['intitule'] }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                {{-- Graphique remplie via javascript --}}
                                <div class="col-lg-6">
                                    <div class="mt-4">
                                        <div id="chart-{{ $question['id'] }}"></div>
                                    </div>
                                </div>

                                {{-- Tableau de statistiques --}}
                                <div class="col-lg-6">
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-centered align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Option</th>
                                                    <th>Nombre de Réponses</th>
                                                    <th>Pourcentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($question['stats'] as $stat)
                                                    <tr>
                                                        <td>{{ $stat['choice'] }}</td>
                                                        <td class="text-center">{{ $stat['count'] }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1"
                                                                    style="min-width: 50px; margin-right: 10px;">
                                                                    <div class="progress progress-sm">
                                                                        <div class="progress-bar bg-primary"
                                                                            role="progressbar"
                                                                            style="width: {{ $stat['percentage'] }}%"
                                                                            aria-valuenow="{{ $stat['percentage'] }}"
                                                                            aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex-shrink-0"
                                                                    style="min-width: 40px; text-align: right;">
                                                                    <span>{{ $stat['percentage'] }}%</span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card">
                        @php
                            $count = count($question['reponses']);
                        @endphp
                        <div class="accordion" id="question-accordion-{{ $question['id'] }}">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="question-heading-{{ $question['id'] }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#question-collapse-{{ $question['id'] }}" aria-expanded="false"
                                        aria-controls="question-collapse-{{ $question['id'] }}">
                                        {{ $question['intitule'] }}
                                        <span class="text-muted ms-2">({{ $count }}
                                            réponse{{ $count > 1 ? 's' : '' }}
                                            reçue{{ $count > 1 ? 's' : '' }})</span>
                                    </button>
                                </h2>
                                <div id="question-collapse-{{ $question['id'] }}" class="accordion-collapse collapse"
                                    aria-labelledby="question-heading-{{ $question['id'] }}"
                                    data-bs-parent="#question-accordion-{{ $question['id'] }}">
                                    <div class="accordion-body">
                                        <div class="accordion accordion-flush" id="accordion-{{ $question['id'] }}">
                                            @foreach ($question['reponses'] as $index => $response)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header"
                                                        id="heading-{{ $question['id'] }}-{{ $index }}">
                                                        <button class="accordion-button collapsed" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-{{ $question['id'] }}-{{ $index }}"
                                                            aria-expanded="false"
                                                            aria-controls="collapse-{{ $question['id'] }}-{{ $index }}">
                                                            Réponse {{ $index + 1 }}
                                                            <span
                                                                class="text-muted ms-2">({{ Str::limit($response, 50) }})</span>
                                                        </button>
                                                    </h2>
                                                    <div id="collapse-{{ $question['id'] }}-{{ $index }}"
                                                        class="accordion-collapse collapse"
                                                        aria-labelledby="heading-{{ $question['id'] }}-{{ $index }}"
                                                        data-bs-parent="#accordion-{{ $question['id'] }}">
                                                        <div class="accordion-body">
                                                            <div class="bg-light p-3 rounded">
                                                                {{ $response }}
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
                    </div>
                @endif
            @endforeach
        @endif
    @endif
@endsection



@section('script')
    <script src="{{ asset('assets/libs/choices.js/choices.js.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const classeSelect = document.getElementById('classe_id');
            const courSelect = document.getElementById('cour_id');

            // Get current request values
            const currentClasseId = "{{ request('classe_id') }}";
            const currentCourId = "{{ request('cour_id') }}";

            // Initialize Choices.js for cour_id select (after DOM is ready)
            const courChoices = new Choices(courSelect, {
                searchEnabled: true,
                removeItemButton: false,
                shouldSort: false,
                position: 'bottom'
            });

            // Store all cours data with their classe_id attributes
            // {{-- blade-formatter-disable --}}
            const allCours = @json($programmations->map(function($programmation) {
                return [
                    'id' => $programmation->id,
                    'nom' => $programmation->ecueRelation->nom,
                    'classe_id' => $programmation->classe_id
                ];
            }));
            // {{-- blade-formatter-enable --}}

            // Function to update cours options based on selected classe
            function updateCoursOptions(selectedClasseId, preselectedCourId = null) {
                // Clear current choices
                courChoices.clearStore();

                if (selectedClasseId === '') {
                    // No classe selected
                    courChoices.setChoices([{
                        value: '',
                        label: 'Sélectionner d\'abord une classe',
                        selected: true
                    }], 'value', 'label', true);
                    courChoices.disable();
                } else {
                    // Filter cours by selected classe_id
                    const filteredCours = allCours.filter(cour => cour.classe_id == selectedClasseId);

                    if (filteredCours.length > 0) {
                        const coursChoices = [{
                            value: '',
                            label: 'Sélectionner un cours',
                            selected: !preselectedCourId
                        }];

                        filteredCours.forEach(cour => {
                            coursChoices.push({
                                value: cour.id,
                                label: cour.nom,
                                selected: preselectedCourId && cour.id == preselectedCourId
                            });
                        });

                        courChoices.setChoices(coursChoices, 'value', 'label', true);
                        courChoices.enable();

                        // Set the preselected value if provided
                        if (preselectedCourId) {
                            courChoices.setChoiceByValue(preselectedCourId);
                        }
                    } else {
                        courChoices.setChoices([{
                            value: '',
                            label: 'Aucun cours disponible pour cette classe',
                            selected: true
                        }], 'value', 'label', true);
                        courChoices.disable();
                    }
                }
            }

            // Initialize with current request values if they exist
            if (currentClasseId) {
                // Classe is already preselected in HTML, now update cours options
                updateCoursOptions(currentClasseId, currentCourId);
            } else {
                // No preselection, use default behavior
                courChoices.setChoices([{
                    value: '',
                    label: 'Sélectionner d\'abord une classe',
                    selected: true
                }], 'value', 'label', true);
                courChoices.disable();
            }

            // Event listener for classe changes
            classeSelect.addEventListener('change', function() {
                const selectedClasseId = this.value;
                updateCoursOptions(selectedClasseId);
            });

            // Initialiser les graphiques s'il y en a
            @if (isset($questionStats) && request()->has('cour_id'))
                const colors = ["#3e60d5", "#6c757d", "#47ad77", "#fa5c7c", "#ffbc00", "#39afd1", "#e3eaef",
                    "#313a46"
                ];

                @foreach ($questionStats as $question)
                    @if ($question['type'] === 'checkbox' && count($question['stats']) > 0)
                        const chart{{ $question['id'] }} = {
                            chart: {
                                height: 320,
                                type: 'pie',
                            },
                            series: {!! json_encode(collect($question['stats'])->pluck('count')->toArray()) !!},
                            labels: {!! json_encode(collect($question['stats'])->pluck('choice')->toArray()) !!},
                            colors: colors,
                            legend: {
                                show: true,
                                position: 'bottom',
                                horizontalAlign: 'center',
                                fontSize: '14px',
                                markers: {
                                    width: 10,
                                    height: 10,
                                }
                            },
                            responsive: [{
                                breakpoint: 600,
                                options: {
                                    chart: {
                                        height: 240
                                    },
                                    legend: {
                                        show: false
                                    },
                                }
                            }]
                        };

                        new ApexCharts(
                            document.querySelector("#chart-{{ $question['id'] }}"),
                            chart{{ $question['id'] }}
                        ).render();
                    @endif
                @endforeach
            @endif
        });
    </script>
@endsection
