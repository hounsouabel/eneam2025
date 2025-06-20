@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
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
                        
                        <!-- Sélection de la Classe (en premier) -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="classe_id">Classe <span class="text-danger">*</span></label>
                                    <select class="form-control" id="classe_id" name="classe_id" required>
                                        <option value="">Sélectionner une classe</option>
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe->id }}" data-classe-nom="{{ $classe->nom }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div id="deliberation_repeater_container">
                            <!-- Section de délibération modèle (sera clonée par JS) -->
                            <div class="deliberation-section" data-index="0">
                                <h5>Délibération <span class="deliberation-number">1</span></h5>
                                <input type="hidden" name="deliberations[0][nom_complet]" class="full-deliberation-name-input">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_type_nom_base">Type de délibération <span class="text-danger">*</span></label>
                                            <select class="form-control type-deliberation-select" id="deliberations_0_type_nom_base" name="deliberations[0][type_nom_base]" required>
                                                <option value="">Sélectionner un type</option>
                                                <option value="Délibération avant réclamation" {{ old('deliberations.0.type_nom_base') == 'Délibération avant réclamation' ? 'selected' : '' }}>Délibération avant réclamation</option>
                                                <option value="Délibération après réclamation" {{ old('deliberations.0.type_nom_base') == 'Délibération après réclamation' ? 'selected' : '' }}>Délibération après réclamation</option>
                                                <option value="Délibération Finale" {{ old('deliberations.0.type_nom_base') == 'Délibération Finale' ? 'selected' : '' }}>Délibération Finale</option>
                                                <option value="Rattrapage" {{ old('deliberations.0.type_nom_base') == 'Rattrapage' ? 'selected' : '' }}>Rattrapage</option>
                                                <option value="Rattrapage après réclamation" {{ old('deliberations.0.type_nom_base') == 'Rattrapage après réclamation' ? 'selected' : '' }}>Rattrapage après réclamation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_semestre">Semestre <span class="text-danger">*</span></label>
                                            <select class="form-control semestre-select" id="deliberations_0_semestre" name="deliberations[0][semestre]" required>
                                                <option value="">Sélectionner</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-2"><div class="col-12"><p class="font-weight-bold">Nom construit: <span class="dynamic-deliberation-name"></span></p></div></div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_debut_reclamation">Début réclamation</label>
                                            <input type="date" class="form-control" id="deliberations_0_debut_reclamation" name="deliberations[0][debut_reclamation]" value="{{ old('deliberations.0.debut_reclamation') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deliberations_0_fin_reclamation">Fin réclamation</label>
                                            <input type="date" class="form-control" id="deliberations_0_fin_reclamation" name="deliberations[0][fin_reclamation]" value="{{ old('deliberations.0.fin_reclamation') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="deliberations_0_fichier_deliberation">Fichier Excel des résultats <span class="text-danger">*</span></label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="deliberations_0_fichier_deliberation" name="deliberations[0][fichier_deliberation]" accept=".xlsx,.xls,.csv" required>
                                                <label class="custom-file-label" for="deliberations_0_fichier_deliberation">Choisir un fichier</label>
                                            </div>
                                            <small class="form-text text-muted">Le fichier doit être au format Excel (.xlsx, .xls).</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="deliberations_0_isPublier" name="deliberations[0][isPublier]" value="1" {{ old('deliberations.0.isPublier') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="deliberations_0_isPublier">Publier immédiatement</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button type="button" class="btn btn-danger btn-sm remove-deliberation-section" style="display: none;">Supprimer cette délibération</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Fin section modèle -->
                        </div>

                        <button type="button" id="add_deliberation_section_btn" class="btn btn-primary mb-3"><i class="ri-add-line"></i> Ajouter une autre délibération</button>
                        
                    </form>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('deliberations.index') }}" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>
                        <button type="submit" form="deliberation-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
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
    console.log("Script de création de délibération chargé.");

    const repeaterContainer = document.getElementById('deliberation_repeater_container');
    const addSectionBtn = document.getElementById('add_deliberation_section_btn');
    const classeSelect = document.getElementById('classe_id');
    let deliberationIndex = 0; // Commence à 0 pour la première section déjà présente

    function getSelectedClasseNom() {
        if (classeSelect && classeSelect.selectedIndex >= 0 && classeSelect.options[classeSelect.selectedIndex]) {
            // Ensure not to select the placeholder "Sélectionner une classe"
            if (classeSelect.value === "") return 'ClasseNonSélectionnée';
            return classeSelect.options[classeSelect.selectedIndex].getAttribute('data-classe-nom');
        }
        return 'ClasseNonSélectionnée';
    }

    function updateFullDeliberationName(section) {
        const typeSelect = section.querySelector('.type-deliberation-select');
        const semestreSelect = section.querySelector('.semestre-select');
        const hiddenNameInput = section.querySelector('.full-deliberation-name-input');
        const displayNameElement = section.querySelector('.dynamic-deliberation-name');
        
        const classeNom = getSelectedClasseNom();
        const typeNomBase = typeSelect ? typeSelect.value : '';
        const semestreVal = semestreSelect ? semestreSelect.value : '';
        let semestreLabel = '';

        if (semestreSelect && semestreSelect.options[semestreSelect.selectedIndex]) {
            semestreLabel = semestreSelect.options[semestreSelect.selectedIndex].text;
        }
        
        let constructedName = '';
        if (typeNomBase && semestreVal && classeNom !== 'ClasseNonSélectionnée') {
            constructedName = `${classeNom} - ${typeNomBase} - ${semestreLabel}`;
        } else if (typeNomBase && classeNom !== 'ClasseNonSélectionnée') {
            constructedName = `${classeNom} - ${typeNomBase}`;
        } else {
            constructedName = 'Configuration incomplète';
        }
        if(hiddenNameInput) hiddenNameInput.value = constructedName;
        if(displayNameElement) displayNameElement.textContent = constructedName;
    }
    
    function updateSemestreOptions(typeSelectElement, semestreSelectElement) {
        if (!typeSelectElement || !semestreSelectElement) return;
        const type = typeSelectElement.value;
        const currentSemestreValue = semestreSelectElement.value;
        semestreSelectElement.innerHTML = '<option value="">Sélectionner</option>';

        if (type === 'Délibération Finale') {
            semestreSelectElement.innerHTML += '<option value="0">Annuel (S1&S2, S3&S4, ou S5&S6)</option>';
        } else if (type) {
            semestreSelectElement.innerHTML += '<option value="1">Semestre Impair (S1, S3, S5)</option>';
            semestreSelectElement.innerHTML += '<option value="2">Semestre Pair (S2, S4, S6)</option>';
        }
        
        if (Array.from(semestreSelectElement.options).some(opt => opt.value === currentSemestreValue)) {
            semestreSelectElement.value = currentSemestreValue;
        }
        updateFullDeliberationName(typeSelectElement.closest('.deliberation-section'));
    }

    function initializeSectionEvents(section, isFirstSection = false) {
        const typeSelect = section.querySelector('.type-deliberation-select');
        const semestreSelect = section.querySelector('.semestre-select');
        
        if(typeSelect) {
            typeSelect.addEventListener('change', function() {
                updateSemestreOptions(this, semestreSelect);
            });
            if (typeSelect.value) { // Handles pre-filled/old values
                 updateSemestreOptions(typeSelect, semestreSelect);
            }
        }

        if(semestreSelect) {
            semestreSelect.addEventListener('change', function() {
                updateFullDeliberationName(section);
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
            removeBtn.style.display = repeaterContainer.children.length > 1 ? 'inline-block' : 'none';
            removeBtn.addEventListener('click', function() {
                section.remove();
                updateRemoveButtonsVisibility();
                updateDeliberationNumbers();
            });
        }
        
        // Restore old semester value for the first section after options are populated
        if (isFirstSection) {
            const oldSemestre = "{{ old('deliberations.0.semestre') }}";
            if (typeSelect && typeSelect.value && oldSemestre && semestreSelect) {
                 // Options should be populated by now due to typeSelect.value check above
                 if (Array.from(semestreSelect.options).some(opt => opt.value === oldSemestre)) {
                    semestreSelect.value = oldSemestre;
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
            }
        });
    }
    
    function updateDeliberationNumbers() {
        const sections = repeaterContainer.querySelectorAll('.deliberation-section');
        sections.forEach((section, idx) => {
            const numberSpan = section.querySelector('.deliberation-number');
            if(numberSpan) numberSpan.textContent = idx + 1;
        });
    }

    if(addSectionBtn) {
        addSectionBtn.addEventListener('click', function() {
            deliberationIndex++;
            const firstSection = repeaterContainer.querySelector('.deliberation-section');
            if (!firstSection) { console.error("Section modèle non trouvée pour le clonage."); return; }
            const newSection = firstSection.cloneNode(true);
            
            newSection.dataset.index = deliberationIndex;
            const numberSpanNew = newSection.querySelector('.deliberation-number');
            if(numberSpanNew) numberSpanNew.textContent = repeaterContainer.children.length + 1;
            
            newSection.querySelectorAll('[id]').forEach(el => {
                if(el.id) el.id = el.id.replace(/_0_|_0$/, '_' + deliberationIndex + '_')
                                 .replace(/deliberations_0/, 'deliberations_' + deliberationIndex);
            });
            newSection.querySelectorAll('[name]').forEach(el => {
                if(el.name) el.name = el.name.replace('deliberations[0]', 'deliberations[' + deliberationIndex + ']');
            });
            newSection.querySelectorAll('label[for]').forEach(el => {
                if(el.htmlFor) el.htmlFor = el.htmlFor.replace(/_0_|_0$/, '_' + deliberationIndex + '_')
                                   .replace(/deliberations_0/, 'deliberations_' + deliberationIndex);
            });

            const typeSelectNew = newSection.querySelector('.type-deliberation-select');
            if(typeSelectNew) typeSelectNew.value = '';
            const semestreSelectNew = newSection.querySelector('.semestre-select');
            if(semestreSelectNew) semestreSelectNew.innerHTML = '<option value="">Sélectionner</option>';
            
            const debutReclamationInput = newSection.querySelector('input[name*="debut_reclamation"]');
            if(debutReclamationInput) debutReclamationInput.value = '';
            const finReclamationInput = newSection.querySelector('input[name*="fin_reclamation"]');
            if(finReclamationInput) finReclamationInput.value = '';
            
            const fileInputNew = newSection.querySelector('.custom-file-input');
            if(fileInputNew) {
                fileInputNew.value = ''; 
                if(fileInputNew.nextElementSibling) fileInputNew.nextElementSibling.textContent = 'Choisir un fichier';
            }
            const isPublierCheckbox = newSection.querySelector('input[name*="isPublier"]');
            if(isPublierCheckbox) isPublierCheckbox.checked = false;
            
            const hiddenNameInputNew = newSection.querySelector('.full-deliberation-name-input');
            if(hiddenNameInputNew) hiddenNameInputNew.value = '';
            const displayNameElementNew = newSection.querySelector('.dynamic-deliberation-name');
            if(displayNameElementNew) displayNameElementNew.textContent = 'Configuration incomplète';

            repeaterContainer.appendChild(newSection);
            initializeSectionEvents(newSection, false);
            updateRemoveButtonsVisibility();
        });
    }

    const initialSections = repeaterContainer.querySelectorAll('.deliberation-section');
    initialSections.forEach((section, idx) => {
        initializeSectionEvents(section, idx === 0); // Pass true for isFirstSection if it's the first one
    });
    updateRemoveButtonsVisibility(); 

    if (classeSelect) {
        classeSelect.addEventListener('change', function() {
            repeaterContainer.querySelectorAll('.deliberation-section').forEach(section => {
                updateFullDeliberationName(section);
            });
        });
    }

});
</script>
@endsection