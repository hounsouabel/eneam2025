@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Les contrats d'un enseignant
@endsection
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
type="text/css" />
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        /* Animations personnalisées pour Select2 */
        .select2-container--default .select2-dropdown {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Style pour le texte de recherche */
        .select2-search--dropdown .select2-search__field::placeholder {
            color: #007bff !important;
            font-style: italic;
        }

        /* Amélioration de l'option sélectionnée */
        .select2-results__option[aria-selected="true"] {
            background-color: #e3f2fd !important;
            color: #1565c0 !important;
            font-weight: 600;
        }

        /* Scrollbar personnalisée pour la dropdown */
        .select2-results__options::-webkit-scrollbar {
            width: 6px;
        }

        .select2-results__options::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .select2-results__options::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 10px;
        }

        .select2-results__options::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }
    </style>

@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Gestion des contrats' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Contrats' }}
    @endslot
    @slot('route')
    {{ route('contrats.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    @php
        $etat = 0;
    @endphp
    <form action="{{ route('contrats.store') }}" method="post">
        @csrf
        <div class="border card rounded-0">
            <div class="card-body">
                <div class="live-preview">
                    <div class="py-2 row">
                        <div class="col-md-12">
                            <h6>Sélectionner un enseignant</h6>
                            <select style="height: 40px; font-size: small; padding: 10px;" class="select2-enseignant form-control"
                                name="enseignant" onchange="selectEnseignant(this)">
                                <option value="">Sélectionner un enseignant</option>
                                @foreach ($enseignants as $e)
                                    <option value="{{ encryptid($e->id) }}" {{ ($enseignant and $e->id == $enseignant->id) ? 'selected' : '' }}>{{ $e->nom . " " . $e->prenom}}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($enseignant)
                            <div class="col-md-12 mt-3">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('contrats.create', ['enseignant_id' => encryptid($enseignant->id)]) }}">
                                        <button type="button" class="btn btn-success add-btn">
                                            <i class="align-bottom ri-add-line me-1"></i> Créer un contrat
                                        </button>
                                    </a>
                                    <a href="{{ route('enseignants.show', ['enseignant' => encryptid($enseignant->id)]) }}"
                                        target="_blank">
                                        <button type="button"
                                            class="btn btn-primary rounded-0 btn-label waves-effect waves-light"><i
                                                class="align-middle ri-eye-line label-icon fs-16 me-2"></i> Voir les détails de
                                            l'enseignant </button>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Modal de confirmation -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    Voulez-vous vraiment supprimer ce contrat ?
                    <p class="text-danger">Toutes les données liées à ce contrat seront définitivement perdues.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <a href="#" id="deleteLink" class="btn btn-danger">Supprimer</a>
                </div>
            </div>
        </div>
    </div>

    @if($enseignant === null)
        <div class="alert alert-primary alert-dismissible alert-additional fade show mb-3" role="alert">
            <div class="alert-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="ri-alert-line fs-16 align-middle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading">Choisir un enseignant</h5>
                        <p class="mb-0">Veuillez choisir un enseignant dans la liste pour afficher tous ses contrats.</p>
                    </div>
                </div>
            </div>
            <div class="alert-content">
                <p class="mb-0">Assurez vous que vous avez créer tous les contrats de cet enseignant</p>
            </div>
        </div>
        <div class="border card rounded-0">
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('contrats.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>

                </div>
            </div>
        </div>
    @else
        @foreach ($contrats as $contrat)
            @if(count(getCoursByContrat($contrat->id)) > 0)
                @php
                    $etat += 1;
                @endphp

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <h4 class="card-title mb-0 flex-grow-1">
                                    {{ $contrat->numero ? $contrat->numero : 'Contrat sans numéro' }} - {{ $contrat->cycle->nom }} -
                                    Total : {{ getTotalHeureByContrat($contrat->id, $enseignant->id, $contrat->cycle_id) }}H
                                </h4>
                                @if (contratAUnFichier($contrat->id))
                                    <div style="margin-left: 10px" class="d-flex align-items-center">
                                        <h6 class="mb-0">
                                            <a class="text-muted"  href="{{ route('contrats.telecharger', ['contrat_id' => encryptid($contrat->id)]) }}"><i class="mdi mdi-download"></i> Fichier non signé.</a>
                                        </h6>
                                    </div>
                                @endif


                                <div class="flex-shrink-0">
                                    <div class="dropdown card-header-dropdown">
                                        <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            <span class="text-muted">Actions<i class="mdi mdi-dots-vertical"></i></span>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                            @if (contratAUnFichier($contrat->id))
                                                <a class="dropdown-item"
                                                    href="{{ route('contrats.imprimer_fichier', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                        class="mdi mdi-printer"></i> Imprimer</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('contrats.telecharger_fichier', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                        class="mdi mdi-download"></i> Télécharger</a>
                                            @else
                                                <a class="dropdown-item"
                                                    href="{{ route('contrats.imprimer', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                        class="mdi mdi-printer"></i> Imprimer</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('contrats.telecharger', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                        class="mdi mdi-download"></i> Télécharger</a>
                                            @endif

                                            <a class="dropdown-item"
                                                href="{{ route('contrats.edit', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                    class="mdi mdi-pencil-outline"></i> Modifier</a>
                                            <a class="dropdown-item"
                                                href="{{ route('contrats.sauvegarder', ['contrat_id' => encryptid($contrat->id)]) }}"><i
                                                    class="mdi mdi-content-save"></i> Sauvegarder</a>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal" data-id="{{ encryptid($contrat->id) }}">
                                                <i class="mdi mdi-trash-can-outline"></i> Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- end card header -->

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive table-card">
                                            <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr class="text-muted">
                                                        <th scope="col">Département</th>
                                                        <th scope="col">Filière</th>
                                                        <th scope="col">Classe</th>
                                                        <th scope="col">UE</th>
                                                        <th scope="col">ECUE</th>
                                                        <th scope="col">Masse</th>
                                                        <th scope="col">Date début</th>
                                                        <th scope="col">Date fin</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach (getCoursByContrat($contrat->id) as $cours)
                                                        <tr>
                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->departement->nom }}</td>
                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->code }}</td>
                                                            <td>{{ rechercherClasse($cours->classe_id)->code }}</td>
                                                            <td>{{ rechercherUe($cours->ue_id)->nom }}</td>
                                                            <td> {{ rechercherEcue($cours->ecue)->nom }}</td>
                                                            <td>{{ $cours->heure_theorique }}</td>
                                                            <td>{{ $cours->date_debut ? date('d/m/Y', strtotime($cours->date_debut)) : ''}}
                                                            </td>
                                                            <td>{{ $cours->date_fin ? date('d/m/Y', strtotime($cours->date_fin)) : ''}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody><!-- end tbody -->
                                            </table><!-- end table -->
                                        </div>
                                    </div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div><!-- end col -->


                </div>
            @endif

        @endforeach
    @endif

    @if($etat == 0 and $enseignant != null)
        <div class="alert alert-warning alert-dismissible alert-additional fade show mb-3" role="alert">
            <div class="alert-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="ri-alert-line fs-16 align-middle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading">Pas de contrat</h5>
                        <p class="mb-0">Aucun contrat n'a été trouvé pour cet enseigant.</p>
                    </div>
                </div>
            </div>
            <div class="alert-content">
                <p class="mb-0">Assurez vous que vous avez créé des contrats pour cet enseignant.</p>
            </div>
        </div>
        <div class="border card rounded-0">
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('contrats.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                    <a href="{{ route('contrats.index') }}" type="button"
                        class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Créer un contrat </a>

                </div>
            </div>
        </div>
    @endif




@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    {{-- Gestion de recherche enseignant avec select2 --}}
    <script>
        $(document).ready(function () {
            // Fonction pour initialiser Select2 sur les enseignants
            function initSelect2Enseignant() {
                $('.select2-enseignant').select2({
                    placeholder: "Tapez pour rechercher un enseignant...",
                    width: '100%',
                    tags: false,
                    minimumInputLength: 0,
                    language: {
                        noResults: function () {
                            return "Aucun enseignant trouvé";
                        },
                        searching: function () {
                            return "Recherche en cours...";
                        },
                        inputTooShort: function () {
                            return "Tapez pour rechercher...";
                        }
                    },
                    matcher: function (params, data) {
                        if ($.trim(params.term) === '') {
                            return data;
                        }
                        if (typeof data.text === 'undefined') {
                            return null;
                        }
                        var searchTerm = params.term.toLowerCase();
                        var optionText = data.text.toLowerCase();
                        if (optionText.indexOf(searchTerm) > -1) {
                            return data;
                        }
                        return null;
                    }
                });

                // Style pour les champs ECUE
                $('.select2-enseignant').next('.select2-container').find('.select2-selection--single').css({
                    'height': '40px',
                    'font-size': '14px',
                    'border': '1px solid #ced4da',
                    'border-radius': '0.375rem',
                    'line-height': '38px',
                    'padding-top': '6px'
                });

                // Style pour repositionner la flèche déroulante
                $('.select2-enseignant').next('.select2-container').find('.select2-selection__arrow').css({
                    'height': '38px',
                    'top': '50%',
                    'transform': 'translateY(-50%)',
                    'right': '10px'
                });

                // Gérer l'ouverture de chaque dropdown ECUE
                $('.select2-enseignant').off('select2:open').on('select2:open', function () {
                    setTimeout(function () {
                        $('.select2-search--dropdown .select2-search__field').css({
                            'border': '2px solid #007bff',
                            'border-radius': '8px',
                            'outline': 'none',
                            'padding': '8px 12px',
                            'font-size': '14px'
                        });
                        $('.select2-search--dropdown .select2-search__field').attr('placeholder', 'Rechercher un enseignant...');
                        $('.select2-search--dropdown .select2-search__field').focus();
                    }, 50);
                });
            }

            // Initialiser au chargement
            initSelect2Enseignant();

            // Observer les changements dans le DOM et réinitialiser Select2
            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.addedNodes.length > 0) {
                        // Vérifier si de nouveaux éléments select2-enseignant ont été ajoutés
                        mutation.addedNodes.forEach(function (node) {
                            if (node.nodeType === 1) { // Element node
                                const newSelects = $(node).find('.select2-enseignant');
                                if (newSelects.length > 0) {
                                    setTimeout(function () {
                                        // Détruire les anciennes instances Select2 s'il y en a
                                        newSelects.each(function () {
                                            if ($(this).hasClass('select2-hidden-accessible')) {
                                                $(this).select2('destroy');
                                            }
                                        });
                                        // Réinitialiser Select2
                                        initSelect2Enseignant();
                                    }, 100);
                                }
                            }
                        });
                    }
                });
            });

            // Observer les changements dans le conteneur du formulaire
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });

            // Fermer Select2 au scroll de la page
            $(window).on('scroll', function () {
                $('.select2-enseignant').select2('close');
            });
        });
    </script>

    <script>
        function selectEnseignant(selectObject) {
            var value = selectObject.value;
            let url = "{{ route('contrats.show', ':id') }}";
            url = url.replace(":id", value);
            document.location.href = url;
        }
    </script>

    <script>
        /* $(".delete-contrat").on("click", function (e) {
            e.preventDefault();
            Swal.fire({
                title: "Voulez-vous vraiment supprimer cet contrat ?",
                text: "Toutes les données liées à ce contrat seront définitivement perdues",
                icon: "error",
                confirmButtonText: "Supprimer",
                cancelButtonText: "Annuler",
                confirmButtonClass: "btn btn-danger w-xs me-2 mt-2",
                cancelButtonClass: "btn btn-info w-xs mt-2",
                showCancelButton: true,
                buttonsStyling: false,
                showCloseButton: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = $(this).attr('href');
                }
            });
        }); */

        $(document).ready(function () {
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button qui a déclenché le modal
                var id = button.data('id'); // Récupérer l'id depuis data-id

                // Modifier le lien pour pointer vers la bonne route
                var deleteLink = $('#deleteLink');
                deleteLink.attr('href', '{{ route("contrats.destroy", ["contrat_id" => ":id"]) }}'.replace(':id', id));
            });
        });
    </script>

@endsection