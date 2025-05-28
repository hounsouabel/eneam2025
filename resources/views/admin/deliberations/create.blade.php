@extends('layouts.master')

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
                                    <label for="titre">Titre de la délibération <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="titre" name="titre" value="{{ old('titre') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Type de délibération</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="">Sélectionner</option>
                                        <option value="Délibération Partielle" {{ old('type') == 'Délibération Partielle' ? 'selected' : '' }}>Délibération Partielle</option>
                                        <option value="Délibération Finale" {{ old('type') == 'Délibération Finale' ? 'selected' : '' }}>Délibération Finale</option>
                                        <option value="Rattrapage" {{ old('type') == 'Rattrapage' ? 'selected' : '' }}>Rattrapage</option>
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
                        </div>
                        
                        <div class="row mb-4">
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
    $(document).ready(function() {
        // Pour afficher le nom du fichier sélectionné
        $('.custom-file-input').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').html(fileName);
        });
    });
</script>
@endsection