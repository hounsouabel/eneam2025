@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Nouvelle Délibération</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('deliberations.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom">Nom de la délibération <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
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
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="annee_id">Année Académique <span class="text-danger">*</span></label>
                                    <select class="form-control" id="annee_id" name="annee_id" required>
                                        <option value="">Sélectionner</option>
                                        @foreach($annees as $annee)
                                            <option value="{{ $annee->id }}" {{ old('annee_id') == $annee->id ? 'selected' : '' }}>
                                                {{ $annee->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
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
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date de la délibération <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semestre">Semestre <span class="text-danger">*</span></label>
                                    <select class="form-control" id="semestre" name="semestre" required>
                                        <option value="">Sélectionner</option>
                                        @for ($i = 1; $i <= 6; $i++)
                                            <option value="{{ $i }}" {{ old('semestre') == $i ? 'selected' : '' }}>
                                                Semestre {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="document">Fichier Excel des résultats <span class="text-danger">*</span></label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="document" name="document" accept=".xlsx,.xls,.csv" required>
                                        <label class="custom-file-label" for="document">Choisir un fichier</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Le fichier doit contenir les colonnes suivantes : matricule, code_ue, code_ecue1, note_ecue1, 
                                        code_ecue2, note_ecue2, moyenne_ue, moyenne_generale, credits_obtenus, credits_cumules, 
                                        nombre_ue_validees, decision
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="isfinal" name="isfinal" {{ old('isfinal') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isfinal">Publier immédiatement (délibération finale)</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Importer et créer la délibération</button>
                                <a href="{{ route('deliberations.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </div>
                    </form>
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