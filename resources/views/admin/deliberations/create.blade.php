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
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Type de délibération <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Délibération avant réclamation" {{ old('type') == 'Délibération avant réclamation' ? 'selected' : '' }}>Délibération avant réclamation</option>
                                        <option value="Délibération après réclamation" {{ old('type') == 'Délibération après réclamation' ? 'selected' : '' }}>Délibération après réclamation</option>
                                        <option value="Délibération Finale" {{ old('type') == 'Délibération Finale' ? 'selected' : '' }}>Délibération Finale</option>
                                        <option value="Rattrapage" {{ old('type') == 'Rattrapage' ? 'selected' : '' }}>Rattrapage</option>
                                        <option value="Rattrapage après réclamation" {{ old('type') == 'Rattrapage après réclamation' ? 'selected' : '' }}>Rattrapage après réclamation</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semestres">Semestre(s) concerné(s) <span class="text-danger">*</span></label>
                                    <select class="form-control" id="semestres" name="semestres" required>
                                        <option value="">Sélectionner d'abord un type de délibération</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="classe_id">Classe <span class="text-danger">*</span></label>
                                    <select class="form-control" id="classe_id" name="classe_id" required>
                                        <option value="">Sélectionner</option>
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date de la délibération <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="document">Fichier Excel des résultats <span class="text-danger">*</span></label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="fichier_deliberation" name="fichier_deliberation" accept=".xlsx,.xls,.csv" required>
                                        <label class="custom-file-label" for="fichier_deliberation">Choisir un fichier</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Le fichier doit être au format Excel (.xlsx, .xls).
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="isfinal" name="isfinal" {{ old('isfinal') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isfinal">Publier immédiatement (délibération finale)</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer">
                    <div class="row">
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
</div>
@endsection

@section('scripts')
<script>
    console.log("Script de la page de délibération chargé!");
    
    // S'assurer que jQuery est chargé avant d'exécuter le code
    document.addEventListener("DOMContentLoaded", function() {
        console.log("DOM chargé dans la page de délibération");
        // Attendre un peu que jQuery soit complètement chargé
        setTimeout(function() {
            console.log("Tentative d'exécution après délai");
            if (typeof $ === 'undefined') {
                console.error("jQuery n'est pas chargé. Utilisons le JavaScript natif.");
                
                // VERSION EN JAVASCRIPT NATIF
                
                // Pour afficher le nom du fichier sélectionné
                document.querySelectorAll('.custom-file-input').forEach(function(input) {
                    input.addEventListener('change', function() {
                        var fileName = this.value.split('\\').pop();
                        this.nextElementSibling.textContent = fileName;
                    });
                });
                
                // Pour gérer la dépendance entre Type et Semestres
                var typeSelect = document.getElementById('type');
                var semestresSelect = document.getElementById('semestres');
                
                function updateSemestres() {
                    var type = typeSelect.value;
                    
                    // Vider le select des semestres
                    semestresSelect.innerHTML = '<option value="">Sélectionner</option>';
                    
                    if (type === 'Délibération Finale') {
                        // Options pour Délibération Finale
                        var options = [
                            '<option value="Semestre 1 & 2">Semestres 1 & 2</option>',
                            '<option value="Semestre 3 & 4">Semestres 3 & 4</option>',
                            '<option value="Semestre 5 & 6">Semestres 5 & 6</option>'
                        ];
                        semestresSelect.innerHTML += options.join('');
                    } else if (type) {
                        // Options pour les autres types de délibération
                        for (var i = 1; i <= 6; i++) {
                            semestresSelect.innerHTML += '<option value="Semestre ' + i + '">Semestre ' + i + '</option>';
                        }
                    }
                    
                    // Restaurer la sélection précédente si elle existe
                    var oldSemestres = "{{ old('semestres') }}";
                    if (oldSemestres) {
                        semestresSelect.value = oldSemestres;
                    }
                }
                
                if (typeSelect) {
                    typeSelect.addEventListener('change', updateSemestres);
                    
                    // Appliquer la sélection initiale
                    if (typeSelect.value) {
                        updateSemestres();
                    }
                }
                
            } else {
                console.log("jQuery est correctement chargé, utilisons-le.");
                
                // VERSION JQUERY
                
                // Pour afficher le nom du fichier sélectionné
                $('.custom-file-input').on('change', function() {
                    var fileName = $(this).val().split('\\').pop();
                    $(this).next('.custom-file-label').html(fileName);
                });
                
                // Pour gérer la dépendance entre Type et Semestres
                $('#type').on('change', function() {
                    var type = $(this).val();
                    var semestresSelect = $('#semestres');
                    
                    // Vider le select des semestres
                    semestresSelect.empty();
                    semestresSelect.append('<option value="">Sélectionner</option>');
                    
                    if (type === 'Délibération Finale') {
                        // Options pour Délibération Finale
                        semestresSelect.append('<option value="Semestre 1 & 2">Semestre 1 & 2</option>');
                        semestresSelect.append('<option value="Semestre 3 & 4">Semestre 3 & 4</option>');
                        semestresSelect.append('<option value="Semestre 5 & 6">Semestre 5 & 6</option>');
                    } else if (type) {
                        // Options pour les autres types de délibération
                        for (var i = 1; i <= 6; i++) {
                            semestresSelect.append('<option value="Semestre ' + i + '">Semestre ' + i + '</option>');
                        }
                    }
                });
                
                // Appliquer la sélection précédente après un rechargement de page si nécessaire
                if ($('#type').val()) {
                    $('#type').trigger('change');
                    var oldSemestres = "{{ old('semestres') }}";
                    if (oldSemestres) {
                        $('#semestres').val(oldSemestres);
                    }
                }
            }
        }, 100); // Un petit délai pour s'assurer que jQuery est chargé
    });
</script>
@endsection