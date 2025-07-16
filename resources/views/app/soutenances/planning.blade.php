@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Planification des soutenances
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* Style des cards */
        .card-stat {
            transition: all 0.3s ease;
            border-left: 4px solid #3b82f6;
        }

        .card-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-stat .card-title {
            font-size: 0.9rem;
            color: #64748b;
        }

        .card-stat .fs-3 {
            color: #1e293b;
            font-weight: 600;
        }

        /* Style de la datatable */
        #planning-table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        /* Style de select2 et boutons tiers */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #e2e8f0;
        }

        .btn-action {
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .time-input {
            max-width: 120px;
        }

        #add-soutenance-row {
            transition: all 0.2s ease;
        }

        #add-soutenance-row:hover {
            transform: translateY(-2px);
        }

        .date-input {
            padding-top: 2rem !important; /* Corrigé : virgule remplacée par point-virgule */
        }

        /* Styles de select2 */
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #4b38b3;
            color: white;
        }

        /* Styles de la date */
        input.cur-year {
            background: #f8f9fa !important;
            color: #212529 !important;
        }

        .cycle-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: bold;
            color: #fff;
            text-align: center;
            font-size: 16px;
        }

        .cycle-licence {
            background-color: #cccccc; /* Bleu pour Licence */
        }

        .cycle-master {
            background-color: #cccccc; /* Vert pour Master */
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title') Planification @endslot
        @slot('li_1') Soutenances @endslot
        @slot('route') {{ route('soutenances.planning') }} @endslot
        @slot('subtitle') Par jour @endslot
    @endcomponent

    <div><!-- Cards Stats -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-primary">
                                    <i class="ri-file-list-3-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-primary">Soutenances</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-primary"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-soutenances">0</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-secondary">
                                    <i class="ri-door-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-secondary">Salles occupées</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-secondary"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-salles">0</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-warning">
                                    <i class="ri-group-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-warning">Jurys</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-warning"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-jurys">0</span>
                        </div>
                    </div>
                </div>
            </div></div>
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header">
            <div class="row">
                <!-- Date -->
                <div class="col-md-4">
                    <label for="planning-date" class="form-label fw-semibold fs-4">Date de planification</label>
                    <div class="date-picker-container d-flex align-items-center">
                        <i class="ri-calendar-line text-primary fs-1 me-2"></i>
                        <input type="text" id="planning-date" class="date-input fs-5" placeholder="Choisir une date"
                            autocomplete="off">
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="cycle" class="form-label fw-semibold fs-4">Cycle</label>
                    <div class="d-flex align-items-center">
                        <i class="mdi mdi-school-outline text-secondary fs-1 me-2"></i>
                        <select class="form-select fs-6 mt-1" name="cycle" required>
                            <option value="">Tous les cycles</option>
                            <option value="licence">Licence</option>
                            <option value="master">Master</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            {{-- <!-- Cards Stats -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-primary">
                                    <i class="ri-file-list-3-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-primary">Soutenances</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-primary"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-soutenances">0</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-secondary">
                                    <i class="ri-door-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-secondary">Salles occupées</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-secondary"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-salles">0</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat position-relative" style="min-height: 90px;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4 text-warning">
                                    <i class="ri-group-line fs-1"></i>
                                </span>
                                <span class="card-title mb-0 fw-light text-uppercase text-warning">Jurys</span>
                            </div>
                            <span class="fs-1 fw-semibold text-end position-absolute text-warning"
                                style="right: 1.5rem; bottom: 1rem;" id="stat-jurys">0</span>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Liste des soutenances</h5>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top"
                        style="width:100%;">
                        <thead>
                            <tr>
                                <th width="25%">Thème</th>
                                <th width="15%">Étudiant(s)</th>
                                {{-- <th width="10%">Filière</th> --}}
                                <th width="20%">Jury</th>
                                <th width="5%">Salle</th>
                                <th width="12%">Date</th>
                                <th width="8%">Heure</th>
                                <th width="5%%">Cycle</th>
                                {{-- @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                    <th width="20px">Actions</th>
                                @endif --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($soutenances as $soutenance)
                                <tr>
                                    <td class="fw-semibold"><i class="ri-book-line label-icon text-primary align-middle fs-4 "></i> {{ $soutenance->binome?->memoire?->theme}}</td>
                                    <td>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        {{ $soutenance->binome->etudiant1 ? ( $soutenance->binome->etudiant1->nom ?? 'N/A' ).' '. ( $soutenance->binome->etudiant1->prenoms ?? '' ) : '' }} <br/>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        {{ $soutenance->binome->etudiant2 ? ( $soutenance->binome->etudiant2->nom ?? 'N/A' ).' '. ( $soutenance->binome->etudiant2->prenoms ?? '' ) : '' }}
                                    </td>
                                    {{-- <td>{{ $soutenance->binome?->etudiant1?->classe?->filiere?->code}}</td> --}}
                                    <td>
                                        @if ($soutenance->binome->etudiant1->classe->cycle->code == 'L')
                                            <i class="ri-team-line label-icon align-middle fs-5"></i> {{ $soutenance->president?->civilite . ' ' . $soutenance->president?->nom . ' ' . $soutenance->president?->prenom}} <br/>
                                            <i class="ri-team-line label-icon align-middle fs-5"></i> {{ $soutenance->vicePresident?->civilite . ' ' . $soutenance->vicePresident?->nom . ' ' . $soutenance->vicePresident?->prenom}} <br/>

                                        @endif
                                    </td>
                                    <td style="text-align: center" class="text-primary fs-5">{{ $soutenance->salle?->nom }}</td>
                                    <td><i class="ri-calendar-line label-icon align-middle fs-4"></i> {{ $soutenance->date->translatedFormat('j M Y') }}</td>
                                    <td><i class="ri-time-line label-icon align-middle fs-4"></i> {{ $soutenance->heure->format('H:i') }}</td>
<td style="text-align: center">
                        
                                        <span class="cycle-circle cycle-licence ">
                                            {{ $soutenance->binome->etudiant1->classe->cycle->code }}
                                        </span>
                                    </td>
                                        

                                </tr>
                            @endforeach
                        </tbody>
                
                    </table>
                           {{--  <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top"
                                style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="40%">Thème</th>
                                        <th width="20%">Jury</th>
                                        <th width="15%">Salle</th>
                                        <th width="15%">Heure</th>
                                        <th width="10%">Cycle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table> --}}
                        </div>
                    </div>
    </div>

    <!-- Accordion pour les deux tables -->
    {{-- <div class="accordion" id="planningAccordion"> --}}
        <!-- Premier item : Liste des soutenances -->
        {{-- <div class="accordion-item"> --}}
            {{-- <h2 class="accordion-header" id="headingSoutenances">
                <button class="accordion-button fs-15 text-black-50" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseSoutenances" aria-expanded="true" aria-controls="collapseSoutenances">
                    <i class="fas fa-list-alt me-2"></i> Liste des soutenances
                </button>
            </h2> --}}
            {{-- <div id="collapseSoutenances" class="accordion-collapse collapse show" aria-labelledby="headingSoutenances"
                data-bs-parent="#planningAccordion"> --}}
                {{-- <div class="accordion-body"> --}}
                    {{-- <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Liste des soutenances</h5>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top"
                                style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="40%">Thème</th>
                                        <th width="20%">Jury</th>
                                        <th width="15%">Salle</th>
                                        <th width="15%">Heure</th>
                                        <th width="10%">Cycle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Rempli dynamiquement via JavaScript --}}
                                {{--</tbody>
                            </table>
                        </div>
                    </div> --}}
                {{-- </div> --}}
            {{-- </div> --}}
        {{-- </div> --}}

        <!-- Deuxième item : Enregistrement de soutenance(s) -->
        {{-- <div class="accordion-item">
            <h2 class="accordion-header" id="headingPlanning">
                <button class="accordion-button fs-15 text-black-50 collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsePlanning" aria-expanded="false" aria-controls="collapsePlanning">
                    <i class="fas fa-list-alt me-2"></i> Enregistrement de soutenance(s)
                </button>
            </h2>
            <div id="collapsePlanning" class="accordion-collapse collapse" aria-labelledby="headingPlanning"
                data-bs-parent="#planningAccordion">
                <div class="accordion-body">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header">
                            <div class="row"> --}}
                                <!-- Date -->
                                {{-- <div class="col-md-4">
                                    <label for="planning-date-form" class="form-label fw-semibold fs-4">Date de planification</label>
                                    <div class="date-picker-container d-flex align-items-center">
                                        <i class="ri-calendar-line text-primary fs-1 me-2"></i>
                                        <input type="text" id="planning-date-form" class="date-input fs-5" placeholder="Choisir une date"
                                            autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="cycle-form" class="form-label fw-semibold fs-4">Cycle</label>
                                    <div class="d-flex align-items-center">
                                        <i class="mdi mdi-school-outline text-secondary fs-1 me-2"></i>
                                        <select class="form-select fs-6 mt-1" id="cycle-form" name="cycle" required>
                                            <option value="licence">Licence</option>
                                            <option value="master">Master</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form id="planning-form" method="POST" action="{{ route('soutenances.storePlanning') }}">
                                @csrf
                                <input type="hidden" name="date" id="form-date">
                                <div class="border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="planning-table"
                                                class="table table-bordered dt-responsive nowrap table-striped align-middle"
                                                style="width:100%;">
                                                <thead>
                                                    <tr>
                                                        <th>Thème</th>
                                                        <th>Président</th>
                                                        <th class="jury-licence">Vice-Président</th>
                                                        <th class="jury-master">Examinateur</th>
                                                        <th class="jury-master">Rapporteur</th>
                                                        <th>Salle</th>
                                                        <th>Heure</th>
                                                        <th width="5%">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="border-top-0"> --}}
                                                    {{-- Rempli dynamiquement --}}
                                                {{-- </tbody>
                                            </table>
                                        </div>

                                        <div class="border-top">
                                            <button class="btn btn-primary" id="add-soutenance-row">
                                                <i class="ri-add-line"></i> Ajouter une soutenance
                                            </button>
                                        </div>
                                    </div>
                                </div> --}}
                                <!-- Boutons hors du form -->
                                {{-- <div class="card-footer">
                                    <div class="row">
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('soutenances.index') }}" type="button"
                                                class="btn btn-secondary d-flex align-items-center justify-content-center gap-2"
                                                style="height: 40px;">
                                                <i class="ri-arrow-left-line label-icon fs-"></i> Annuler
                                            </a>
                                            <button type="submit"
                                                class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                                style="height: 40px;">
                                                <i class="ri-save-line label-icon align-middle fs-3"></i>
                                                <span class="text-btn">Enregistrer</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div --}}
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteSoutenanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger-subtle">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment supprimer cette soutenance ?</p>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirm-delete-soutenance">Supprimer</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Datatables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>

    <!-- Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
    <script>
        // Initialiser Flatpickr pour les deux champs de date
        flatpickr("#planning-date", {
            locale: "fr",
            allowInput: true,
            clickOpens: true,
            onOpen: function () {
                document.querySelector('.date-picker-container').classList.add('is-open');
            },
            onClose: function () {
                document.querySelector('.date-picker-container').classList.remove('is-open');
            }
        });

        flatpickr("#planning-date-form", {
            locale: "fr",
            allowInput: true,
            clickOpens: true,
            dateFormat: "Y-m-d",
            defaultDate: new Date(), // Date d'aujourd'hui
            onChange: function (selectedDates, dateStr) {
                $('#form-date').val(dateStr); // Synchroniser avec le champ caché
            },
            onOpen: function () {
                document.querySelector('.date-picker-container').classList.add('is-open');
            },
            onClose: function () {
                document.querySelector('.date-picker-container').classList.remove('is-open');
            }
        });

        // Variables à injecter côté serveur
        const themes = @json($themes ?? []);
        const enseignants = @json($enseignants ?? []);
        const salles = @json($salles ?? []);

        // Log des données pour diagnostic
        console.log('Themes:', themes);
        console.log('Enseignants:', enseignants);
        console.log('Salles:', salles);

        // Initialisation DataTable
        let planningTable = $('#planning-table').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.0.7/i18n/fr-FR.json'
            },
            columnDefs: [
                { targets: -1, orderable: false }
            ],
            initComplete: function () {
                // Ajouter une ligne vide par défaut
                planningTable.row.add(generateRow({ heure: '08:00' })).draw();
                $('.select2').select2({ width: '100%', placeholder: 'Sélectionner' });
                $('.heure-input').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    allowInput: true
                });
                $('<style>')
                    .text(`
                        .dataTables_length select { width: 65px !important; padding-left:0 !important; }
                        table.dataTable thead th.sorting:before,
                        table.dataTable thead th.sorting_asc:before,
                        table.dataTable thead th.sorting_desc:before,
                        table.dataTable thead th.sorting:after,
                        table.dataTable thead th.sorting_asc:after,
                        table.dataTable thead th.sorting_desc:after {
                            margin: 0 !important;
                            padding: 0 !important;
                            top: 50% !important;
                            transform: translateY(-50%) !important;
                        }
                    `)
                    .appendTo('head');
                updateTableHeadersAndRows();
            }
        });

        // Fonction pour filtrer les thèmes par cycle
        function getFilteredThemes(cycle) {
            if (!cycle || cycle === '') return themes; // Retourner tous les thèmes si aucun cycle
            return themes.filter(t => t.cycle.toLowerCase() === (cycle === 'licence' ? 'l' : 'm'));
        }

        // Fonction pour générer une ligne
        function generateRow(soutenance = {}) {
            const cycle = $('#cycle-form').val();
            const filteredThemes = getFilteredThemes(cycle);
            return [
                `<div>
                    <select class="form-select select2 theme-select" name="theme[]" required>
                        <option value="">Sélectionner un thème</option>
                        ${filteredThemes.map(t => `<option value="${t.id}" ${t.id == soutenance.theme_id ? 'selected' : ''}>${t.theme}</option>`).join('')}
                    </select>
                </div>`,
                `<select class="form-select select2 president-select" name="president[]" required>
                    <option value="">Sélectionner un président</option>
                    ${enseignants.map(e => `<option value="${e.id}" ${e.id == soutenance.president_id ? 'selected' : ''}>${e.nom} ${e.prenoms}</option>`).join('')}
                </select>`,
                `<select class="form-select select2 vice-president-select" name="vice_president[]">
                    <option value="">Sélectionner un vice-président</option>
                    ${enseignants.map(e => `<option value="${e.id}" ${e.id == soutenance.vice_president_id ? 'selected' : ''}>${e.nom} ${e.prenoms}</option>`).join('')}
                </select>`,
                `<select class="form-select select2 examinateur-select" name="examinateur[]">
                    <option value="">Sélectionner un examinateur</option>
                    ${enseignants.map(e => `<option value="${e.id}" ${e.id == soutenance.examinateur_id ? 'selected' : ''}>${e.nom} ${e.prenoms}</option>`).join('')}
                </select>`,
                `<select class="form-select select2 rapporteur-select" name="rapporteur[]">
                    <option value="">Sélectionner un rapporteur</option>
                    ${enseignants.map(e => `<option value="${e.id}" ${e.id == soutenance.rapporteur_id ? 'selected' : ''}>${e.nom} ${e.prenoms}</option>`).join('')}
                </select>`,
                `<select class="form-select select2 salle-select" name="salle[]" required>
                    <option value="">Sélectionner une salle</option>
                    ${salles.map(s => `<option value="${s.id}" ${s.id == soutenance.salle_id ? 'selected' : ''}>${s.nom}</option>`).join('')}
                </select>`,
                `<input type="text" class="form-control heure-input" name="heure[]" value="${soutenance.heure ?? ''}" placeholder="HH:MM" required>`,
                `<div class="d-flex justify-content-center align-items-center" style="height:100%;">
                    <button type="button" class="btn btn-danger btn-sm">
                        <i class="ri-delete-bin-2-line"></i>
                    </button>
                </div>`
            ];
        }

        // Fonction pour charger les soutenances pour une date
        function fetchSoutenances(date, cycle) {
            $.ajax({
                url: "{{ route('soutenances.byDate') }}",
                method: 'GET',
                data: {
                    date: date,
                    cycle: cycle
                },
                success: function (data) {
                    const exampleTable = $('#example').DataTable();
                    exampleTable.clear();
                    data.soutenances.forEach(soutenance => {
                        const themeHtml = `<i class="ri-book-line label-icon text-primary align-middle fs-4"></i> ${soutenance.binome?.memoire?.theme ?? 'N/A'}`;
                        let juryHtml = 'Aucun jury';
                        if (soutenance.president) {
                            juryHtml = `<i class="ri-team-line label-icon align-middle fs-5"></i> ${soutenance.president.civilite} ${soutenance.president.nom} ${soutenance.president.prenom}`;
                            if (soutenance.vice_president) {
                                juryHtml += `<br><i class="ri-team-line label-icon align-middle fs-5"></i> ${soutenance.vice_president.civilite} ${soutenance.vice_president.nom} ${soutenance.vice_president.prenom}`;
                            }
                            if (soutenance.examinateur) {
                                juryHtml += `<br><i class="ri-team-line label-icon align-middle fs-5"></i> ${soutenance.examinateur.civilite} ${soutenance.examinateur.nom} ${soutenance.examinateur.prenom}`;
                            }
                            if (soutenance.rapporteur) {
                                juryHtml += `<br><i class="ri-team-line label-icon align-middle fs-5"></i> ${soutenance.rapporteur.civilite} ${soutenance.rapporteur.nom} ${soutenance.rapporteur.prenom}`;
                            }
                        }
                        const salleHtml = soutenance.salle?.nom ?? 'N/A';
                        const heure = new Date(soutenance.heure).toLocaleTimeString('fr-FR', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        const heureHtml = `<i class="ri-time-line label-icon align-middle fs-4"></i> ${heure}`;
                        const cycleCode = soutenance.binome?.etudiant1?.classe?.cycle?.code ?? '?';
                        const cycleHtml = `<span class="cycle-circle cycle-${cycleCode.toLowerCase() === 'l' ? 'licence' : 'master'}">${cycleCode}</span>`;
                        exampleTable.row.add([
                            themeHtml,
                            juryHtml,
                            salleHtml,
                            heureHtml,
                            cycleHtml
                        ]);
                    });
                    exampleTable.draw();
                    $('#stat-soutenances').text(data.stats.total || 0);
                    $('#stat-salles').text(data.stats.salles || 0);
                    $('#stat-jurys').text(data.stats.jurys || 0);
                },
                error: function (xhr) {
                    console.error('Erreur lors du chargement des soutenances:', xhr);
                    alert('Une erreur est survenue lors du chargement des données.');
                }
            });
        }

        // Fonction pour gérer la visibilité des colonnes en fonction du cycle
        function updateTableHeadersAndRows() {
            const cycle = $('#cycle-form').val();
            console.log('Cycle sélectionné:', cycle);

            // Mettre à jour l'en-tête
            if (cycle === 'licence') {
                $('#planning-table th.jury-licence').css('display', '');
                $('#planning-table th.jury-master').css('display', 'none');
            } else if (cycle === 'master') {
                $('#planning-table th.jury-licence').css('display', 'none');
                $('#planning-table th.jury-master').css('display', '');
            } else {
                $('#planning-table th.jury-licence').css('display', '');
                $('#planning-table th.jury-master').css('display', '');
            }

            // Mettre à jour les lignes existantes
            $('#planning-table tbody tr').each(function () {
                const $row = $(this);
                const $vicePresidentCell = $row.find('.vice-president-select').closest('td');
                const $examinateurCell = $row.find('.examinateur-select').closest('td');
                const $rapporteurCell = $row.find('.rapporteur-select').closest('td');

                console.log('Mise à jour ligne:', {
                    cycle: cycle,
                    vicePresidentVisible: $vicePresidentCell.is(':visible'),
                    examinateurVisible: $examinateurCell.is(':visible'),
                    rapporteurVisible: $rapporteurCell.is(':visible')
                });

                if (cycle === 'licence') {
                    $vicePresidentCell.css('display', '');
                    $examinateurCell.css('display', 'none');
                    $rapporteurCell.css('display', 'none');
                } else if (cycle === 'master') {
                    $vicePresidentCell.css('display', 'none');
                    $examinateurCell.css('display', '');
                    $rapporteurCell.css('display', '');
                } else {
                    $vicePresidentCell.css('display', '');
                    $examinateurCell.css('display', '');
                    $rapporteurCell.css('display', '');
                }

                // Mettre à jour le select des thèmes
                const $themeSelect = $row.find('.theme-select');
                const currentValue = $themeSelect.val();
                const filteredThemes = getFilteredThemes(cycle);
                $themeSelect.empty().append('<option value="">Sélectionner un thème</option>');
                filteredThemes.forEach(t => {
                    $themeSelect.append(`<option value="${t.id}" ${t.id == currentValue ? 'selected' : ''}>${t.theme}</option>`);
                });
                $themeSelect.select2({ width: '100%', placeholder: 'Sélectionner' });
            });
        }

        // Initialisation jQuery
        $(document).ready(function () {
            // Initialisation Select2
            $('.select2').select2({
                width: '100%',
                placeholder: 'Sélectionner'
            });

            // Chargement initial des données
            fetchSoutenances('', '');

            // Événement pour changement de date ou cycle dans le premier accordion
            $('#planning-date, select[name="cycle"]').on('change', function () {
                const selectedDate = $('#planning-date').val();
                const selectedCycle = $('select[name="cycle"]').val();
                console.log(`Filtrage avec Date: "${selectedDate}", Cycle: "${selectedCycle}"`);
                fetchSoutenances(selectedDate, selectedCycle);
            });

            // Événement pour changement de cycle dans le formulaire
            $('#cycle-form').on('change', function () {
                console.log('Changement de cycle, mise à jour du tableau...');
                updateTableHeadersAndRows();
                // Reconstruire les lignes pour garantir la bonne visibilité
                const currentRows = planningTable.rows().data().toArray();
                planningTable.clear().draw();
                if (currentRows.length === 0) {
                    planningTable.row.add(generateRow({ heure: '08:00' })).draw();
                } else {
                    currentRows.forEach((row, index) => {
                        const heure = $(row[6]).val() || `0${8 + index}:00`;
                        planningTable.row.add(generateRow({ heure: heure })).draw();
                    });
                }
                $('.select2').select2({ width: '100%', placeholder: 'Sélectionner' });
                $('.heure-input').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    allowInput: true
                });
                updateTableHeadersAndRows(); // Réappliquer pour garantir la visibilité
            });

            // Ajouter une soutenance
            $('#add-soutenance-row').on('click', function () {
                let lastHour = null;
                $('.heure-input').each(function () {
                    const val = $(this).val();
                    if (val) lastHour = val;
                });

                let nextHour = "08:00";
                if (lastHour) {
                    let [h, m] = lastHour.split(':').map(Number);
                    h = (h + 1) % 24;
                    nextHour = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}`;
                }

                const newRow = generateRow({ heure: nextHour });
                planningTable.row.add(newRow).draw();
                $('.select2').select2({ width: '100%', placeholder: 'Sélectionner' });
                $('.heure-input').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    allowInput: true
                });

                setTimeout(() => {
                    const lastRow = planningTable.row(planningTable.rows().count() - 1);
                    const node = lastRow.node();
                    $(node).find('select[name="theme[]"]').focus();
                    updateTableHeadersAndRows();
                }, 50);
            });

            // Suppression d'une soutenance
            let rowToDelete = null;
            $('#planning-table tbody').on('click', '.btn-danger', function () {
                rowToDelete = $(this).closest('tr');
                $('#deleteSoutenanceModal').modal('show');
            });

            $('#confirm-delete-soutenance').on('click', function () {
                if (rowToDelete) {
                    planningTable.row(rowToDelete).remove().draw();
                    rowToDelete = null;
                }
                $('#deleteSoutenanceModal').modal('hide');
            });

            // Initialiser la visibilité au chargement
            updateTableHeadersAndRows();
        });
    </script>
@endsection