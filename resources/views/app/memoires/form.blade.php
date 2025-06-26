<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary ">
                <h5 class="mb-0 text-white">Informations de base</h5>
            </div>
            <div class="card-body row">
                <div class="mb-3">
                    <label for="theme" class="form-label fw-bold">Thème du mémoire <span class="text-danger">*</span></label>
                    <input type="" class="form-control @error('theme') is-invalid @enderror" id="theme" name="theme" 
                           value="{{ $memoire->theme ?? old('theme') }}" required placeholder="Entrez le thème principal">
                    @error('theme')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="resume" class="form-label fw-bold">Résumé <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('resume') is-invalid @enderror" id="resume" name="resume" 
                              rows="5" required placeholder="Résumé détaillé du mémoire (200-300 mots)">{{ $memoire->resume ?? old('resume') }}</textarea>
                    @error('resume')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="mots_cles" class="form-label fw-bold">Mots-clés <span class="text-danger">*</span></label>
                    <input type="" class="form-control tags-input @error('mots_cles') is-invalid @enderror" 
                           id="mots_cles" name="mots_cles" value="{{ $memoire->mots_cles ?? old('mots_cles') }}" 
                           placeholder="Ex: Informatique, IA, Développement" required>
                    <small class="form-text text-muted">Séparez chaque mot-clé par une virgule</small>
                    @error('mots_cles')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="statut" class="form-label fw-bold">Statut</label>
                    <select class="form-select @error('statut') is-invalid @enderror" id="statut" name="statut">
                        <option value="Soumis" {{ ($memoire->statut ?? old('statut', 'Soumis')) == 'Soumis' ? 'selected' : '' }}>Soumis</option>
                        <option value="En cours" {{ ($memoire->statut ?? old('statut')) == 'En cours' ? 'selected' : '' }}>En cours</option>
                        <option value="Soutenu" {{ ($memoire->statut ?? old('statut')) == 'Soutenu' ? 'selected' : '' }}>Soutenu</option>
                        <option value="En correction" {{ ($memoire->statut ?? old('statut')) == 'En correction' ? 'selected' : '' }}>En correction</option>
                        <option value="Validé" {{ ($memoire->statut ?? old('statut')) == 'Validé' ? 'selected' : '' }}>Validé</option>
                        <option value="Publié" {{ ($memoire->statut ?? old('statut')) == 'Publié' ? 'selected' : '' }}>Publié</option>
                    </select>
                    @error('statut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary">
                <h5 class="mb-0 text-white">Informations sur l'Auteur</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Choisissez si la mémoire est liée à un binôme existant ou si vous entrez un nom pour une mémoire historique.</p>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-check card-radio">
                            <input class="form-check-input" type="radio" name="auteur_type_choice" id="auteur_binome" value="binome"
                                   {{ ((isset($memoire) && $memoire->binome_id) || old('auteur_type_choice', 'binome') == 'binome') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="auteur_binome">
                                <i class="fas fa-users me-2"></i>Binôme existant
                            </label>
                            <div id="binome_fields" class="mt-3"
                                 style="{{ ((isset($memoire) && $memoire->binome_id) || old('auteur_type_choice', 'binome') == 'binome') ? '' : 'display: none;' }}">
                                <label for="binome_id" class="form-label">Sélectionnez un binôme</label>
                                <select class="form-select @error('binome_id') is-invalid @enderror" id="binome_id" name="binome_id">
                                    <option value="">Choisir un binôme...</option>
                                    @foreach ($binomes as $binome)
                                    @php
                                    $encadreur = isset($binome->maitre_memoire_attribue) 
                                        ? $binome->maitre_memoire_attribue->nom . ' ' . $binome->maitre_memoire_attribue->prenom
                                        : '';
                                @endphp
                                        <option value="{{ $binome->id }}" 
                                            {{ ((isset($memoire) && $memoire->binome_id == $binome->id) || old('binome_id') == $binome->id) ? 'selected' : '' }} data-encadreur="{{ $encadreur ?? '' }}">
                                            
                                            {{ $binome->etudiant1->nom ." ". $binome->etudiant1->prenoms }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('binome_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check card-radio">
                            <input class="form-check-input" type="radio" name="auteur_type_choice" id="auteur_historique" value="historique"
                                   {{ ((isset($memoire) && !$memoire->binome_id) && old('auteur_type_choice', 'binome') != 'binome') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="auteur_historique">
                                <i class="fas fa-history me-2"></i>Auteur historique
                            </label>
                            <div id="auteur_historique_fields" class="mt-3"
                                 style="{{ ((isset($memoire) && !$memoire->binome_id) && old('auteur_type_choice', 'binome') != 'binome') ? '' : 'display: none;' }}">
                                <label for="auteur" class="form-label">Nom(s) de l'auteur(s)</label>
                                <input type="" class="form-control @error('auteur') is-invalid @enderror" id="auteur" name="auteur" 
                                       value="{{ $memoire->auteur ?? old('auteur') }}" placeholder="Ex: Dupont Jean, Martin Paul">
                                <small class="form-text text-muted">Pour les mémoires historiques</small>
                                @error('auteur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary ">
                <h5 class="mb-0 text-white">Informations sur l'Encadreur</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="encadreur" class="form-label fw-bold">Nom de l'encadreur</label>
                    <input type="" class="form-control @error('encadreur') is-invalid @enderror" id="encadreur" 
                           name="encadreur" value="{{ $memoire->encadreur ?? old('encadreur') }}" 
                           placeholder="Nom complet de l'encadreur">
                    @error('encadreur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary">
                <h5 class="mb-0 text-white">Fichier du Mémoire</h5>
            </div>
            <div class="card-body">
                <div class="file-upload-container text-center p-4">
                    <div class="file-upload-area border-2 border-dashed rounded-3 p-5" id="dropZone">
                        <div class="file-upload-icon mb-3">
                            <i class="mdi mdi-cloud-upload-outline display-4 text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Mes Fichiers & Documents</h5>
                        <p class="text-muted mb-4">Cliquez pour téléverser votre fichier ou glisser-déposer<br>
                        Formats supportés: PDF, DOC, DOCX (Max: 10MB)</p>
                        <button type="button" class="btn btn-primary px-4">
                            <i class="mdi mdi-plus-circle-outline me-2"></i>Sélectionner un fichier
                        </button>
                        <input type="file" class="form-control d-none @error('fichier_id') is-invalid @enderror" 
                               id="fichier" name="fichier" accept=".pdf,.doc,.docx">
                    </div>
                    <div class="file-preview mt-3" id="filePreview">
                        <div class="alert alert-primary d-flex align-items-center justify-content-between" role="alert" id="selectedFile">
                            <span id="fileName">Aucun fichier sélectionné</span>
                            <button type="button" class="btn-close" aria-label="Close" id="clearFile"></button>
                        </div>
                    </div>
                </div>
                @error('fichier_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        margin-top: 10px;
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    .card-header {
        padding: 1rem 1.5rem;
    }
    
    .form-control {
        padding: 0.8rem !important;
        border-radius: 5px;
    }

    select {
        padding: 0.8rem !important;
        border-radius: 5px;
    }
    
    .card-radio {
        border: 1px solid #d4d4d4;
        border-radius: 8px;
        padding: 1.5rem;
        height: 100%;
    }
    
    .card-radio:hover {
        border-color: #4B38B3;
    }
    
    .tags-input {
        background-image: none !important;
    }
    
    
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const auteurBinomeRadio = document.getElementById('auteur_binome');
        const auteurHistoriqueRadio = document.getElementById('auteur_historique');
        const binomeFields = document.getElementById('binome_fields');
        const auteurHistoriqueFields = document.getElementById('auteur_historique_fields');
        const binomeSelect = document.getElementById('binome_id');
        const encadreurInput = document.getElementById('encadreur');

        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fichier');
        const fileName = document.getElementById('fileName');
        const selectedFile = document.getElementById('selectedFile');
        const clearFile = document.getElementById('clearFile');
        const uploadButton = dropZone.querySelector('button');

        // Gestion du clic sur la zone ou le bouton
        dropZone.addEventListener('click', () => fileInput.click());
        uploadButton.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.click();
        });

        // Gestion du drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropZone.classList.add('highlight');
        }

        function unhighlight() {
            dropZone.classList.remove('highlight');
        }

        // Gestion du dépôt de fichier
        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length) {
                fileInput.files = files;
                updateFileDisplay(files[0]);
            }
        }

        function toggleAuteurFields() {
            if (auteurBinomeRadio.checked) {
                binomeFields.style.display = 'block';
                auteurHistoriqueFields.style.display = 'none';
                document.getElementById('binome_id').setAttribute('required', 'required');
                document.getElementById('auteur').removeAttribute('required');
            } else {
                binomeFields.style.display = 'none';
                auteurHistoriqueFields.style.display = 'block';
                document.getElementById('binome_id').removeAttribute('required');
                document.getElementById('auteur').setAttribute('required', 'required');
            }
        }

         // Mise à jour automatique de l'encadreur
         function updateEncadreur() {
            const selectedOption = binomeSelect.options[binomeSelect.selectedIndex];
            if (selectedOption && selectedOption.dataset.encadreur) {
                encadreurInput.value = selectedOption.dataset.encadreur;
            } else {
                encadreurInput.value = '';
            }
        }

        // Écouteur pour le changement de binôme
        binomeSelect.addEventListener('change', updateEncadreur);

        // Initial state
        toggleAuteurFields();

        auteurBinomeRadio.addEventListener('change', toggleAuteurFields);
        auteurHistoriqueRadio.addEventListener('change', toggleAuteurFields);
        
        // Gestion de la sélection de fichier
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            updateFileDisplay(this.files[0]);
        }
    });

    // Gestion de la suppression de fichier
    clearFile.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.value = '';
        selectedFile.style.display = 'none';
        fileName.textContent = 'Aucun fichier sélectionné';
    });

    // Mise à jour de l'affichage du fichier
    function updateFileDisplay(file) {
        fileName.textContent = file.name;
        selectedFile.style.display = 'flex';
        
        // Vérification de la taille du fichier
        if (file.size > 10 * 1024 * 1024) {
            fileName.innerHTML = `<span class="text-danger">${file.name} (Trop volumineux > 10MB)</span>`;
        }
    }

        // Add tag input functionality for mots-clés
        const motsClesInput = document.getElementById('mots_cles');
        if (motsClesInput) {
            motsClesInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        }
    });
</script>