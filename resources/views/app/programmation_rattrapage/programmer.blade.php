
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation Session Rattrapages - {{ $cours->classe->nom }} - Semestre {{ $cours->semestre }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css')}}">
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
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Programmation des cours' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Programmations' }}
    @endslot
    @slot('route')
    {{ route('programmation_rattrapage.index') }}
    @endslot
    @slot('subtitle')
    {{ 'Session rattrapage' }}
    @endslot
    @endcomponent

    <form id="programmation-form" action="{{ route('programmation_rattrapage.update') }}" method="post">
        @csrf
        <input type="hidden" name="cours" value="{{ $cours->id }}">

        <div class="border card rounded-0">
            <div class="card-header">
                <h2 class="card-title">{{ $cours->ue->nom }}</h2>
            </div>
            <div class="card-body">
                <!-- Choix du type de programmation -->
                <div class="mb-4">
                    <h6 class="mb-3">Type de programmation :</h6>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type_programmation" id="programmation_ecue"
                            value="ecue" checked>
                        <label class="form-check-label" for="programmation_ecue">
                            <i class="ri-list-check me-2"></i> Programmer par ECUE
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type_programmation" id="programmation_bloc"
                            value="bloc">
                        <label class="form-check-label" for="programmation_bloc">
                            <i class="ri-stack-line me-2"></i> Programmer toute l'UE en bloc
                        </label>
                    </div>
                </div>

                <div class="live-preview">
                    <!-- Programmation en bloc pour toute l'UE -->
                    <div id="programmation-bloc-content" style="display: none;">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="card-title mb-0 text-white">
                                    <i class="ri-book-line me-2"></i>
                                    Programmation globale de l'UE : {{ $cours->ue->nom }}
                                    <small class="ms-2">({{ $ecues->sum('heure_theorique') }}H au total)</small>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="py-2 row">
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Enseignant principal <span
                                                class="text-danger">*</span></label>
                                        <select class="form-control select2" style="padding-top: 5px" id="enseignant_select"
                                            required name="enseignant_global">
                                            <option value=""></option>
                                            @foreach(getEnseignantsByUfr(getUfr()->id) as $enseignant)
                                                <option value="{{ $enseignant->id }}">
                                                    {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date de démarrage <span
                                                class="text-danger">*</span></label>
                                        <input  required style="height: 40px; font-size: small;" type="text"
                                            name="date_debut_global" class="form-control datepicker"
                                            data-provider="flatpickr" data-date-format="d/m/Y">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                        <input  required style="height: 40px; font-size: small;" type="text"
                                            name="date_fin_global" class="form-control datepicker" data-provider="flatpickr"
                                            data-date-format="d/m/Y">
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_debut_global" class="form-control timepicker"
                                            data-provider="flatpickr" data-enable-time="true" data-no-calendar="true"
                                            data-date-format="H:i">
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_fin_global" class="form-control timepicker"
                                            data-provider="flatpickr" data-enable-time="true" data-no-calendar="true"
                                            data-date-format="H:i">
                                    </div>
                                    
                                    <div class="mb-3 col-md-5">
                                        <label class="form-label">Date de composition du rattrapage</label>
                                        <input style="height: 40px; font-size: small;" type="text"
                                            name="date_composition_global" class="form-control datetimepicker"
                                            data-provider="flatpickr" data-date-format="d/m/Y H:i">
                                    </div>

                                    <div class="mb-3 col-md-5">
                                        <label class="form-label">Salle de composition du rattrapage</label>
                                        <select style="height: 40px; font-size: small;" name="salle_global"
                                            class="form-control select2-salle">
                                            <option value="">Sélectionner une salle</option>
                                            @foreach($salles as $salle)
                                                <option value="{{ $salle->nom }}">
                                                    Salle {{ $salle->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Salle de la classe</label>
                                        <input readonly 
                                                style="height: 40px; font-size: small; background-color: #f8f9fa; cursor: not-allowed;" 
                                                type="text"
                                                name="salle_classe_global" 
                                                value="{{ $cours->classe->salle ?? 'Aucune salle attribuée' }}"
                                                class="form-control"
                                                placeholder="Salle de la classe">
                                    </div>
                                
                                    
                                    

                                    <!-- Liste des ECUE pour information -->
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <h6><i class="ri-information-line me-2"></i>ECUE concernés :</h6>
                                            <ul class="mb-0">
                                                @foreach($ecues as $ecue)
                                                    <li>
                                                        <strong>{{ $ecue->ecue ? rechercherEcue($ecue->ecue)->nom : 'ECUE sans nom' }}</strong>
                                                        ({{ $ecue->heure_theorique }}H)
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Programmation par ECUE (existant) -->
                    <div id="programmation-ecue-content" >
                        @if($ecues && $ecues->count() > 0)
                            @foreach($ecues as $ecue)
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            {{ $ecue->ecue ? rechercherEcue($ecue->ecue)->nom : 'ECUE sans nom' }}
                                            ({{ $ecue->heure_theorique }}H)
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="py-2 row">
                                            <div class="mb-3 col-md-12">
                                                <label class="form-label">Enseignant <span class="text-danger">*</span></label>
                                                <select class="form-select select2-enseignant" name="enseignant[{{ $ecue->id }}]">
                                                    <option value="">Sélectionner un enseignant</option>
                                                    @foreach(getEnseignantsByUfr(getUfr()->id) as $enseignant)
                                                        <option value="{{ $enseignant->id }}" {{ $ecue->enseignant == $enseignant->id ? 'selected' : '' }}>
                                                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3 col-md-4">
                                                <label class="form-label">Date de démarrage <span
                                                        class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="date_debut[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_debut) ? \Carbon\Carbon::parse($ecue->date_debut)->format('d/m/Y') : '' }}"
                                                    class="form-control datepicker" data-provider="flatpickr"
                                                    data-date-format="d/m/Y">
                                            </div>

                                            <div class="mb-3 col-md-4">
                                                <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="date_fin[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_fin) ? \Carbon\Carbon::parse($ecue->date_fin)->format('d/m/Y') : '' }}"
                                                    class="form-control datepicker" data-provider="flatpickr"
                                                    data-date-format="d/m/Y">
                                            </div>

                                            <div class="mb-3 col-md-2">
                                                <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="plage_debut[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->plage_debut) ? \Carbon\Carbon::parse($ecue->plage_debut)->format('H:i') : '' }}"
                                                    class="form-control timepicker" data-provider="flatpickr"
                                                    data-enable-time="true" data-no-calendar="true" data-date-format="H:i">
                                            </div>

                                            <div class="mb-3 col-md-2">
                                                <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="plage_fin[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->plage_fin) ? \Carbon\Carbon::parse($ecue->plage_fin)->format('H:i') : '' }}"
                                                    class="form-control timepicker" data-provider="flatpickr"
                                                    data-enable-time="true" data-no-calendar="true" data-date-format="H:i">
                                            </div>

                                            <div class="mb-3 col-md-5">
                                                <label class="form-label">Date de composition du rattrapage</label>
                                                <input style="height: 40px; font-size: small;" type="text"
                                                    name="date_composition[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_composition) ? \Carbon\Carbon::parse($ecue->date_composition)->format('d/m/Y H:i') : '' }}"
                                                    class="form-control datetimepicker" data-provider="flatpickr"
                                                    data-date-format="d/m/Y H:i">
                                            </div>

                                            <div class="mb-3 col-md-5">
                                                <label class="form-label">Salle de composition du rattrapage</label>
                                                <select style="height: 40px; font-size: small;" name="salle[{{ $ecue->id }}]"
                                                    class="form-control select2-salle-ecue">
                                                    <option value="">Sélectionner une salle</option>
                                                    @foreach($salles as $salle)
                                                        <option value="{{ $salle->nom }}" {{ ($ecue->salle ?? '') == $salle->nom ? 'selected' : '' }}>
                                                           Salle {{ $salle->nom }}                                                           
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3 col-md-2">
                                                <label class="form-label">Salle de la classe</label>
                                                <input readonly 
                                                        style="height: 40px; font-size: small; background-color: #f8f9fa; cursor: not-allowed;" 
                                                        type="text"
                                                        name="salle_classe_global" 
                                                        value="{{ $cours->classe->salle ?? 'Aucune salle attribuée' }}"
                                                        class="form-control"
                                                        placeholder="Salle de la classe">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-warning">
                                <i class="ri-alert-line me-2"></i>
                                Aucun ECUE trouvé pour cette UE.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('programmation_rattrapage.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light">
                        <i class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light">
                        <i class="align-middle ri-check-line label-icon fs-16 me-2"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </form>

@endsection


@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>


    <script>
        $(document).ready(function () {
            // Initialiser Select2 pour la sélection SIMPLE d'enseignant avec recherche
            $('#enseignant_select').select2({
                placeholder: "Tapez pour rechercher un enseignant...",
                width: '100%',
                tags: false, // Pas de création de nouvelles options
                minimumInputLength: 0, // Recherche dès le premier caractère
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
                // Fonction de recherche personnalisée
                matcher: function (params, data) {
                    // Si pas de terme de recherche, afficher tout
                    if ($.trim(params.term) === '') {
                        return data;
                    }

                    // Si pas de texte dans l'option, ignorer
                    if (typeof data.text === 'undefined') {
                        return null;
                    }

                    // Recherche insensible à la casse dans le nom et prénom
                    var searchTerm = params.term.toLowerCase();
                    var optionText = data.text.toLowerCase();

                    if (optionText.indexOf(searchTerm) > -1) {
                        return data;
                    }

                    return null;
                }
            });

            // Attendre que la dropdown s'ouvre pour appliquer les styles
            $('#enseignant_select').on('select2:open', function () {
                setTimeout(function () {
                    // Style simple pour le champ de recherche dans la dropdown
                    $('.select2-search--dropdown .select2-search__field').css({
                        'border': '2px solid #007bff',
                        'border-radius': '8px',
                        'outline': 'none',
                        'padding': '8px 12px',
                        'font-size': '14px'
                    });

                    // Style pour le placeholder du champ de recherche
                    $('.select2-search--dropdown .select2-search__field').attr('placeholder', 'Rechercher un enseignant...');

                    // Focus automatique sur le champ de recherche
                    $('.select2-search--dropdown .select2-search__field').focus();
                }, 50);
            });

            // Style personnalisé pour un look plus moderne
            $('.select2-selection--single').css({
                'height': '40px',
                'font-size': '14px',
                'border': '1px solid #ced4da',
                'border-radius': '0.375rem',
                'line-height': '38px',
                'padding-top': '6px',
            });

            // Style pour repositionner la flèche déroulante
            $('#enseignant_select').next('.select2-container').find('.select2-selection__arrow').css({
                'height': '38px',
                'top': '50%',
                'transform': 'translateY(-50%)',
                'right': '10px'
            });

            // Fermer Select2 au scroll de la page
            $(window).on('scroll', function () {
                $('#enseignant_select').select2('close');
            });

            // Style pour le champ de recherche
            $('.select2-search__field').css({
                'font-size': '14px',
                'padding': '8px'
            });

            // Style pour les options de la dropdown
            $('.select2-results__option').css({
                'padding': '8px 12px',
                'font-size': '14px'
            });
        });
    </script>


    <script>
            
        $(document).ready(function() {
            console.log('Document ready'); // Debug
            
            /* // Initialize Select2
            $('.select2-enseignant').select2({
                tags: false,
                placeholder: "Sélectionner un enseignantT",
            }); */

            // Gestion du changement de type de programmation
            $('input[name="type_programmation"]').on('change', function() {
                console.log('Radio changed to:', $(this).val()); // Debug
                
                if ($(this).val() === 'bloc') {
                    $('#programmation-bloc-content').show();
                    $('#programmation-ecue-content').hide();
                    console.log('Showing bloc content'); // Debug
                    
                    // Désactiver les champs ECUE et activer les champs globaux
                    $('#programmation-ecue-content input, #programmation-ecue-content select').prop('required', false);
                    /* $('#programmation-bloc-content input, #programmation-bloc-content select').prop('required', true); */
                    
                } else if ($(this).val() === 'ecue') {
                    $('#programmation-bloc-content').hide();
                    $('#programmation-ecue-content').show();
                    console.log('Showing ECUE content'); // Debug
                    
                    // Activer les champs ECUE et désactiver les champs globaux
                    $('#programmation-bloc-content input, #programmation-bloc-content select').prop('required', false);
                    /* $('#programmation-ecue-content input, #programmation-ecue-content select').prop('required', true); */
                    
                    
                    // Initialiser Select2 pour les champs ECUE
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
                        matcher: function(params, data) {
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

                    // Fermer Select2 au scroll de la page
                    $(window).on('scroll', function () {
                        $('.select2-enseignant').select2('close');
                    });

                    // Gérer l'ouverture de chaque dropdown ECUE
                    $('.select2-enseignant').on('select2:open', function() {
                        setTimeout(function() {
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
            });

            // Initialiser à l'état par défaut
            $('input[name="type_programmation"]:checked').trigger('change');

            // Soumission du formulaire avec transformation des données
            $('form').on('submit', function(e) {
                if ($('input[name="type_programmation"]:checked').val() === 'bloc') {
                    e.preventDefault();
                    
                    // Récupération des valeurs pour le mode BLOC
                    const enseignantGlobal = $('select[name="enseignant_global"]').val();
                    const dateDebutGlobal = $('input[name="date_debut_global"]').val();
                    const dateFinGlobal = $('input[name="date_fin_global"]').val();
                    const plageDebutGlobal = $('input[name="plage_debut_global"]').val();
                    const plageFinGlobal = $('input[name="plage_fin_global"]').val();

                    // VALIDATION CÔTÉ CLIENT - CHAMPS OBLIGATOIRES
                    let errors = [];

                    if (!enseignantGlobal || enseignantGlobal === '') {
                        errors.push('L\'enseignant est obligatoire');
                        $('select[name="enseignant_global"]').focus();
                    }

                    if (!dateDebutGlobal || dateDebutGlobal.trim() === '') {
                        errors.push('La date de démarrage est obligatoire');
                        if (errors.length === 1) $('input[name="date_debut_global"]').focus();
                    }

                    if (!dateFinGlobal || dateFinGlobal.trim() === '') {
                        errors.push('La date de fin est obligatoire');
                        if (errors.length === 1) $('input[name="date_fin_global"]').focus();
                    }

                    if (!plageDebutGlobal || plageDebutGlobal.trim() === '') {
                        errors.push('L\'heure de début est obligatoire');
                        if (errors.length === 1) $('input[name="plage_debut_global"]').focus();
                    }

                    if (!plageFinGlobal || plageFinGlobal.trim() === '') {
                        errors.push('L\'heure de fin est obligatoire');
                        if (errors.length === 1) $('input[name="plage_fin_global"]').focus();
                    }

                    // VALIDATION DES DATES - Date fin > Date début
                    if (dateDebutGlobal && dateFinGlobal) {
                        const debut = new Date(dateDebutGlobal.split('/').reverse().join('-'));
                        const fin = new Date(dateFinGlobal.split('/').reverse().join('-'));

                        if (fin <= debut) {
                            errors.push('La date de fin doit être postérieure à la date de début');
                            if (errors.length === 1) $('input[name="date_fin_global"]').focus();
                        }
                    }

                    // VALIDATION DES HEURES - Heure fin > Heure début
                    if (plageDebutGlobal && plageFinGlobal) {
                        if (plageFinGlobal <= plageDebutGlobal) {
                            errors.push('L\'heure de fin doit être postérieure à l\'heure de début');
                            if (errors.length === 1) $('input[name="plage_fin_global"]').focus();
                        }
                    }

                    // Si des erreurs, afficher et arrêter la soumission
                    if (errors.length > 0) {
                        alert('Veuillez corriger les erreurs suivantes :\n\n• ' + errors.join('\n• '));
                        return false;
                    }

                    // Si validation OK, continuer avec la transformation des données
                    const dateCompositionGlobal = $('input[name="date_composition_global"]').val();
                    const salleGlobal = $('select[name="salle_global"]').val();
                    
                    $('select[name="enseignant_global"], input[name="date_debut_global"], input[name="date_fin_global"], input[name="plage_debut_global"], input[name="plage_fin_global"], input[name="date_composition_global"], select[name="salle_global"]').remove();

                    @foreach($ecues as $index => $ecue)
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'enseignant[{{ $ecue->id }}]',
                            value: enseignantGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'date_debut[{{ $ecue->id }}]',
                            value: dateDebutGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'date_fin[{{ $ecue->id }}]',
                            value: dateFinGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'plage_debut[{{ $ecue->id }}]',
                            value: plageDebutGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'plage_fin[{{ $ecue->id }}]',
                            value: plageFinGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'date_composition[{{ $ecue->id }}]',
                            value: dateCompositionGlobal
                        }).appendTo('form');

                        $('<input>').attr({
                            type: 'hidden',
                            name: 'salle[{{ $ecue->id }}]',
                            value: salleGlobal
                        }).appendTo('form');
                    @endforeach
                    
                    // Maintenant soumettre le formulaire
                    this.submit();
                } else if ($('input[name="type_programmation"]:checked').val() === 'ecue') {
                    e.preventDefault();

                    let errors = [];
                    let firstErrorField = null;

                    // Liste des champs obligatoires avec leurs labels
                    const requiredFields = [
                        { selector: 'select[name^="enseignant["]', label: 'L\'enseignant' },
                        { selector: 'input[name^="date_debut["]', label: 'La date de démarrage' },
                        { selector: 'input[name^="date_fin["]', label: 'La date de fin' },
                        { selector: 'input[name^="plage_debut["]', label: 'L\'heure de début' },
                        { selector: 'input[name^="plage_fin["]', label: 'L\'heure de fin' }
                    ];

                    // Validation des champs obligatoires
                    requiredFields.forEach(field => {
                        $(field.selector).each(function() {
                            const $this = $(this);
                            const value = $this.val();
                            const ecueName = $this.closest('.card').find('.card-title').text().trim();

                            if (!value || value.trim() === '') {
                                errors.push(`${field.label} pour "${ecueName}" est obligatoire`);
                                if (!firstErrorField) firstErrorField = $this;
                            }
                        });
                    });

                    // Validation des plages de dates
                    $('input[name^="date_debut["]').each(function() {
                        const $dateDebut = $(this);
                        const ecueId = $dateDebut.attr('name').match(/\[(\d+)\]/)[1];
                        const $dateFin = $(`input[name="date_fin[${ecueId}]"]`);
                        const ecueName = $dateDebut.closest('.card').find('.card-title').text().trim();

                        const dateDebut = $dateDebut.val();
                        const dateFin = $dateFin.val();

                        if (dateDebut && dateFin) {
                            const debut = new Date(dateDebut.split('/').reverse().join('-'));
                            const fin = new Date(dateFin.split('/').reverse().join('-'));

                            if (fin <= debut) {
                                errors.push(`La date de fin doit être postérieure à la date de début pour "${ecueName}"`);
                                if (!firstErrorField) firstErrorField = $dateFin;
                            }
                        }
                    });

                    // Validation des plages horaires
                    $('input[name^="plage_debut["]').each(function() {
                        const $plageDebut = $(this);
                        const ecueId = $plageDebut.attr('name').match(/\[(\d+)\]/)[1];
                        const $plageFin = $(`input[name="plage_fin[${ecueId}]"]`);
                        const ecueName = $plageDebut.closest('.card').find('.card-title').text().trim();

                        const plageDebut = $plageDebut.val();
                        const plageFin = $plageFin.val();

                        if (plageDebut && plageFin && plageFin <= plageDebut) {
                            errors.push(`L'heure de fin doit être postérieure à l'heure de début pour "${ecueName}"`);
                            if (!firstErrorField) firstErrorField = $plageFin;
                        }
                    });

                    // Gestion des erreurs
                    if (errors.length > 0) {
                        if (firstErrorField) {
                            firstErrorField.focus();
                            if (firstErrorField.hasClass('select2-enseignant')) {
                                firstErrorField.select2('open');
                            }
                        }
                        alert('Veuillez corriger les erreurs suivantes :\n\n• ' + errors.join('\n• '));
                        return false;
                    }

                    this.submit();
                }
            });
        });
    </script>

    <script src="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/flatpickr/flatpickr_fr.js')}}"></script>

    <script>
        // Initialize Flatpickr with DateTime functionality
        flatpickr(".datetimepicker", {
            enableTime: true,
            dateFormat: "d/m/Y H:i",
            time_24hr: true,
            enableSeconds: false,
            locale: "fr",
        });

        flatpickr(".datepicker", {
            enableTime: false,
            dateFormat: "d/m/Y",
            locale: "fr",
        });

        flatpickr(".timepicker", {
            enableTime: true,
            noCalendar: true,
            enableSeconds: false,
            dateFormat: "H:i",
            locale: "fr",
        });
    </script>
@endsection