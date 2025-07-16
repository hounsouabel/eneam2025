@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des soutenances
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet" />
    <style>
        .cycle-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 10px;
            height: 40px;
            border-radius: 10%;
            font-weight: bold;
            color: #fff;
            text-align: center;
            font-size: 16px;
        }
        .cycle-licence {
            color: #5c4bb9;
            background-color: #cccccc;
        }
        .cycle-master {
            background-color: #cccccc;
        }
        .not-validated {
            color: red;
        }
        /* Styles copiés depuis le fichier fourni pour Select2 */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #e2e8f0;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #4b38b3;
            color: white;
        }
        /* Style pour Flatpickr */
        input.cur-year {
            background: #f8f9fa !important;
            color: #212529 !important;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Gestion des soutenances
        @endslot
        @slot('li_1')
            Soutenances
        @endslot
        @slot('route')
            {{ route('soutenances.index') }}
        @endslot
        @slot('subtitle')
            Liste
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des étudiants ayant validé leur année
                    </div>
                    <a class="d-flex align-items-center gap-2 btn btn-primary" href="{{ route('soutenances.planning') }}">
                        <i class="ri-eye-line"></i>
                        <span>Voir les soutenances planifiées</span>
                    </a>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top" style="width:100%;">
                        <thead>
                            <tr>
                                <th width="25%">Thème</th>
                                <th width="15%">Étudiant</th>
                                <th width="15%">Binôme</th>
                                <th width="5%">Classe</th>
                                <th width="5%">Cycle</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($etudiants as $etudiant)
                                @php
                                    $binome = $etudiant->binomeAsEtudiant1 ?: $etudiant->binomeAsEtudiant2;
                                    $otherEtudiant = $binome ? ($binome->etudiant1_id == $etudiant->id ? $binome->etudiant2 : $binome->etudiant1) : null;
                                    $isOtherValidated = $otherEtudiant ? ($otherEtudiant->deliberationNote && $otherEtudiant->deliberationNote->annee_validee) : true;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">
                                        <i class="ri-book-line label-icon text-primary align-middle fs-4"></i>
                                        {{ $binome?->memoire?->theme ?? 'N/A' }}
                                    </td>
                                    <td>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        {{ $etudiant->nom . ' ' . ($etudiant->prenoms ?? '') }}
                                    </td>
                                    <td>
                                        <i class="ri-user-line label-icon align-middle fs-5"></i>
                                        <span class="{{ !$isOtherValidated ? 'not-validated' : '' }}">
                                            {{ $otherEtudiant ? ($otherEtudiant->nom . ' ' . ($otherEtudiant->prenoms ?? '')) : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $etudiant->classe?->nom }}
                                    </td>
                                    <td style="text-align: center">
                                        <span class="cycle-circle {{ $etudiant->classe?->cycle?->code == 'L' ? 'cycle-licence' : 'cycle-master' }}">
                                            {{ $etudiant->classe?->cycle?->nom ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group rounded-0" role="group">
                                            <div style="margin-right: 5px;">
                                                <button type="button" 
                                                        class="btn rounded-1 btn-sm btn-icon btn-warning"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#planSoutenanceModal"
                                                        data-id="{{ $etudiant->id }}"
                                                        data-cycle="{{ $etudiant->classe?->cycle?->code ?? 'M' }}">
                                                    <i class="mdi mdi-calendar-plus"></i>
                                                </button>
                                            </div>
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('soutenances.edit', encrypt($etudiant->id)) }}"
                                                    class="btn rounded-1 btn-sm btn-icon btn-warning">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            </div>
                                            <button type="button" 
                                                    class="btn rounded-1 btn-sm ms-1 btn-icon btn-danger"
                                                    title="Supprimer" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#confirmDeleteModal"
                                                    data-id="{{ $etudiant->id }}">
                                                <i class="ri-delete-bin-2-line"></i>
                                            </button>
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

    <!-- Modal pour planifier la soutenance -->
    <div class="modal fade" id="planSoutenanceModal" tabindex="-1" aria-labelledby="planSoutenanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="planSoutenanceForm" method="POST" action="{{ route('soutenances.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="planSoutenanceModalLabel">Planifier une soutenance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-lg-4">
                                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="date" 
                                       class="form-control flatpickr-date cur-year @error('date') is-invalid @enderror" 
                                       id="date" 
                                       placeholder="Sélectionner une date"
                                       required>
                                @error('date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="heure" class="form-label">Heure <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="heure" 
                                       class="form-control flatpickr-time cur-year @error('heure') is-invalid @enderror" 
                                       id="heure" 
                                       placeholder="Sélectionner une heure"
                                       required>
                                @error('heure')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="salle_id" class="form-label">Salle <span class="text-danger">*</span></label>
                                <select name="salle_id" 
                                        id="salle_id" 
                                        class="form-select select2 @error('salle_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Sélectionner une salle</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                                    @endforeach
                                </select>
                                @error('salle_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-lg-4">
                                <label for="president_id" class="form-label">Président <span class="text-danger">*</span></label>
                                <select name="president_id" 
                                        id="president_id" 
                                        class="form-select select2 @error('president_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Sélectionner un président</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">
                                            {{ $enseignant->civilite . ' ' . $enseignant->nom . ' ' . $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('president_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 licence-field" id="vice-president-field">
                                <label for="vice_president_id" class="form-label">Vice-Président <span class="text-danger">*</span></label>
                                <select name="vice_president_id" 
                                        id="vice_president_id" 
                                        class="form-select select2 @error('vice_president_id') is-invalid @enderror">
                                    <option value="">Sélectionner un vice-président</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">
                                            {{ $enseignant->civilite . ' ' . $enseignant->nom . ' ' . $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vice_president_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 master-field" id="examinateur-field" style="display: none;">
                                <label for="examinateur_id" class="form-label">Examinateur <span class="text-danger">*</span></label>
                                <select name="examinateur_id" 
                                        id="examinateur_id" 
                                        class="form-select select2 @error('examinateur_id') is-invalid @enderror">
                                    <option value="">Sélectionner un examinateur</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">
                                            {{ $enseignant->civilite . ' ' . $enseignant->nom . ' ' . $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('examinateur_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row master-field" id="rapporteur-row" style="display: none;">
                            <div class="mb-3 col-lg-4">
                                <label for="rapporteur_id" class="form-label">Rapporteur <span class="text-danger">*</span></label>
                                <select name="rapporteur_id" 
                                        id="rapporteur_id" 
                                        class="form-select select2 @error('rapporteur_id') is-invalid @enderror">
                                    <option value="">Sélectionner un rapporteur</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">
                                            {{ $enseignant->civilite . ' ' . $enseignant->nom . ' ' . $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rapporteur_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Planifier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation pour la suppression -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer cette soutenance ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>

    <!-- Script pour gérer la suppression, Select2 et Flatpickr -->
    <script>
        $(document).ready(function () {
            // Initialiser Select2 pour tous les <select> dans le modal
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Sélectionner',
                allowClear: true,
                minimumResultsForSearch: 1, // Activer la barre de recherche même pour une seule option
                dropdownParent: $('#planSoutenanceModal'), // Attacher au modal pour éviter les problèmes de z-index
                language: {
                    noResults: function () {
                        return "Aucun résultat trouvé";
                    },
                    searching: function () {
                        return "Recherche en cours...";
                    }
                }
            });

            // Initialiser Flatpickr pour le champ date
            $('.flatpickr-date').flatpickr({
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                locale: 'fr',
                allowInput: true,
                placeholder: 'Sélectionner une date'
            });

            // Initialiser Flatpickr pour le champ heure
            $('.flatpickr-time').flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                time_24hr: true,
                allowInput: true,
                placeholder: 'Sélectionner une heure'
            });

            // Gérer la suppression avec modal
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '{{ route("soutenances.destroy", ":id") }}'.replace(':id', id));
            });

            // Gérer l'affichage du modal de planification
            $('#planSoutenanceModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var cycle = button.data('cycle');
                var form = $('#planSoutenanceForm');
                form.attr('action', '{{ route("soutenances.store") }}/' + id);

                // Réinitialiser Select2 et Flatpickr
                $('.select2').val(null).trigger('change');
                $('.flatpickr-date').val('').trigger('change');
                $('.flatpickr-time').val('').trigger('change');

                if (cycle === 'L') {
                    $('.licence-field').show();
                    $('.master-field').hide();
                    $('#vice_president_id').prop('required', true);
                    $('#examinateur_id').prop('required', false);
                    $('#rapporteur_id').prop('required', false);
                    $('#rapporteur-row').hide();
                } else {
                    $('.licence-field').hide();
                    $('.master-field').show();
                    $('#vice_president_id').prop('required', false);
                    $('#examinateur_id').prop('required', true);
                    $('#rapporteur_id').prop('required', true);
                    $('#rapporteur-row').show();
                }
            });

            // Réinitialiser Select2 et Flatpickr lors de la fermeture du modal
            $('#planSoutenanceModal').on('hidden.bs.modal', function () {
                $('.select2').val(null).trigger('change');
                $('.flatpickr-date').val('').trigger('change');
                $('.flatpickr-time').val('').trigger('change');
            });
        });
    </script>
@endsection