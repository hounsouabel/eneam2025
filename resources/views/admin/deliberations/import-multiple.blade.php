@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }

    // Récupérer les classes pour le dropdown de correction
    $classes = \App\Models\Classe::orderBy('nom')->get();
@endphp

@extends($layout)

@push('styles')
<link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    .step-container {
        border: 1px solid #e3e3e3;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        background: #f8f9fa;
    }

    .step-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 8px 8px 0 0;
        margin: -20px -20px 20px -20px;
        font-weight: 600;
    }

    .step-number {
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .drop-zone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        background: white;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .drop-zone:hover, .drop-zone.dragover {
        border-color: #007bff;
        background: #f8f9ff;
    }

    .file-list {
        max-height: 300px;
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        background: white;
    }

    .file-item {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: between;
        align-items: center;
    }

    .file-item:last-child {
        border-bottom: none;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-ok { background: #d4edda; color: #155724; }
    .status-warning { background: #fff3cd; color: #856404; }
    .status-error { background: #f8d7da; color: #721c24; }

    .progress-bar-container {
        height: 6px;
        background: #e9ecef;
        border-radius: 3px;
        overflow: hidden;
        margin: 10px 0;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(45deg, #007bff, #0056b3);
        transition: width 0.3s ease;
        width: 0%;
    }

    .validation-section {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        border: 1px solid #dee2e6;
    }

    .classe-correction {
        padding: 10px;
        background: #fff3cd;
        border-radius: 5px;
        margin-top: 10px;
    }

    .semestre-checkbox {
        display: inline-block;
        margin: 5px 10px 5px 0;
        padding: 8px 15px;
        background: white;
        border: 2px solid #dee2e6;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .semestre-checkbox:hover {
        border-color: #007bff;
    }

    .semestre-checkbox.selected {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }

    .semestre-checkbox input[type="checkbox"] {
        display: none;
    }

    .btn-analyze {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        font-weight: 600;
    }

    .btn-analyze:hover {
        background: linear-gradient(135deg, #218838 0%, #1ea87a 100%);
        color: white;
    }

    .disabled-section {
        opacity: 0.6;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-primary mb-4">
                <div class="card-header  text-white">
                    <h4 class="card-title mb-0">
                        <i class="ri-upload-cloud-2-line me-2"></i>
                        Importation Multiple de Délibérations
                    </h4>
                </div>

                <div class="card-body bg-light">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Erreurs détectées :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Étape 1: Configuration globale -->
                    <div class="step-container" id="step-1">
                        <div class="step-header">
                            <span class="step-number">1</span>
                            Configuration Globale
                        </div>

                        <form id="global-config-form">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Type de délibération <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type_deliberation" name="type_deliberation" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="Délibération avant réclamation">Délibération avant réclamation</option>
                                        <option value="Délibération après réclamation">Délibération après réclamation</option>
                                        <option value="Deliberation finale avant réclamation">Deliberation finale avant réclamation</option>
                                        <option value="Délibération Finale">Délibération Finale</option>
                                        <option value="Rattrapage">Rattrapage</option>
                                        <option value="Rattrapage après réclamation">Rattrapage après réclamation</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Semestres concernés <span class="text-danger">*</span></label>
                                    <div class="mt-2">
                                        <label class="semestre-checkbox" data-value="1">
                                            <input type="checkbox" name="semestres[]" value="1">
                                            S1, S3, S5 ,S7,S9(Impairs)
                                        </label>
                                        <label class="semestre-checkbox" data-value="2">
                                            <input type="checkbox" name="semestres[]" value="2">
                                           S2, S4, S6, S8, S10 (Pairs)
                                        </label>
                                        <label class="semestre-checkbox" data-value="annuel">
                                            <input type="checkbox" name="semestres[]" value="annuel">
                                            Annuel
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Début réclamation</label>
                                    <input type="date" class="form-control" id="debut_reclamation" name="debut_reclamation" min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fin réclamation</label>
                                    <input type="date" class="form-control" id="fin_reclamation" name="fin_reclamation" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="isPublier" name="isPublier" value="1">
                                        <label class="form-check-label" for="isPublier">
                                            <i class="ri-eye-line me-1"></i>
                                            Publier immédiatement
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Étape 2: Upload des fichiers -->
                    <div class="step-container" id="step-2">
                        <div class="step-header">
                            <span class="step-number">2</span>
                            Sélection des fichiers Excel
                        </div>

                        <div class="drop-zone" id="drop-zone">
                            <i class="ri-upload-cloud-2-line fs-1 text-muted mb-3"></i>
                            <h5>Glissez-déposez vos fichiers Excel ici</h5>
                            <p class="text-muted">ou cliquez pour parcourir</p>
                            <input type="file" id="file-input" multiple accept=".xlsx,.xls" style="display: none;">
                            <small class="text-muted">
                                <i class="ri-information-line"></i>
                                Formats acceptés: .xlsx, .xls (10MB max par fichier)
                            </small>
                        </div>

                        <div id="file-list-container" class="mt-3" style="display: none;">
                            <h6>Fichiers sélectionnés:</h6>
                            <div class="file-list" id="file-list"></div>

                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-analyze" id="analyze-btn" disabled>
                                    <i class="ri-search-line me-2"></i>
                                    Analyser les fichiers
                                </button>
                            </div>
                        </div>

                        <div class="progress-bar-container mt-3" id="progress-container" style="display: none;">
                            <div class="progress-bar" id="progress-bar"></div>
                        </div>
                    </div>

                    <!-- Étape 3: Validation et correspondances -->
                    <div class="step-container disabled-section" id="step-3">
                        <div class="step-header">
                            <span class="step-number">3</span>
                            Validation et correspondances
                        </div>

                        <div id="analysis-results"></div>

                        <div class="text-center mt-4" id="final-submit-container" style="display: none;">
                            <button type="button" class="btn btn-outline-secondary" id="reset-btn">
                                <i class="ri-refresh-line me-2"></i>
                                Réinitialiser
                            </button>
                            <button type="button" class="btn btn-success btn-lg" id="final-submit-btn">
                                <i class="ri-check-double-line me-2"></i>
                                Lancer l'importation
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('deliberations.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-arrow-left-line me-2"></i>
                            Retour
                        </a>
                        <a href="{{ route('deliberations.create') }}" class="btn btn-outline-info">
                            <i class="ri-file-add-line me-2"></i>
                            Import simple
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const fileListContainer = document.getElementById('file-list-container');
    const fileList = document.getElementById('file-list');
    const analyzeBtn = document.getElementById('analyze-btn');
    const progressContainer = document.getElementById('progress-container');
    const progressBar = document.getElementById('progress-bar');
    const step3 = document.getElementById('step-3');
    const analysisResults = document.getElementById('analysis-results');
    const finalSubmitContainer = document.getElementById('final-submit-container');
    const finalSubmitBtn = document.getElementById('final-submit-btn');
    const resetBtn = document.getElementById('reset-btn');

    let selectedFiles = [];
    let analysisData = null;

    // Gestion des checkboxes semestre
    document.querySelectorAll('.semestre-checkbox').forEach(label => {
        label.addEventListener('click', function() {
            const checkbox = this.querySelector('input[type="checkbox"]');
            const value = this.dataset.value;

            // Si on clique sur "Annuel", décocher les autres
            if (value === 'annuel') {
                if (!checkbox.checked) {
                    document.querySelectorAll('.semestre-checkbox input[type="checkbox"]').forEach(cb => {
                        cb.checked = false;
                        cb.parentElement.classList.remove('selected');
                    });
                    checkbox.checked = true;
                    this.classList.add('selected');
                }
            } else {
                // Si on clique sur S1/S2, décocher "Annuel"
                const annuelCheckbox = document.querySelector('.semestre-checkbox[data-value="annuel"]');
                if (annuelCheckbox) {
                    annuelCheckbox.querySelector('input').checked = false;
                    annuelCheckbox.classList.remove('selected');
                }

                checkbox.checked = !checkbox.checked;
                this.classList.toggle('selected', checkbox.checked);
            }
        });
    });

    // Drag & Drop
    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', (e) => {
        handleFiles(e.target.files);
    });

    function handleFiles(files) {
        selectedFiles = Array.from(files).filter(file => {
            return file.type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' ||
                   file.type === 'application/vnd.ms-excel' ||
                   file.name.endsWith('.xlsx') ||
                   file.name.endsWith('.xls');
        });

        if (selectedFiles.length === 0) {
            alert('Veuillez sélectionner des fichiers Excel valides (.xlsx, .xls)');
            return;
        }

        displayFileList();
        fileListContainer.style.display = 'block';
        analyzeBtn.disabled = false;
    }

    function displayFileList() {
        fileList.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            fileItem.innerHTML = `
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <i class="ri-file-excel-line text-success me-2"></i>
                        <strong>${file.name}</strong>
                        <small class="text-muted d-block">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(${index})">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
            `;
            fileList.appendChild(fileItem);
        });
    }

    window.removeFile = function(index) {
        selectedFiles.splice(index, 1);
        displayFileList();

        if (selectedFiles.length === 0) {
            fileListContainer.style.display = 'none';
            analyzeBtn.disabled = true;
        }
    };

    // Analyse des fichiers
    analyzeBtn.addEventListener('click', function() {
        if (!validateGlobalConfig()) {
            return;
        }

        analyzeFiles();
    });

    function validateGlobalConfig() {
        const typeDeliberation = document.getElementById('type_deliberation').value;
        const semestres = document.querySelectorAll('input[name="semestres[]"]:checked');

        if (!typeDeliberation) {
            alert('Veuillez sélectionner un type de délibération');
            return false;
        }

        if (semestres.length === 0) {
            alert('Veuillez sélectionner au moins un semestre');
            return false;
        }

        return true;
    }

    function analyzeFiles() {
        const formData = new FormData();

        selectedFiles.forEach(file => {
            formData.append('files[]', file);
        });

        progressContainer.style.display = 'block';
        analyzeBtn.disabled = true;

        // Animation de la barre de progression
        let progress = 0;
        const progressInterval = setInterval(() => {
            progress += Math.random() * 30;
            if (progress > 90) progress = 90;
            progressBar.style.width = progress + '%';
        }, 200);

        fetch('{{ route("deliberations.analyze-files") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            clearInterval(progressInterval);
            progressBar.style.width = '100%';

            setTimeout(() => {
                progressContainer.style.display = 'none';
                progressBar.style.width = '0%';
                analyzeBtn.disabled = false;

                if (data.success) {
                    analysisData = data;
                    displayAnalysisResults(data);
                    step3.classList.remove('disabled-section');
                } else {
                    alert('Erreur lors de l\'analyse: ' + (data.error || 'Erreur inconnue'));
                }
            }, 1000);
        })
        .catch(error => {
            clearInterval(progressInterval);
            progressContainer.style.display = 'none';
            analyzeBtn.disabled = false;
            console.error('Erreur:', error);
            alert('Erreur lors de l\'analyse des fichiers');
        });
    }

    function displayAnalysisResults(data) {
        let html = `
            <div class="alert alert-info">
                <h6><i class="ri-information-line me-2"></i>Résultats de l'analyse</h6>
                <p class="mb-0">
                    <strong>${data.total_files}</strong> fichier(s) analysé(s) -
                    <strong>${data.valid_files}</strong> valide(s) -
                    <strong>${data.files_with_issues}</strong> avec problème(s)
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fichier</th>
                            <th>Classe détectée</th>
                            <th>Confiance</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        data.results.forEach((result, index) => {
            const statusClass = result.status === 'ok' ? 'status-ok' :
                               result.status === 'warning' ? 'status-warning' : 'status-error';

            html += `
                <tr>
                    <td>
                        <i class="ri-file-excel-line text-success me-2"></i>
                        ${result.original_name}
                    </td>
                    <td>
                        ${result.classe_detected || 'Non détectée'}
                        ${!result.classe_detected ? `
                            <select class="form-control form-control-sm mt-1" id="classe_${index}" onchange="updateSubmitButton()">
                                <option value="">Sélectionner une classe</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                                @endforeach
                            </select>
                        ` : ''}
                    </td>
                    <td>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar" style="width: ${result.confidence}%">
                                ${result.confidence}%
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge ${statusClass}">
                            ${result.status === 'ok' ? 'OK' :
                              result.status === 'warning' ? 'ATTENTION' : 'ERREUR'}
                        </span>
                        ${result.issues && result.issues.length > 0 ? `
                            <small class="d-block text-muted">${result.issues.join(', ')}</small>
                        ` : ''}
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFromAnalysis(${index})">
                            <i class="ri-close-line"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        `;

        analysisResults.innerHTML = html;

        // Vérifier si on peut procéder à l'importation
        updateSubmitButton();

        // Afficher le bouton de soumission finale
        finalSubmitContainer.style.display = 'block';
    }

    function updateSubmitButton() {
        const hasErrors = analysisData?.results.some(r => r.status === 'error');
        const hasUnresolvedWarnings = analysisData?.results.some(r =>
            r.status === 'warning' && !r.classe_detected
        );

        finalSubmitBtn.disabled = hasErrors || hasUnresolvedWarnings;

        if (hasErrors) {
            finalSubmitBtn.innerHTML = '<i class="ri-error-warning-line me-2"></i>Corrigez les erreurs';
        } else if (hasUnresolvedWarnings) {
            finalSubmitBtn.innerHTML = '<i class="ri-alert-line me-2"></i>Sélectionnez les classes manquantes';
        } else {
            finalSubmitBtn.innerHTML = '<i class="ri-check-double-line me-2"></i>Lancer l\'importation';
        }
    }

    window.removeFromAnalysis = function(index) {
        analysisData.results.splice(index, 1);
        selectedFiles.splice(index, 1);

        if (analysisData.results.length === 0) {
            step3.classList.add('disabled-section');
            finalSubmitContainer.style.display = 'none';
        } else {
            displayAnalysisResults(analysisData);
        }
    };

    // Soumission finale
    finalSubmitBtn.addEventListener('click', function() {
        if (finalSubmitBtn.disabled) return;

        const globalConfig = {
            type_deliberation: document.getElementById('type_deliberation').value,
            semestres: Array.from(document.querySelectorAll('input[name="semestres[]"]:checked')).map(cb => cb.value),
            debut_reclamation: document.getElementById('debut_reclamation').value,
            fin_reclamation: document.getElementById('fin_reclamation').value,
            isPublier: document.getElementById('isPublier').checked ? 'true' : 'false' // Conversion en chaîne
        };

        // Préparer les données des fichiers avec les classes sélectionnées
        const filesData = analysisData.results.map((result, index) => ({
            temp_path: result.temp_path,
            original_name: result.original_name,
            classe_id: result.classe_id || document.getElementById(`classe_${index}`)?.value
        }));

        // Créer le formulaire de soumission
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("deliberations.store-multiple") }}';

        // Ajouter le token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);

        // Ajouter la configuration globale
        Object.entries(globalConfig).forEach(([key, value]) => {
            if (Array.isArray(value)) {
                value.forEach(v => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `${key}[]`;
                    input.value = v;
                    form.appendChild(input);
                });
            } else {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value; // Maintenant value est toujours une chaîne
                form.appendChild(input);
            }
        });

        // Ajouter les données des fichiers
        filesData.forEach((fileData, index) => {
            Object.entries(fileData).forEach(([key, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `files_data[${index}][${key}]`;
                input.value = value;
                form.appendChild(input);
            });
        });

        document.body.appendChild(form);

        // Désactiver le bouton et afficher un loader
        finalSubmitBtn.disabled = true;
        finalSubmitBtn.innerHTML = '<i class="ri-loader-2-line me-2 spinner-border spinner-border-sm"></i>Importation en cours...';

        form.submit();
    });

    // Réinitialisation du processus
    resetBtn.addEventListener('click', function() {
        Swal.fire({
            title: "Êtes-vous sûr de vouloir réinitialiser ?",
            text: "Tous les fichiers sélectionnés et l'analyse seront perdus. Cette action est irréversible.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Oui, réinitialiser",
            cancelButtonText: "Annuler",
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-light'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const tempPaths = analysisData?.results.map(r => r.temp_path) || [];

                if (tempPaths.length > 0) {
                    fetch('{{ route("deliberations.reset-import") }}', {
                        method: 'POST',
                        body: JSON.stringify({ temp_paths: tempPaths }),
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            console.log('Fichiers temporaires supprimés.');
                            performUIRest();
                        } else {
                            alert('Erreur lors de la suppression des fichiers temporaires.');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Erreur lors de la réinitialisation.');
                    });
                } else {
                    performUIRest();
                }
            }
        });
    });

    function performUIRest() {
        // Réinitialiser les variables
        selectedFiles = [];
        analysisData = null;

        // Réinitialiser l'UI
        fileInput.value = ''; // Important pour permettre de re-sélectionner les mêmes fichiers
        fileList.innerHTML = '';
        fileListContainer.style.display = 'none';
        analyzeBtn.disabled = true;

        analysisResults.innerHTML = '';
        step3.classList.add('disabled-section');
        finalSubmitContainer.style.display = 'none';

        // Réinitialiser le formulaire de configuration
        document.getElementById('global-config-form').reset();
        document.querySelectorAll('.semestre-checkbox.selected').forEach(el => {
            el.classList.remove('selected');
        });
    }
});
</script>

<!-- Ajouter le token CSRF pour les requêtes AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
