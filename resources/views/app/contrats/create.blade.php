@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
Etablissement d'un nouveau contrat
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

<form action="{{ route('contrats.store') }}" method="post">
    @csrf
    <div class="border card rounded-0">
        <div class="card-body">
            <div class="live-preview">
                <div class="py-2 row">
                    <div class="col-md-12">
                        <h6>Sélectionner un enseignant</h6>
                        <select style="height: 38px; font-size: small; padding-left: 5px;" class="form-control select2-enseignant" name="enseignant" onchange="selectEnseignant(this)">
                            <option value="">Sélectionner un enseignant</option>
                            @foreach ($enseignants as $e)
                                <option value="{{ encryptid($e->id) }}" {{ ($enseignant and $e->id==$enseignant->id) ? 'selected' : '' }}>{{ $e->nom . " " . $e->prenom}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>  
            </div>
        </div>
    </div>
    @if($enseignant===null)
        <div class="alert alert-primary alert-dismissible alert-additional fade show mb-3" role="alert">
            <div class="alert-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="ri-alert-line fs-16 align-middle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading">Choisir un enseignant</h5>
                        <p class="mb-0">Veuillez choisir un enseignant dans la liste pour afficher tous les cours programmés pour ce dernier.</p>
                    </div>
                </div>
            </div>
            <div class="alert-content">
                <p class="mb-0">Assurez vous que tous les cours de l'enseignant ont été programmés par le service de la programmation des cours</p>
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
    @elseif($enseignant and nombreCoursByEnseignantByUfr($enseignant->id,$ufr_id)==0)
        <div class="alert alert-warning alert-dismissible alert-additional fade show mb-3" role="alert">
            <div class="alert-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="ri-alert-line fs-16 align-middle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading">Pas de cours</h5>
                        <p class="mb-0">Aucun cours n'a été programmé pour cet enseigant.</p>
                    </div>
                </div>
            </div>
            <div class="alert-content">
                <p class="mb-0">Assurez vous que tous les cours de l'enseignant ont été programmés par le servie de la programmation des cours.</p>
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

        <div class='repeater'>
            <div data-repeater-list="niveaux">
                @foreach ($cycles as $cycle)
                    @if(count(getCoursByEnseignantByCycleByUfr($enseignant->id,$cycle->id,$ufr_id))>0)
                        <div data-repeater-item>
                            <div class="border card rounded-0">
                                <div class="card-header" style="background-color: #e8effb !important;">
                                    <h2 class="card-title" style="color: #6691e7 !important;">Niveau {{ $cycle->nom }} (Total : {{ getTotalHeureByEnseignantByCycleByUfr($enseignant->id, $cycle->id,$ufr_id)}})</h2>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="cycle" value="{{ $cycle->id }}">
                                    <div class="live-preview">
                                        <div class="py-2 row">
                                            @if(nombreCoursSansContratByCycleByUfr($enseignant->id,$cycle->id,$ufr_id ))
                                                <div class="col-md-6" >
                                                    <label for="" class="form-label">Numéro du contrat</label>
                                                    <input placeholder="Numéro du contrat" type="texte" class="form-control" name="numero" value="">
                                                </div>
                                                <div class="col-md-6" >
                                                    <label for="" class="form-label">Date du contrat</label>
                                                    <input style="height: 40px; font-size: small;" placeholder="Sélectionner une date" type="text" name="date_contrat" id="datepicker" class="form-control" data-provider="flatpickr" data-date-format="d/m/Y">
                                                </div>
                                            @endif
                                        </div>
                                        <div class="py-2 row">
                                            <div class="col-md-12" >
                                                <div class="card">
                                                    <div class="card-header align-items-center d-flex">
                                                        <h4 class="card-title mb-0 flex-grow-1">Liste des cours programmés </h4>
                                                    </div><!-- end card header -->
            
                                                    <div class="card-body">
                                                        <div class="table-responsive table-card">
                                                            <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr class="text-muted">
                                                                        <th scope="col" style="width: 10px;"></th>
                                                                        <th scope="col">Département</th>
                                                                        <th scope="col">Filière</th>
                                                                        <th scope="col">Classe</th>
                                                                        <th scope="col">Cycle</th>
                                                                        <th scope="col">UE</th>
                                                                        <th scope="col">ECUE</th>
                                                                        <th scope="col">Masse</th>
                                                                        <th scope="col">Date début</th>
                                                                        <th scope="col">Date fin</th>
                                                                    </tr>
                                                                </thead>
            
                                                                <tbody>
                                                                    @foreach ( getCoursByEnseignantByCycleByUfr($enseignant->id,$cycle->id,$ufr_id) as $cours)
                                                                        <tr>
                                                                            <th scope="row">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input fs-15" type="checkbox" checked {{ $cours->contrat_id ? 'disabled' : '' }} value="{{ $cours->cours_id }}_{{ $cours->ecue }}" name="ecues[]">
                                                                                </div>
                                                                            </th>
                                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->departement->nom }}</td>
                                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->code }}</td>
                                                                            <td>{{ rechercherClasse($cours->classe_id)->code }}</td>
                                                                            <td>{{ rechercherClasse($cours->classe_id)->cycle->nom }}</td>
                                                                            <td>{{ rechercherUe($cours->ue_id)->nom }}</td>
                                                                            <td> {{ rechercherEcue($cours->ecue)->nom }}</td>
                                                                            <td>{{ $cours->heure_theorique }}</td>
                                                                            <td>{{ $cours->date_debut ? date('d/m/Y', strtotime($cours->date_debut)) : ''}}</td>
                                                                            <td>{{ $cours->date_fin ? date('d/m/Y', strtotime($cours->date_fin)) :''}}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody><!-- end tbody -->
                                                            </table><!-- end table -->
                                                        </div><!-- end table responsive -->
                                                    </div><!-- end card body -->
                                                </div>
                                            </div>
                                        </div> 
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                @endforeach 
            </div> 
        </div>
         
        <div class="border card rounded-0">
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('contrats.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                    @if(nombreCoursSansContratByUfr($enseignant->id,$ufr_id)>0)
                        <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-check-line label-icon fs-16 me-2"></i> Enregistrer</button>
                    @endif
    
                </div>
            </div>
        </div>
    @endif  
</form>

@endsection
@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
            let url = "{{ route('contrats.create', ':id') }}";
            url = url.replace(':id', value);
            document.location.href=url;
        }
    </script>

    <script src="{{ URL::asset('build/js/pages/jquery.repeater.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/form-repeater.int.js') }}"></script>
    <script>
    $(document).ready(function () {
    $('.repeater').repeater({
        initEmpty: false,
        defaultValues: {
            'text-input': 'foo'
        },
        show: function () {
            $(this).slideDown();
        },
        hide: function (deleteElement) {
            if(confirm("Voulez-vous vraiment supprimer l'UE")) {
                $(this).slideUp(deleteElement);
            }
        },
        
        ready: function (setIndexes) {
            $dragAndDrop.on('drop', setIndexes);
        },
        isFirstItemUndeletable: false
    })
    });
    </script>

    <script src="{{ URL::asset('build/js/pages/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr_fr.js')}}"></script>

    <script>
        flatpickr("#datepicker", {
            enableTime: false, // Enable time selection
            dateFormat: "d/m/Y", // Customize the date and time format as needed
            locale : "fr",
        });
    </script>
@endsection
