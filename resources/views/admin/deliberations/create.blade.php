@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@push('styles')
<style>
    /* Uniform height for all inputs, selects, file inputs and checkboxes */
    .uniform-input .form-control,
    .uniform-input .custom-file-input,
    .uniform-input .custom-file-label,
    .uniform-input .form-check-input {
        height: 40px !important;
        line-height: 1.2 !important;
    }
    .deliberation-section {
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
    .deliberation-section h5 {
        border-bottom: 1px solid #ccc;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    .disabled-section {
        opacity: 0.6;
        pointer-events: none;
    }
    .classe-selection-notice {
        background-color: #e3f2fd;
        border: 2px dashed #2196f3;
        padding: 20px;
        text-align: center;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .form-control:disabled {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
    
    /* Simple ligne de séparation */
    .deliberation-separator {
        margin: 30px 0;
        border: none;
        height: 2px;
        background: linear-gradient(to right, transparent, #dee2e6, transparent);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
             <div class="card shadow-sm border-primary mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Nouvelle Délibération</h4>
                </div>
                <div class="card-body bg-light p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form id="deliberation-form" class="uniform-input" action="{{ route('deliberations.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Sélection de la Classe (obligatoire en premier) -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="classe_id">Classe <span class="text-danger">*</span></label>
                                    <select class="form-control" id="classe_id" name="classe_id" required>
                                        <option value="">Sélectionner une classe pour commencer</option>
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe->id }}" data-classe-nom="{{ $classe->nom }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        <i class="ri-information-line"></i> Vous devez d'abord sélectionner une classe avant de pouvoir configurer les délibérations.
                                    </small>
                                </div>
                            </div>
                        </div>                        <!-- Message d'attente de sélection de classe -->
                        <div id="classe-selection-notice" class="classe-selection-notice">
                            <i class="ri-arrow-up-line ri-2x text-primary mb-2"></i>
                            <h5 class="text-primary mb-2">Sélection de classe requise</h5>
                            <p class="text-muted mb-0">Veuillez sélectionner une classe ci-dessus pour configurer les délibérations.</p>
                        </div>

                        <!-- Zone d'alerte pour délibérations existantes -->
                        <div id="deliberation-alerts" style="display: none;">
                            <div class="alert alert-warning alert-dismissible fade show">
                                <i class="ri-alert-line"></i>
                                <strong>Attention :</strong> <span id="alert-message"></span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>

                        <hr id="section-separator" style="display: none;">

                        <div id="deliberation_repeater_container" class="disabled-section">
                            <!-- Section de délibération modèle -->
                            <div class="deliberation-section" data-index="0">
                                <h5>Délibération <span class="deliberation-number">1</span></h5>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_type_nom_base">Type de délibération <span class="text-danger">*</span></label>
                                            <select class="form-control type-deliberation-select" id="deliberations_0_type_nom_base" name="deliberations[0][type_deliberation]" required disabled>
                                                <option value="">Sélectionner un type</option>
                                                <option value="Délibération avant réclamation" {{ old('deliberations.0.type_deliberation') == 'Délibération avant réclamation' ? 'selected' : '' }}>Délibération avant réclamation</option>
                                                <option value="Délibération après réclamation" {{ old('deliberations.0.type_deliberation') == 'Délibération après réclamation' ? 'selected' : '' }}>Délibération après réclamation</option>
                                                <option value="Deliberation finale avant réclamation" {{ old('deliberations.0.type_deliberation') == 'Deliberation finale avant réclamation' ? 'selected' : '' }}>Deliberation finale avant réclamation</option>
                                                <option value="Délibération Finale" {{ old('deliberations.0.type_deliberation') == 'Délibération Finale' ? 'selected' : '' }}>Délibération Finale</option>
                                                <option value="Rattrapage" {{ old('deliberations.0.type_deliberation') == 'Rattrapage' ? 'selected' : '' }}>Rattrapage</option>
                                                <option value="Rattrapage après réclamation" {{ old('deliberations.0.type_deliberation') == 'Rattrapage après réclamation' ? 'selected' : '' }}>Rattrapage après réclamation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_semestre">Semestre <span class="text-danger">*</span></label>
                                            <select class="form-control semestre-select" id="deliberations_0_semestre" name="deliberations[0][semestre]" required disabled>
                                                <option value="">Sélectionner d'abord un type de délibération</option>
                                                <option value="1" {{ old('deliberations.0.semestre') == '1' ? 'selected' : '' }}>Semestres Impairs (S1, S3, S5)</option>
                                                <option value="2" {{ old('deliberations.0.semestre') == '2' ? 'selected' : '' }}>Semestres Pairs (S2, S4, S6)</option>
                                                <option value="0" {{ old('deliberations.0.semestre') == '0' ? 'selected' : '' }}>Annuel</option>
                                            </select>
                                            <small class="form-text text-muted">
                                                <i class="ri-information-line"></i> Le nom de la délibération sera généré automatiquement.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_debut_reclamation">Début réclamation</label>
                                            <input type="date" class="form-control" id="deliberations_0_debut_reclamation" name="deliberations[0][debut_reclamation]" value="{{ old('deliberations.0.debut_reclamation') }}" min="{{ date('Y-m-d') }}" disabled>
                                            <small class="form-text text-muted">
                                                <i class="ri-calendar-line"></i> La date ne peut pas être antérieure à aujourd'hui.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_fin_reclamation">Fin réclamation</label>
                                            <input type="date" class="form-control" id="deliberations_0_fin_reclamation" name="deliberations[0][fin_reclamation]" value="{{ old('deliberations.0.fin_reclamation') }}" min="{{ date('Y-m-d') }}" disabled>
                                            <small class="form-text text-muted">
                                                <i class="ri-calendar-line"></i> La date de fin doit être ≥ date de début et ≥ aujourd'hui.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="deliberations_0_fichier_deliberation">Fichier Excel des résultats <span class="text-danger">*</span></label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="deliberations_0_fichier_deliberation" name="deliberations[0][fichier_deliberation]" accept=".xlsx,.xls,.csv" required disabled>
                                                <label class="custom-file-label" for="deliberations_0_fichier_deliberation">Choisir un fichier</label>
                                            </div>
                                            <small class="form-text text-muted">
                                                <i class="ri-file-excel-line"></i> Le fichier doit être au format Excel (.xlsx, .xls). 
                                                <br><strong>Important:</strong> Le fichier peut contenir des données pour un seul semestre, les colonnes de l'autre semestre peuvent être vides.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="deliberations_0_isPublier" name="deliberations[0][isPublier]" value="1" {{ old('deliberations.0.isPublier') ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="deliberations_0_isPublier">Publier immédiatement</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button type="button" class="btn btn-danger btn-sm remove-deliberation-section" style="display: none;" disabled>
                                            <i class="ri-delete-bin-line"></i> Supprimer cette délibération
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add_deliberation_section_btn" class="btn btn-primary mb-3" disabled>
                            <i class="ri-add-line"></i> Ajouter une autre délibération
                        </button>
                        
                    </form>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('deliberations.index') }}" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>
                        <button type="submit" form="deliberation-form" id="submit-btn" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;" disabled>
                            <i class="ri-save-line label-icon align-middle fs-2"></i>
                            <span class="text-btn">Importer et créer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // console.log("Script de création de délibération chargé avec logique de classe obligatoire.");

    const repeaterContainer = document.getElementById('deliberation_repeater_container');
    const addSectionBtn = document.getElementById('add_deliberation_section_btn');
    const classeSelect = document.getElementById('classe_id');
    const classeNotice = document.getElementById('classe-selection-notice');
    const sectionSeparator = document.getElementById('section-separator');
    const submitBtn = document.getElementById('submit-btn');
    let deliberationIndex = 0;

    // Vérification des éléments DOM
    // console.log("Elements found:", {
    //     repeaterContainer: !!repeaterContainer,
    //     addSectionBtn: !!addSectionBtn,
    //     classeSelect: !!classeSelect,
    //     classeNotice: !!classeNotice,
    //     sectionSeparator: !!sectionSeparator,
    //     submitBtn: !!submitBtn
    // });

    // Fonction de test accessible depuis la console (à supprimer en production)
    window.testClasseSelect = function() {
        console.log('=== TEST CLASSE SELECT ===');
        console.log('classeSelect element:', classeSelect);
        console.log('classeSelect value:', classeSelect ? classeSelect.value : 'NOT FOUND');
        console.log('classeSelect options count:', classeSelect ? classeSelect.options.length : 'NOT FOUND');
        
        if (classeSelect && classeSelect.options.length > 1) {
            console.log('Manually setting value to first option...');
            classeSelect.value = classeSelect.options[1].value;
            console.log('New value:', classeSelect.value);
            
            console.log('Manually triggering change event...');
            const changeEvent = new Event('change', { bubbles: true });
            classeSelect.dispatchEvent(changeEvent);
        }
    };

    // Fonction pour forcer l'activation (à supprimer en production)
    window.forceActivate = function() {
        console.log('Force activating sections...');
        toggleSectionsState(true);
    };

    function getSelectedClasseNom() {
        if (classeSelect && classeSelect.selectedIndex >= 0 && classeSelect.options[classeSelect.selectedIndex]) {
            if (classeSelect.value === "") return null;
            return classeSelect.options[classeSelect.selectedIndex].getAttribute('data-classe-nom');
        }
        return null;
    }    function toggleSectionsState(enabled) {
        // console.log('toggleSectionsState called with enabled:', enabled);
        
        const allInputs = repeaterContainer.querySelectorAll('input, select, button, textarea');
        // console.log('Found', allInputs.length, 'input elements to toggle');
        
        allInputs.forEach((input, index) => {
            input.disabled = !enabled;
            // if (index < 5) { // Log only first 5 for brevity
            //     console.log(`Element ${index}: ${input.tagName} - ${input.name || input.id} - disabled: ${input.disabled}`);
            // }
        });
        
        if (addSectionBtn) {
            addSectionBtn.disabled = !enabled;
            // console.log('Add section button disabled:', addSectionBtn.disabled);
        }
        
        if (submitBtn) {
            submitBtn.disabled = !enabled;
            // console.log('Submit button disabled:', submitBtn.disabled);
        }
        
        if (enabled) {
            repeaterContainer.classList.remove('disabled-section');
            if (classeNotice) classeNotice.style.display = 'none';
            if (sectionSeparator) sectionSeparator.style.display = 'block';
            // console.log('Sections enabled - UI updated');
        } else {
            repeaterContainer.classList.add('disabled-section');
            if (classeNotice) classeNotice.style.display = 'block';
            if (sectionSeparator) sectionSeparator.style.display = 'none';
            // console.log('Sections disabled - UI updated');
        }
    }

    function resetAllSections() {
        const sections = repeaterContainer.querySelectorAll('.deliberation-section');
        sections.forEach((section, index) => {
            if (index === 0) {
                // Réinitialiser la première section
                resetSection(section);
            } else {
                // Supprimer les sections supplémentaires
                section.remove();
            }
        });
        deliberationIndex = 0;
        updateDeliberationNumbers();
        updateRemoveButtonsVisibility();
    }

    function resetSection(section) {
        const typeSelect = section.querySelector('.type-deliberation-select');
        const semestreSelect = section.querySelector('.semestre-select');
        const hiddenNameInput = section.querySelector('.full-deliberation-name-input');
        const displayNameElement = section.querySelector('.dynamic-deliberation-name');
        const fileInput = section.querySelector('.custom-file-input');
        const fileLabel = section.querySelector('.custom-file-label');
        const debutInput = section.querySelector('input[name*="debut_reclamation"]');
        const finInput = section.querySelector('input[name*="fin_reclamation"]');
        const publishCheckbox = section.querySelector('input[name*="isPublier"]');

        if (typeSelect) typeSelect.value = '';
        if (semestreSelect) {
            semestreSelect.innerHTML = '<option value="">Sélectionner d\'abord un type de délibération</option>';
            semestreSelect.value = '';
            // Désactiver le champ semestre jusqu'à ce qu'un type soit sélectionné
            semestreSelect.disabled = true;
        }
        if (hiddenNameInput) hiddenNameInput.value = '';
        if (displayNameElement) displayNameElement.textContent = 'Sélectionnez une classe d\'abord';
        if (fileInput) fileInput.value = '';
        if (fileLabel) fileLabel.textContent = 'Choisir un fichier';
        if (debutInput) debutInput.value = '';
        if (finInput) finInput.value = '';
        if (publishCheckbox) publishCheckbox.checked = false;
    }

    function updateFullDeliberationName(section) {
        const typeSelect = section.querySelector('.type-deliberation-select');
        const semestreSelect = section.querySelector('.semestre-select');
        const hiddenNameInput = section.querySelector('.full-deliberation-name-input');
        const displayNameElement = section.querySelector('.dynamic-deliberation-name');
        
        const classeNom = getSelectedClasseNom();
        if (!classeNom) {
            if (displayNameElement) displayNameElement.textContent = 'Sélectionnez une classe d\'abord';
            if (hiddenNameInput) hiddenNameInput.value = '';
            return;
        }
        
        const typeNomBase = typeSelect ? typeSelect.value : '';
        const semestreVal = semestreSelect ? semestreSelect.value : '';
        let semestreLabel = '';

        if (semestreSelect && semestreSelect.options[semestreSelect.selectedIndex]) {
            semestreLabel = semestreSelect.options[semestreSelect.selectedIndex].text;
        }
        
        let constructedName = '';
        if (typeNomBase && semestreVal) {
            constructedName = `${classeNom} - ${typeNomBase} - ${semestreLabel}`;
        } else if (typeNomBase) {
            constructedName = `${classeNom} - ${typeNomBase} - [Semestre à sélectionner]`;
        } else {
            constructedName = `${classeNom} - [Configuration à compléter]`;
        }
        
        if (hiddenNameInput) hiddenNameInput.value = constructedName;
        if (displayNameElement) displayNameElement.textContent = constructedName;
    }
      function updateSemestreOptions(typeSelectElement, semestreSelectElement) {
        if (!typeSelectElement || !semestreSelectElement) return;
        
        const type = typeSelectElement.value;
        const currentSemestreValue = semestreSelectElement.value;
        
        // Si aucun type n'est sélectionné, désactiver le champ semestre
        if (!type) {
            semestreSelectElement.innerHTML = '<option value="">Sélectionner d\'abord un type de délibération</option>';
            semestreSelectElement.disabled = true;
            semestreSelectElement.style.cursor = 'not-allowed';
            semestreSelectElement.style.backgroundColor = '#f8f9fa';
            updateFullDeliberationName(typeSelectElement.closest('.deliberation-section'));
            return;
        }
        
        // Réactiver le champ semestre et remettre le style normal
        semestreSelectElement.disabled = false;
        semestreSelectElement.style.cursor = '';
        semestreSelectElement.style.backgroundColor = '';
        
        // Vider les options et ajouter l'option par défaut
        semestreSelectElement.innerHTML = '<option value="">Sélectionner</option>';

        if (type === 'Délibération Finale' || type === 'Deliberation finale avant réclamation') {
            semestreSelectElement.innerHTML += '<option value="0">Annuel (S1&S2, S3&S4, ou S5&S6)</option>';
        } else if (type) {
            semestreSelectElement.innerHTML += '<option value="1">Semestre Impair (S1, S3, S5)</option>';
            semestreSelectElement.innerHTML += '<option value="2">Semestre Pair (S2, S4, S6)</option>';
        }
        
        // Restaurer la valeur précédente si elle existe encore
        if (Array.from(semestreSelectElement.options).some(opt => opt.value === currentSemestreValue)) {
            semestreSelectElement.value = currentSemestreValue;
        }
        
        updateFullDeliberationName(typeSelectElement.closest('.deliberation-section'));
    }    function validateDates(section) {
        const debutInput = section.querySelector('input[name*="debut_reclamation"]');
        const finInput = section.querySelector('input[name*="fin_reclamation"]');
        const today = new Date().toISOString().split('T')[0];
        
        if (debutInput) {
            if (debutInput.value && debutInput.value < today) {
                debutInput.setCustomValidity('La date de début ne peut pas être antérieure à aujourd\'hui');
                debutInput.style.borderColor = '#dc3545';
                showDateError(debutInput, 'La date de début ne peut pas être antérieure à aujourd\'hui');
            } else {
                debutInput.setCustomValidity('');
                debutInput.style.borderColor = '';
                hideDateError(debutInput);
            }
        }
        
        if (finInput) {
            if (finInput.value && finInput.value < today) {
                finInput.setCustomValidity('La date de fin ne peut pas être antérieure à aujourd\'hui');
                finInput.style.borderColor = '#dc3545';
                showDateError(finInput, 'La date de fin ne peut pas être antérieure à aujourd\'hui');
            } else if (debutInput && debutInput.value && finInput.value && finInput.value < debutInput.value) {
                finInput.setCustomValidity('La date de fin doit être postérieure ou égale à la date de début');
                finInput.style.borderColor = '#dc3545';
                showDateError(finInput, 'La date de fin doit être postérieure ou égale à la date de début');
            } else {
                finInput.setCustomValidity('');
                finInput.style.borderColor = '';
                hideDateError(finInput);
            }
        }
    }

    function showDateError(input, message) {
        // Supprimer les anciens messages d'erreur
        hideDateError(input);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback d-block';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.color = '#dc3545';
        errorDiv.textContent = message;
        errorDiv.id = input.id + '_error';
        
        input.parentNode.appendChild(errorDiv);
    }

    function hideDateError(input) {
        const existingError = document.getElementById(input.id + '_error');
        if (existingError) {
            existingError.remove();
        }
    }        async function checkDeliberationFinale(classeId) {
        // console.log('checkDeliberationFinale called with classeId:', classeId);
        if (!classeId) return false;
        
        try {
            // console.log('Fetching check-finale for classe:', classeId);
            const response = await fetch(`/admin/deliberations/check-finale/${classeId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });
            
            // console.log('Response status:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                // console.log('Response data:', data);
                const alertsDiv = document.getElementById('deliberation-alerts');
                const alertMessage = document.getElementById('alert-message');
                
                if (data.has_finale) {
                    // console.log('Has finale - blocking creation');
                    alertMessage.textContent = 'Une Délibération Finale existe déjà pour cette classe. Aucune nouvelle délibération ne peut être créée.';
                    alertsDiv.style.display = 'block';
                    alertsDiv.querySelector('.alert').className = 'alert alert-danger alert-dismissible fade show';
                    return false;
                } else if (data.existing_deliberations && data.existing_deliberations.length > 0) {
                    // console.log('Has existing deliberations - showing warning');
                    const existingCount = data.existing_deliberations.length;
                    const existingTypes = data.existing_deliberations.map(d => d.type).join(', ');
                    alertMessage.textContent = `${existingCount} délibération(s) existante(s) pour cette classe (${existingTypes}). TOUTES seront écrasées par les nouvelles (logique LMD).`;
                    alertsDiv.style.display = 'block';
                    alertsDiv.querySelector('.alert').className = 'alert alert-warning alert-dismissible fade show';
                    return true;
                } else {
                    // console.log('No existing deliberations - can create');
                    alertsDiv.style.display = 'none';
                    return true;
                }
            } else {
                console.log('HTTP error - allowing creation by default');
                return true;
            }
        } catch (error) {
            console.log('Fetch error - allowing creation by default:', error);
            return true;
        }
    }function initializeSectionEvents(section, isFirstSection = false) {
        const typeSelect = section.querySelector('.type-deliberation-select');
        const semestreSelect = section.querySelector('.semestre-select');
        const debutInput = section.querySelector('input[name*="debut_reclamation"]');
        const finInput = section.querySelector('input[name*="fin_reclamation"]');
        
        if (typeSelect) {
            // Désactiver le champ semestre au chargement si aucun type n'est sélectionné
            if (!typeSelect.value) {
                if (semestreSelect) {
                    semestreSelect.disabled = true;
                    semestreSelect.style.cursor = 'not-allowed';
                    semestreSelect.style.backgroundColor = '#f8f9fa';
                }
            }
            
            typeSelect.addEventListener('change', function() {
                updateSemestreOptions(this, semestreSelect);
            });
            
            // Initialiser les options de semestre si un type est déjà sélectionné
            if (typeSelect.value) {
                updateSemestreOptions(typeSelect, semestreSelect);
            }
        }

        if (semestreSelect) {
            semestreSelect.addEventListener('change', function() {
                updateFullDeliberationName(section);
            });
        }        // Validation des dates
        if (debutInput) {
            debutInput.addEventListener('change', function() {
                // Mettre à jour l'attribut min du champ fin avec la date de début sélectionnée
                const finInput = section.querySelector('input[name*="fin_reclamation"]');
                if (finInput && this.value) {
                    const minDate = Math.max(this.value, new Date().toISOString().split('T')[0]);
                    finInput.setAttribute('min', minDate);
                }
                validateDates(section);
            });
        }

        if (finInput) {
            finInput.addEventListener('change', function() {
                validateDates(section);
            });
        }
        
        const fileInput = section.querySelector('.custom-file-input');
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                var fileName = this.value.split('\\').pop();
                this.nextElementSibling.textContent = fileName || "Choisir un fichier";
            });
        }

        const removeBtn = section.querySelector('.remove-deliberation-section');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                section.remove();
                updateRemoveButtonsVisibility();
                updateDeliberationNumbers();
            });
        }
        
        if (isFirstSection) {
            const oldType = "{{ old('deliberations.0.type_nom_base') }}";
            const oldSemestre = "{{ old('deliberations.0.semestre') }}";
            
            if (typeSelect && oldType) {
                typeSelect.value = oldType;
                updateSemestreOptions(typeSelect, semestreSelect);
                
                if (oldSemestre && semestreSelect) {
                    if (Array.from(semestreSelect.options).some(opt => opt.value === oldSemestre)) {
                        semestreSelect.value = oldSemestre;
                    }
                }
            }
        }
        updateFullDeliberationName(section);
    }

    function updateRemoveButtonsVisibility() {
        const sections = repeaterContainer.querySelectorAll('.deliberation-section');
        sections.forEach((section) => {
            const removeBtn = section.querySelector('.remove-deliberation-section');
            if (removeBtn) {
                removeBtn.style.display = sections.length > 1 ? 'inline-block' : 'none';
                
                // Modifier l'événement de suppression pour gérer les séparateurs hr
                removeBtn.onclick = function() {
                    // Trouver et supprimer le séparateur hr précédent s'il existe
                    let prevElement = section.previousElementSibling;
                    if (prevElement && prevElement.classList.contains('deliberation-separator')) {
                        prevElement.remove();
                    }
                    
                    section.remove();
                    updateRemoveButtonsVisibility();
                    updateDeliberationNumbers();
                };
            }
        });
    }
    
    function updateDeliberationNumbers() {
        const sections = repeaterContainer.querySelectorAll('.deliberation-section');
        sections.forEach((section, idx) => {
            const numberSpan = section.querySelector('.deliberation-number');
            if (numberSpan) numberSpan.textContent = idx + 1;
        });
    }        // Gestionnaire de changement de classe
    if (classeSelect) {
        // console.log('Adding change event listener to classe select');
        
        classeSelect.addEventListener('change', async function() {
            // console.log('=== CLASSE CHANGE EVENT TRIGGERED ===');
            // console.log('New value:', this.value);
            // console.log('Selected index:', this.selectedIndex);
            
            const hasClasseSelected = this.value !== '';
            // console.log('Has classe selected:', hasClasseSelected);
            
            if (hasClasseSelected) {
                // console.log('Classe selected, checking finale...');
                // Vérifier d'abord s'il y a une délibération finale
                const canCreate = await checkDeliberationFinale(this.value);
                // console.log('Can create délibération:', canCreate);
                
                if (canCreate) {
                    // console.log('Enabling sections...');
                    toggleSectionsState(true);
                    // Mettre à jour tous les noms de délibération existants
                    repeaterContainer.querySelectorAll('.deliberation-section').forEach(section => {
                        updateFullDeliberationName(section);
                    });
                } else {
                    // console.log('Cannot create - disabling sections...');
                    toggleSectionsState(false);
                    resetAllSections();
                }
            } else {
                // console.log('No classe selected - disabling sections...');
                toggleSectionsState(false);
                resetAllSections();
                document.getElementById('deliberation-alerts').style.display = 'none';
            }
            // console.log('=== END CLASSE CHANGE EVENT ===');
        });
        
        // Test immédiat pour voir si l'événement peut être déclenché
        // console.log('Testing event listener...');
        // const testEvent = new Event('change');
        
        // Vérifier l'état initial (cas des erreurs de validation)
        const initialClasseSelected = classeSelect.value !== '';
        // console.log('Initial classe selected:', initialClasseSelected, 'value:', classeSelect.value);
        if (initialClasseSelected) {
            checkDeliberationFinale(classeSelect.value).then(canCreate => {
                // console.log('Initial check - can create:', canCreate);
                toggleSectionsState(canCreate);
            });
        } else {
            // console.log('No initial classe - disabling sections...');
            toggleSectionsState(false);
        }
    } else {
        console.error('ERREUR: classeSelect element not found!');
    }

        if (addSectionBtn) {
        addSectionBtn.addEventListener('click', function() {
            if (!getSelectedClasseNom()) {
                alert('Veuillez d\'abord sélectionner une classe.');
                return;
            }

            deliberationIndex++;
            const firstSection = repeaterContainer.querySelector('.deliberation-section');
            if (!firstSection) {
                console.error("Section modèle non trouvée pour le clonage.");
                return;
            }

            // Créer une simple ligne de séparation
            const separator = document.createElement('hr');
            separator.className = 'deliberation-separator';
            
            const newSection = firstSection.cloneNode(true);
            
            newSection.dataset.index = deliberationIndex;
            const numberSpanNew = newSection.querySelector('.deliberation-number');
            if (numberSpanNew) numberSpanNew.textContent = deliberationIndex + 1;
            
            // Mise à jour des IDs et names pour la nouvelle section
            newSection.querySelectorAll('[id]').forEach(el => {
                if (el.id) el.id = el.id.replace(/0|0$/, '' + deliberationIndex + '_')
                                   .replace(/deliberations_0/, 'deliberations_' + deliberationIndex);
            });
            newSection.querySelectorAll('[name]').forEach(el => {
                if (el.name) el.name = el.name.replace('deliberations[0]', 'deliberations[' + deliberationIndex + ']');
            });
            newSection.querySelectorAll('label[for]').forEach(el => {
                if (el.htmlFor) el.htmlFor = el.htmlFor.replace(/0|0$/, '' + deliberationIndex + '_')
                                     .replace(/deliberations_0/, 'deliberations_' + deliberationIndex);
            });

            // Réinitialiser la nouvelle section
            resetSection(newSection);

            // Mettre à jour les attributs min pour les dates
            const newDebutInput = newSection.querySelector('input[name*="debut_reclamation"]');
            const newFinInput = newSection.querySelector('input[name*="fin_reclamation"]');
            const today = new Date().toISOString().split('T')[0];
            if (newDebutInput) newDebutInput.setAttribute('min', today);
            if (newFinInput) newFinInput.setAttribute('min', today);

            // Ajouter le séparateur puis la nouvelle section
            repeaterContainer.appendChild(separator);
            repeaterContainer.appendChild(newSection);
            
            initializeSectionEvents(newSection, false);
            updateRemoveButtonsVisibility();
            updateDeliberationNumbers();
        });
    }    // Initialiser les sections existantes
    const initialSections = repeaterContainer.querySelectorAll('.deliberation-section');
    initialSections.forEach((section, idx) => {
        initializeSectionEvents(section, idx === 0);
    });
    updateRemoveButtonsVisibility();

    // Validation avant soumission
    const form = document.getElementById('deliberation-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let hasErrors = false;
            const sections = repeaterContainer.querySelectorAll('.deliberation-section');
            
            sections.forEach(section => {
                validateDates(section);
                const inputs = section.querySelectorAll('input[type="date"]');
                inputs.forEach(input => {
                    if (input.validationMessage) {
                        hasErrors = true;
                    }
                });
            });
            
            if (hasErrors) {
                e.preventDefault();
                alert('Veuillez corriger les erreurs de validation des dates avant de soumettre le formulaire.');
                return false;
            }
        });
    }
});
</script>
@endsection