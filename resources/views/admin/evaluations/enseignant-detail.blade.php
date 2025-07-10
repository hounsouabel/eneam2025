@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations d\'enseignements')

@section('css')
    <link href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}" rel="stylesheet" type="text/css">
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
                    <div class="card-title mb-0">Rechercher un enseignant </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('evaluations.enseignant.detail') }}" method="get">

                        <div class="row justify-content-center align-items-end">
                            <div class="col-md-8 mb-3">
                                <label for="enseignant_id" class="form-label">Enseignant</label>
                                <select name="enseignant_id" id="enseignant_id" class="form-select" autocomplete="off"
                                    data-choices data-choices-search-true>
                                    <option value="" selected>Sélectionner un enseignant</option>
                                    @foreach ($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}"
                                            {{ $enseignantId == $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->prenom . ' ' . $enseignant->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-primary"> <i class="mdi mdi-magnify"></i> Afficher</button>
                            </div>

                            @if ($enseignantId && $enseignantData)
                                <div class="col-md-2 mb-3">
                                    <a href="{{ route('evaluations.enseignant.detail.download', ['enseignant_id' => encryptid($enseignantId)]) }}"
                                        class="btn btn-secondary">
                                        <i class="mdi mdi-download"></i>
                                        Exporter PDF
                                    </a>
                                </div>
                            @endif
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    @if ($enseignantId && $enseignantData)
        <div class="col-12">
            <h4>{{ $enseignantData['prenom'] }} {{ $enseignantData['nom'] }}</h4>
        </div>

        <!-- Teacher Overview Statistics -->
        <div class="row mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Nombre de cours enseigné</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    {{ $enseignantData['total_cours'] }}
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-soft-info rounded-circle fs-2">
                                        <i class="fas fa-chalkboard-user text-info"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                @php
                                    $pluriel = $enseignantData['expected_submissions'] > 1 ? 's' : '';
                                @endphp
                                <p class="fw-medium text-muted mb-0"> Soumission{{ $pluriel }}
                                    attendue{{ $pluriel }}</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    {{ $enseignantData['expected_submissions'] }}</h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-soft-success rounded-circle fs-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">
                                    Taux de participation
                                </p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    {{ $enseignantData['overall_participation_rate'] }}%</h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-soft-warning rounded-circle fs-2">
                                        <i class="fas fa-file-alt text-warning"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0">Note globale</p>
                                @if ($enseignantData['teacher_rating'])
                                    <h2 class="mt-4 ff-secondary fw-semibold">
                                        {{ $enseignantData['teacher_rating'] }} / 10
                                    </h2>
                                @else
                                    <h4 class="mt-4 ff-secondary fw-semibold">
                                        Pas encore évalué
                                    </h4>
                                @endif
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-soft-primary rounded-circle fs-2">
                                        <i class="fas fa-chart-line text-primary"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Détails par Cours</h4>
                    </div>
                    <div class="card-body">
                        @if (count($coursDetail) > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th style="max-width: 200px;">Cours (ECUE)</th>
                                            <th style="max-width: 200px;">Cours (ECUE)</th>
                                            <th>Classe</th>
                                            <th class="text-center">Étudiants Total</th>
                                            <th class="text-center">Évaluations remplies</th>
                                            <th class="text-center">Taux Participation</th>
                                            <th class="text-center">Note du Cours</th>
                                            <th class="text-center">Détails</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($coursDetail as $cours)
                                            <tr>
                                                <td
                                                    style="max-width: 200px; word-wrap: break-word; overflow-wrap: break-word;">
                                                    {{ $cours['cours_nom'] }}</td>
                                                <td>{{ $cours['classe_nom'] }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        {{ $cours['total_students'] }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        {{ $cours['submissions'] }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <span
                                                            class="badge {{ $cours['participation_rate'] >= 80 ? 'bg-success' : ($cours['participation_rate'] >= 60 ? 'bg-warning' : 'bg-danger') }}">
                                                            {{ $cours['participation_rate'] }}%
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        @if ($cours['course_rating'])
                                                            <span
                                                                class="badge {{ $cours['course_rating'] >= 7 ? 'bg-success' : ($cours['course_rating'] >= 5 ? 'bg-warning' : 'bg-danger') }}">
                                                                {{ $cours['course_rating'] }} / 10
                                                            </span>
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('evaluations.afficher', ['cour_id' => encryptid(encryptid($cours['cours_id'])), 'classe_id' => encryptid(encryptid($cours['classe_id']))]) }}"
                                                        class="btn rounded-0 btn-sm btn-success" title="Voir">
                                                        <span class="mdi mdi-eye"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Aucun cours trouvé pour cet enseignant.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Veuillez sélectionner un enseignant pour voir ses statistiques détaillées.
        </div>
    @endif
@endsection

@section('script')
@endsection
