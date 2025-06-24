<!-- filepath: /home/aureltchn/Documents/PROJET_AIP_2025/eneam2025/resources/views/app/programmation/programmer.blade.php -->
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation - {{ $cours->classe->nom }} - Semestre {{ $cours->semestre }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css')}}">
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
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
    {{ route('programmation.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    <form action="{{ route('programmation.update') }}" method="post">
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
                        <input class="form-check-input" type="radio" name="type_programmation" 
                               id="programmation_bloc" value="bloc" checked>
                        <label class="form-check-label" for="programmation_bloc">
                            <i class="ri-stack-line me-2"></i> Programmer toute l'UE en bloc
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type_programmation" 
                               id="programmation_ecue" value="ecue">
                        <label class="form-check-label" for="programmation_ecue">
                            <i class="ri-list-check me-2"></i> Programmer par ECUE
                        </label>
                    </div>
                </div>

                <div class="live-preview">
                    <!-- Programmation en bloc pour toute l'UE -->
                    <div id="programmation-bloc-content">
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
                                        <label class="form-label">Enseignant principal <span class="text-danger">*</span></label>
                                        <select class="form-select select2-enseignant" required name="enseignant_global">
                                            <option value="">Sélectionner un enseignant</option>
                                            @foreach(getEnseignantsByUfr(getUfr()->id) as $enseignant)
                                                <option value="{{ $enseignant->id }}">
                                                    {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date de démarrage <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="date_debut_global" class="form-control datepicker" 
                                            data-provider="flatpickr" data-date-format="d/m/Y">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="date_fin_global" class="form-control datepicker" 
                                            data-provider="flatpickr" data-date-format="d/m/Y">
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_debut_global" class="form-control timepicker" 
                                            data-provider="flatpickr" data-enable-time="true"
                                            data-no-calendar="true" data-date-format="H:i">
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_fin_global" class="form-control timepicker" 
                                            data-provider="flatpickr" data-enable-time="true"
                                            data-no-calendar="true" data-date-format="H:i">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Date de composition</label>
                                        <input style="height: 40px; font-size: small;" type="text"
                                            name="date_composition_global" class="form-control datetimepicker" 
                                            data-provider="flatpickr" data-date-format="d/m/Y H:i">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Salle(s) de composition</label>
                                        <input style="height: 40px; font-size: small;" type="text" 
                                            name="salle_global" class="form-control">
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
                    <div id="programmation-ecue-content" style="display: none;">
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
                                                <label class="form-label">Date de démarrage <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="date_debut[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_debut) ? \Carbon\Carbon::parse($ecue->date_debut)->format('d/m/Y') : '' }}"
                                                    class="form-control datepicker" data-provider="flatpickr" data-date-format="d/m/Y">
                                            </div>
                
                                            <div class="mb-3 col-md-4">
                                                <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="date_fin[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_fin) ? \Carbon\Carbon::parse($ecue->date_fin)->format('d/m/Y') : '' }}"
                                                    class="form-control datepicker" data-provider="flatpickr" data-date-format="d/m/Y">
                                            </div>
                
                                            <div class="mb-3 col-md-2">
                                                <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="plage_debut[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->plage_debut) ? \Carbon\Carbon::parse($ecue->plage_debut)->format('H:i') : '' }}"
                                                    class="form-control timepicker" data-provider="flatpickr" data-enable-time="true"
                                                    data-no-calendar="true" data-date-format="H:i">
                                            </div>
                
                                            <div class="mb-3 col-md-2">
                                                <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                                <input required style="height: 40px; font-size: small;" type="text"
                                                    name="plage_fin[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->plage_fin) ? \Carbon\Carbon::parse($ecue->plage_fin)->format('H:i') : '' }}"
                                                    class="form-control timepicker" data-provider="flatpickr" data-enable-time="true"
                                                    data-no-calendar="true" data-date-format="H:i">
                                            </div>
                
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Date de composition</label>
                                                <input style="height: 40px; font-size: small;" type="text"
                                                    name="date_composition[{{ $ecue->id }}]"
                                                    value="{{ isset($ecue->date_composition) ? \Carbon\Carbon::parse($ecue->date_composition)->format('d/m/Y H:i') : '' }}"
                                                    class="form-control datetimepicker" data-provider="flatpickr"
                                                    data-date-format="d/m/Y H:i">
                                            </div>
                
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Salle(s) de composition</label>
                                                <input style="height: 40px; font-size: small;" type="text" name="salle[{{ $ecue->id }}]"
                                                    value="{{ $ecue->salle ?? '' }}" class="form-control">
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
                    <a href="{{ route('programmation.index') }}" type="button"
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
    <script>
        console.log('Bloc content exists:', $('#programmation-bloc-content').length);
        console.log('ECUE content exists:', $('#programmation-ecue-content').length);
        console.log('ECUE count:', {{ $ecues->count() ?? 0 }});
    </script>
    <!-- filepath: /home/aureltchn/Documents/PROJET_AIP_2025/eneam2025/resources/views/app/programmation/programmer.blade.php -->
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>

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
                $('#programmation-bloc-content input, #programmation-bloc-content select').prop('required', true);
                
            } else if ($(this).val() === 'ecue') {
                $('#programmation-bloc-content').hide();
                $('#programmation-ecue-content').show();
                console.log('Showing ECUE content'); // Debug
                
                // Activer les champs ECUE et désactiver les champs globaux
                $('#programmation-bloc-content input, #programmation-bloc-content select').prop('required', false);
                $('#programmation-ecue-content input, #programmation-ecue-content select').prop('required', true);
                
                /* // Réinitialiser Select2 pour la section ECUE
                $('#programmation-ecue-content .select2-enseignant').select2({
                    tags: false,
                    placeholder: "Sélectionner un enseignant",
                }); */
            }
        });

        // Initialiser à l'état par défaut
        $('input[name="type_programmation"]:checked').trigger('change');

        // Soumission du formulaire avec transformation des données
        $('form').on('submit', function(e) {
            if ($('input[name="type_programmation"]:checked').val() === 'bloc') {
                e.preventDefault();
                
                // Validation des champs requis
                const enseignantGlobal = $('select[name="enseignant_global"]').val();
                const dateDebutGlobal = $('input[name="date_debut_global"]').val();
                const dateFinGlobal = $('input[name="date_fin_global"]').val();
                const plageDebutGlobal = $('input[name="plage_debut_global"]').val();
                const plageFinGlobal = $('input[name="plage_fin_global"]').val();
                
                if (!enseignantGlobal || !dateDebutGlobal || !dateFinGlobal || !plageDebutGlobal || !plageFinGlobal) {
                    alert('Veuillez remplir tous les champs obligatoires');
                    return false;
                }
                
                const dateCompositionGlobal = $('input[name="date_composition_global"]').val();
                const salleGlobal = $('input[name="salle_global"]').val();
                
                // Supprimer les champs globaux pour éviter les conflits
                $('select[name="enseignant_global"], input[name="date_debut_global"], input[name="date_fin_global"], input[name="plage_debut_global"], input[name="plage_fin_global"], input[name="date_composition_global"], input[name="salle_global"]').remove();
                
                // Créer les champs pour chaque ECUE avec les mêmes valeurs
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