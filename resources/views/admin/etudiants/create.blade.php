@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Importer des Étudiants
@endsection

@section('css')
    <link href="{{ URL::asset('assets/libs/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .custom-file-input ~ .custom-file-label::after {
            content: "Parcourir";
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Importer des Étudiants
        @endslot
        @slot('li_1')
            Administration
        @endslot
        @slot('route')
            {{ route('admin.etudiants.index') }}
        @endslot
        @slot('subtitle')
            Importer
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Importer la liste des étudiants depuis un fichier Excel</h4>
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
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                     @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.etudiants.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="classe_id" class="form-label">Classe <span class="text-danger">*</span></label>
                                    <select class="form-select @error('classe_id') is-invalid @enderror" id="classe_id" name="classe_id" required>
                                        <option value="">Sélectionner la classe</option>
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('classe_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="fichier_etudiants" class="form-label">Fichier Excel des étudiants <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('fichier_etudiants') is-invalid @enderror" id="fichier_etudiants" name="fichier_etudiants" required accept=".xlsx, .xls">
                                     @error('fichier_etudiants')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="text-muted">
                                    <small>Assurez-vous que le fichier Excel contient les colonnes suivantes dans cet ordre ou avec les en-têtes exacts : nom, prenoms, email, date_naissance, lieu_naissance, sexe, nationalite, telephone, annee_etude, date_validation.</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between mt-3">
                                    <a href="{{ route('admin.etudiants.index') }}" class="btn btn-light">
                                        <i class="ri-arrow-left-line align-bottom me-1"></i> Retour à la liste
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="import-button" disabled>
                                        <i class="ri-upload-cloud-2-line align-bottom me-1"></i> Importer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/libs/dropzone/dropzone.min.js') }}"></script>
    <script>
        // Script pour valider le formulaire avant soumission
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('fichier_etudiants');
            const classSelect = document.getElementById('classe_id');
            const importButton = document.getElementById('import-button');

            function validateForm() {
                const isClassSelected = classSelect.value !== '';
                const isFileSelected = fileInput.files.length > 0;
                // Le bouton est activé seulement si une classe ET un fichier sont sélectionnés
                importButton.disabled = !(isClassSelected && isFileSelected);
            }

            if (fileInput && classSelect && importButton) {
                // Écouter les changements sur les deux champs
                fileInput.addEventListener('change', validateForm);
                classSelect.addEventListener('change', validateForm);

                // Valider le formulaire au chargement initial de la page
                validateForm();
            }
        });
    </script>
@endsection

