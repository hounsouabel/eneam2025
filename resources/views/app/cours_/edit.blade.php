@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('css')
    {{--
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" /> --}}

    {{-- add --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
        type="text/css" />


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

@section('title')
    Table de spécification - {{ $classe->nom }}
@endsection

@php
    $semestresData = collect(getSemestre($classe->niveau))->map(fn($s) => ['numero' => $s, 'ues' => []]);
@endphp

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Table de spécification' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Gestion de cours' }}
    @endslot
    @slot('route')
    {{ route('cours_.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Modification' }}
    @endslot
    @endcomponent

    <form action="{{ route('cours_.copier') }}" method="POST">
        @csrf
        <input type="hidden" name="departement_id" value="{{$departement->id}}">
        <input type="hidden" name="classe" value="{{ $classe->id }}" />
        <div class="border card rounded-0">
            <div class="card-body">
                <div class="row">
                    <label for="" class="form-label">Copier les TS à partir d'une autre classe</label>
                    <div class="col-12">
                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                            <div class="flex-grow-1">
                                <select style="height: 40px; padding-left: 10px; font-size: small;"
                                    class="select2-classe form-control" style="height: 43px; font-size: small;"
                                    name="source_classe" required>
                                    <option value="">Selectionner une classe</option>
                                    @foreach ($classes as $c)
                                        @if($c->id != $classe->id && $c->niveau == $classe->niveau)
                                            <option value="{{ $c->id }}">{{ $c->nom }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="mt-3 mt-lg-0" style="margin-left: 10px;">
                                <button type="submit" style="height: 40px;"
                                    class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                                        class="align-middle ri-check-line label-icon fs-16 me-2"></i> Copier</button>
                            </div>
                        </div><!-- end card header -->
                    </div>
                    <!--end col-->
                </div>
            </div>
        </div>
    </form>
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div x-data="formManager({{ json_encode($semestresDataArray) }})" x-ref="formComponent">
        <form action="{{ route('cours_.store', $classe->id) }}" method="post">
            @csrf
            @method('POST')
            <input type="hidden" name="classe" value="{{ $classe->id }}" />
            {{--
            <pre x-text="JSON.stringify(semestres, null, 2)"></pre> --}}
            <template x-for="(semestre, sIndex) in semestres" :key="sIndex">
                <div class="card border mb-4">
                    <div class="card-header">
                        <h4>Semestre <span x-text="semestre.numero"></span></h4>
                    </div>
                    <div class="card-body" x-data>
                        <!-- UE Loop -->
                        <template x-for="(ue, ueIndex) in semestre.ues" :key="ueIndex">
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-md-2">
                                            <label>Code UE</label>
                                            <input style="height: 40px; font-size: small;" type="text" class="form-control"
                                                :name="`programmation${semestre . numero}[${ueIndex}][code_ue]`"
                                                x-model="ue.code_ue" placeholder="Code UE">
                                            {{-- <small x-show="!ue.code_ue" class="text-danger">Ce champ est
                                                requis.</small> --}}
                                        </div>
                                        <div class="col-md-8">
                                            <label>Unité d'Enseignement</label>
                                            <select style="height: 40px; font-size: small;"
                                                class="form-select form-control select2-ue"
                                                :name="`programmation${semestre . numero}[${ueIndex}][ue]`" x-model="ue.ue">
                                                <option value="">Sélectionner une UE</option>
                                                @foreach ($ues as $ueOption)
                                                    <option value="{{ $ueOption->id }}">{{ $ueOption->nom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label>Crédit</label>
                                            <input style="height: 40px; font-size: small;" type="number"
                                                class="form-control" required
                                                :name="`programmation${semestre . numero}[${ueIndex}][credit]`"
                                                x-model="ue.credit">
                                        </div>
                                    </div>


                                    <!-- ECUEs Loop -->
                                    <div x-data>
                                        <template x-for="(ecue, ecueIndex) in ue.ecues" :key="ecueIndex">
                                            <div class="row mb-2 mt-2">
                                                <hr>
                                                <div class="col-md-2">
                                                    <input style="height: 40px; font-size: small;" type="text"
                                                        class="form-control" placeholder="Code EC"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][code_ecue]`"
                                                        x-model="ecue.code_ecue">
                                                </div>
                                                <div class="col-md-3">
                                                    <select style="height: 40px; font-size: small;"
                                                        class="form-select select2-ecue"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][ecue]`"
                                                        x-model="ecue.ecue">
                                                        <option value="">Sélectionner un EC</option>
                                                        @foreach ($ecues as $ecueOption)
                                                            <option value="{{ $ecueOption->id }}">{{ $ecueOption->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <select style="height: 40px; font-size: small;"
                                                        class="form-select select2-enseignant"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][enseignant]`"
                                                        x-model="ecue.enseignant">
                                                        <option value="">Sélectionner un enseignant</option>
                                                        @foreach (getEnseignantsByUfr(getUfr()->id) as $ens)
                                                            <option value="{{ $ens->id }}">{{ $ens->nom }} {{ $ens->prenom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input required style="height: 40px; font-size: small;" type="number"
                                                        class="form-control" placeholder="Masse"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][masse]`"
                                                        x-model="ecue.masse">
                                                </div>
                                                <div class="col-md-2 text-start">
                                                    <button style="height: 40px; font-size: small;" type="button"
                                                        class="btn btn-outline-danger btn-md "
                                                        @click="openModal(() => ue.ecues.splice(ecueIndex, 1), 'Voulez-vous vraiment supprimer ce EC ?')"
                                                        {{-- @click="ue.ecues.splice(ecueIndex, 1)" --}}>Supprimer le
                                                        EC</button>
                                                </div>
                                            </div>
                                        </template>

                                        <div class="text-start">
                                            <button type="button" class="btn btn-secondary btn-md"
                                                @click="ue.ecues.push({ code_ecue: '', ecue: '', enseignant: '', masse: '' })">Ajouter
                                                EC</button>
                                        </div>
                                    </div>
                                    <div class="col-md mt-4">
                                        <button type="button" class="btn btn-danger btn-md"
                                            @click="openModal(() => semestre.ues.splice(ueIndex, 1), 'Voulez-vous vraiment supprimer cette UE ?')">Supprimer
                                            l'UE</button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <button type="button" class="btn btn-primary" @click="semestre.ues.push({
                                                                code_ue: '',
                                                                ue: '',
                                                                credit: '',
                                                                ecues: [
                                                                    { code_ecue: '', ecue: '', enseignant: '', masse: '' }
                                                                ]
                                                            })">Ajouter une UE</button>
                    </div>
                </div>
            </template>

            <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                <a href="{{ route('cours_.index') }}" type="button"
                    class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                        class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>
        </form>
        {{-- Modal de confirmation Bootstrap --}}
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body" x-text="modalMessage">
                        Voulez-vous vraiment supprimer cette UE ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-danger"
                            @click="confirmDelete(); bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal')).hide()">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <!-- Alpine.js -->
    <script defer src="{{URL::asset('build/js/pages/alpine.min.js')}}"></script>
    {{--
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script> --}}


    {{-- Gestion de modal --}}
    <script>
        function formManager(initialSemestres) {
            return {
                semestres: initialSemestres,
                showConfirmation: false,
                pendingAction: null,

                openModal(action, message = 'Êtes-vous sûr ?') {
                    this.pendingAction = action;
                    this.showConfirmation = true;
                    this.modalMessage = message;

                    // Bootstrap 5 way to show modal
                    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                    modal.show();
                },

                confirmDelete() {
                    if (this.pendingAction) {
                        this.pendingAction();
                        this.pendingAction = null;
                    }
                    this.showConfirmation = false;
                }
            }
        }
    </script>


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

    {{-- Gestion de recherche UE avec select2 --}}
    <script>
        $(document).ready(function () {
            // Fonction pour initialiser Select2 sur les UE
            function initSelect2UE() {
                $('.select2-ue').select2({
                    placeholder: "Tapez pour rechercher une UE...",
                    width: '100%',
                    tags: false,
                    minimumInputLength: 0,
                    language: {
                        noResults: function () {
                            return "Aucune UE trouvée";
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

                // Style pour les champs UE
                $('.select2-ue').next('.select2-container').find('.select2-selection--single').css({
                    'height': '40px',
                    'font-size': '14px',
                    'border': '1px solid #ced4da',
                    'border-radius': '0.375rem',
                    'line-height': '38px',
                    'padding-top': '6px'
                });

                // Style pour repositionner la flèche déroulante
                $('.select2-ue').next('.select2-container').find('.select2-selection__arrow').css({
                    'height': '38px',
                    'top': '50%',
                    'transform': 'translateY(-50%)',
                    'right': '10px'
                });

                // Gérer l'ouverture de chaque dropdown UE
                $('.select2-ue').off('select2:open').on('select2:open', function () {
                    setTimeout(function () {
                        $('.select2-search--dropdown .select2-search__field').css({
                            'border': '2px solid #007bff',
                            'border-radius': '8px',
                            'outline': 'none',
                            'padding': '8px 12px',
                            'font-size': '14px'
                        });
                        $('.select2-search--dropdown .select2-search__field').attr('placeholder', 'Rechercher une UE...');
                        $('.select2-search--dropdown .select2-search__field').focus();
                    }, 50);
                });
            }

            // Initialiser au chargement
            initSelect2UE();

            // Observer les changements dans le DOM pour UE
            const observerUE = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.addedNodes.length > 0) {
                        mutation.addedNodes.forEach(function (node) {
                            if (node.nodeType === 1) { // Element node
                                const newSelects = $(node).find('.select2-ue');
                                if (newSelects.length > 0) {
                                    setTimeout(function () {
                                        // Détruire les anciennes instances Select2 s'il y en a
                                        newSelects.each(function () {
                                            if ($(this).hasClass('select2-hidden-accessible')) {
                                                $(this).select2('destroy');
                                            }
                                        });
                                        // Réinitialiser Select2
                                        initSelect2UE();
                                    }, 100);
                                }
                            }
                        });
                    }
                });
            });

            // Observer les changements dans le conteneur du formulaire
            observerUE.observe(document.body, {
                childList: true,
                subtree: true
            });

            // Fermer Select2 au scroll de la page
            $(window).on('scroll', function () {
                $('.select2-ue').select2('close');
            });
        });
    </script>

    {{-- Gestion de recherche ECUE avec select2 --}}
    <script>
        $(document).ready(function () {
            // Fonction pour initialiser Select2 sur les ECUE
            function initSelect2ECUE() {
                $('.select2-ecue').select2({
                    placeholder: "Tapez pour rechercher un ECUE...",
                    width: '100%',
                    tags: false,
                    minimumInputLength: 0,
                    language: {
                        noResults: function () {
                            return "Aucun ECUE trouvé";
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
                $('.select2-ecue').next('.select2-container').find('.select2-selection--single').css({
                    'height': '40px',
                    'font-size': '14px',
                    'border': '1px solid #ced4da',
                    'border-radius': '0.375rem',
                    'line-height': '38px',
                    'padding-top': '6px'
                });

                // Style pour repositionner la flèche déroulante
                $('.select2-ecue').next('.select2-container').find('.select2-selection__arrow').css({
                    'height': '38px',
                    'top': '50%',
                    'transform': 'translateY(-50%)',
                    'right': '10px'
                });

                // Gérer l'ouverture de chaque dropdown ECUE
                $('.select2-ecue').off('select2:open').on('select2:open', function () {
                    setTimeout(function () {
                        $('.select2-search--dropdown .select2-search__field').css({
                            'border': '2px solid #007bff',
                            'border-radius': '8px',
                            'outline': 'none',
                            'padding': '8px 12px',
                            'font-size': '14px'
                        });
                        $('.select2-search--dropdown .select2-search__field').attr('placeholder', 'Rechercher un ECUE...');
                        $('.select2-search--dropdown .select2-search__field').focus();
                    }, 50);
                });
            }

            // Initialiser au chargement
            initSelect2ECUE();

            // Observer les changements dans le DOM pour ECUE
            const observerECUE = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.addedNodes.length > 0) {
                        mutation.addedNodes.forEach(function (node) {
                            if (node.nodeType === 1) { // Element node
                                const newSelects = $(node).find('.select2-ecue');
                                if (newSelects.length > 0) {
                                    setTimeout(function () {
                                        // Détruire les anciennes instances Select2 s'il y en a
                                        newSelects.each(function () {
                                            if ($(this).hasClass('select2-hidden-accessible')) {
                                                $(this).select2('destroy');
                                            }
                                        });
                                        // Réinitialiser Select2
                                        initSelect2ECUE();
                                    }, 100);
                                }
                            }
                        });
                    }
                });
            });

            // Observer les changements dans le conteneur du formulaire
            observerECUE.observe(document.body, {
                childList: true,
                subtree: true
            });

            // Fermer Select2 au scroll de la page
            $(window).on('scroll', function () {
                $('.select2-ecue').select2('close');
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{--
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script> --}}
@endsection